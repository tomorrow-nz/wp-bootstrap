---
name: section-from-figma
description: >-
  End-to-end workflow for translating a Figma section design into an ACF
  flexible-content layout, syncing it via WP CLI, and scaffolding the matching
  twig file. Activates when the user supplies a Figma URL or node ID for a
  section and asks to implement, build, scaffold, or create it.
argument-hint: "<figma-url-or-node-id>"
---

# Section from Figma

Build a new flex-content section in three steps:

1. **ACF JSON layout** added to `acf-json/group_*.json`
2. **Sync** to the database via `wp acf json sync`
3. **Twig scaffold** at `views/sections/{layout_name}.twig` with conditional rendering

The user iterates on the twig output after scaffolding — don't try to nail the design 100% on the first pass.

## Step 1 — Fetch the design

```
mcp__plugin_figma_figma__get_design_context with the file key + node ID
```

Extract from the response:
- **Frame name** → snake_case for `acf_fc_layout` and the twig filename
- **Text fields** → ACF text/textarea/wysiwyg fields
- **Repeating content** (cards, blocks, slides) → ACF repeater
- **Header group** if there's a preheader + heading + optional inline button → ACF group field (so the inline button doesn't conflict with a separate `buttons` repeater elsewhere in the section)
- **Imagery** (icons, photos, illustrations) → ACF image field, `return_format: array`
- **CTA** → ACF link field for single, repeater of links for multiple
- **Variants** (dark mode, borders, alignment) → ACF true_false / select fields

Read the screenshot too — it captures alignment, borders, and visual hierarchy that the code dump misses.

## Step 2 — Inspect existing patterns

Before writing anything, read:

- One or two of the most recent files under `views/sections/` to match section root, container, heading, and component-include conventions
- The project's typography partial (often `src/css/partials/typography.css`) to see which `--text-*` and `--font-*` tokens exist
- The project's theme entry CSS (often `src/css/style.css`) to see colour tokens
- The latest `acf-json/group_*.json` containing flexible-content layouts — match the field-key format and structural conventions exactly
- Any existing `components/buttons.twig`, `components/button.twig`, `components/image.twig`, `components/cards/*.twig` — delegate rather than reinventing

For ACF field-level mechanics (key naming, repeater `parent_repeater`, wrapper widths, return formats), defer to the `acf-section` skill if available.

## Step 3 — Build the ACF layout

Add a new entry to the sections flexible-content group's `layouts` object:

- **Layout key**: `layout_{12-hex}` matching siblings
- **Field keys**: `field_{12-hex}` matching siblings
- **`required`**: `1` only when the section is meaningless without it (e.g. heading on a heading-only section, items on a card grid). Decorative or supplementary fields → `0`.
- **Header pattern**: when a section has preheader + heading + (sometimes) an inline button, wrap them in a `header` ACF **group** field. Don't put `header` as a flat text field if the section also has a separate `buttons` repeater — the group disambiguates intent.

## Step 4 — Sync ACF

```bash
wp acf json sync
```

**Important:** sync only picks up groups whose JSON `modified` timestamp is newer than the DB. Adding a layout to an existing group does NOT bump it automatically. Bump the group's timestamp before syncing:

```bash
jq --argjson ts $(date +%s) '.modified = $ts' acf-json/group_X.json > /tmp/g.json && mv /tmp/g.json acf-json/group_X.json
wp acf json sync
```

Verify with:

```bash
wp acf json status
```

The user adds the new section to a page in WP admin to see it render.

## Post-type relationships

When the section pulls posts via an ACF `relationship` field (e.g. featured packages, related team members), the ACF-returned IDs must be hydrated into Timber posts so the twig has access to thumbnails, ACF meta, permalinks, etc.

Use a per-section PHP file at `sections/{layout_name}.php`:

```php
<?php
use Timber\Timber;
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! empty( $section['items'] ) ) {
    $section['items'] = Timber::get_posts( $section['items'] );
}
```

`page.php` is expected to iterate sections by reference, so mutating `$section` here propagates into the twig context. Set the relationship field's `return_format` to `"id"` so you get a plain ID array to pass to `Timber::get_posts`.

If the project's `page.php` doesn't already iterate by reference, fix that — it's a one-line change (`foreach ( $sections as $i => &$section )`) that unlocks per-section enrichment for every section type.

## Step 5 — Scaffold the twig file

Path: `views/sections/{layout_name}.twig`. Skeleton:

```twig
<section id="{{ section.section_id }}" class="{{ section.padding }} {project bg + text classes}" data-section="{layout-name-kebab}">
    <div class="container">
        {# Required fields render directly. Optional fields wrap in {% if %}. #}
    </div>
</section>
```

### Conditional rendering rules

- `required: 0` ACF field → wrap output in `{% if section.field %}`
- `required: 1` → render directly
- ACF **group** fields always exist as an array even when empty — guard the whole block with `{% if section.group.subfield_a or section.group.subfield_b %}` so empty groups don't render an empty container
- Repeaters: `{% if section.items %}` then `{% for item in section.items %}`

### Heading sizes

Use the project's existing typography tokens. Common pattern: one responsive tier per heading level (e.g. `text-3xl sm:text-5xl` for an H2 sub-section, `text-4xl sm:text-6xl` for an H1 hero). Match what the most-recent section in the project already does — don't introduce new sizes unless the design demands it.

For italic mid-word emphasis on serif headings (common in editorial designs), use `|raw` so the editor can wrap with `<em>`:

```twig
<h2 class="{project H2 classes}">{{ section.header|raw }}</h2>
```

### Body text

Default font + base size should come from a base body rule in the project's typography partial — no need to specify on every paragraph. For textarea fields with manual line breaks, use `|nl2br`:

```twig
<p>{{ section.body|nl2br }}</p>
```

### Buttons

Always delegate to the project's button components. Typical pattern:

```twig
{% include 'components/buttons.twig' with { buttons: section.buttons } %}
```

The `buttons.twig` wrapper picks the variant (solid/outline) per button. For a single button (e.g. a header CTA), use `button.twig` directly:

```twig
{% include 'components/button.twig' with { button: section.button } %}
```

### Images

```twig
{% include 'components/image.twig' with { image: section.image, size: 900, class: 'size-full' } %}
```

`size` = the largest expected display width in px. The component should generate webp + 1x/1.5x srcsets.

For decorative SVGs/illustrations, plain include + `aria-hidden`:

```twig
<div aria-hidden="true">
    {% include 'src/img/your-illustration.svg' with { class: 'size-full' } %}
</div>
```

### Backgrounds

Most sections hardcode their bg via twig classes (e.g. `bg-creme text-dark-blue`) or expose a toggle (`dark_background` true_false ACF field). Only set `section.background_colour` in ACF when the project's `Sections.php` uses it for same-bg padding-collapse behaviour and that's what's wanted.

### Padding

Apply `{{ section.padding }}` (medium default). The project's `Sections.php` typically also exposes `{{ section.small_padding }}` and `{{ section.large_padding }}` — use the larger ones for hero sections, the smaller for tight follow-up sections.

## Conventions worth respecting

- **No `aria-labelledby` on `<section>`** unless there's a specific disambiguation need. Generic landmark labels are screen-reader noise; the inner heading already provides nav.
- **No `<figure>` for decorative images** — wrap in `<div aria-hidden="true">` instead. Reserve `<figure>` for content-bearing images that may carry a caption.
- **Concise, full variable names** in twig sets — `href`, `label`, `target`, not abbreviations or longwinded camel.
- **Don't invent ACF fields** — only what the design needs. Adding hypothetical fields creates content debt.
- **Don't crawl Figma frames hunting for design tokens** — palette + typography are already in the project's CSS. If you need a token Figma defines but the project doesn't, ask before adding it.

## Output format for the user

When done, summarise in a short table: ACF field → twig usage. Mention any flags/toggles (dark mode, borders, etc.) that the user can enable via the new admin UI. Keep it tight — they'll iterate from there.
