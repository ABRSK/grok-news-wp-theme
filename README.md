# Grok News (WordPress theme)

Installable WordPress theme that recreates the **grok.com/news** editorial feed: fixed header, “What’s new in Grok” hero, featured story, card row, and dense dated list.

## Theme Name

**Grok News**

## Install

1. Copy this entire folder into your WordPress themes directory:

   ```bash
   cp -R /path/to/wp-theme /path/to/wordpress/wp-content/themes/grok-news
   ```

   Or zip the folder and upload via **Appearance → Themes → Add New → Upload Theme**.

2. In wp-admin go to **Appearance → Themes** and activate **Grok News**.

3. (Recommended) Create a few posts with featured images and categories (e.g. “Grok Build”, “Grok Bot”). Sticky the post you want as the large featured story.

4. (Optional) **Appearance → Menus** — assign a menu to **Primary**.

## Edit the “What’s new…” hero

1. In wp-admin go to **Appearance → Customize** (or the top admin bar **Customize**).
2. Open the **News Hero** section.
3. Change eyebrow, headline (press Enter for a real line break on the site), lede lines, and CTA labels/URLs.
4. **Publish**.

## Edit the reading-time label

The featured story and single posts show a computed reading time such as `4 min read`.

1. In wp-admin go to **Appearance → Customize** (or the top admin bar **Customize**).
2. Open the **Article** section.
3. Change **Reading time label** — for example to `минут чтения`. The number of minutes stays automatic.
4. **Publish**.

## Edit the Read label

Homepage list rows show a **Read** label on the right.

1. In wp-admin go to **Appearance → Customize** (or the top admin bar **Customize**).
2. Open the **Article** section.
3. Change **Read label** — for example to `Читать`.
4. Change **Read the post label** on the featured story — for example to `Читать статью`.
5. **Publish**.

## Homepage post counts

Below the featured story, the homepage shows image cards and then a text-only list.

1. In wp-admin go to **Appearance → Customize** (or the top admin bar **Customize**).
2. Open the **News feed** section.
3. Set **Image cards** to **3**, **6**, or **9** (default 3).
4. Set **List posts** to any whole number from **0** to **50** (default 4). `0` hides the list. The maximum of 50 keeps the homepage query bounded.
5. **Publish**.

## Color scheme

The site follows the visitor’s device light/dark setting by default. A moon/sun button in the header toggles the scheme; the choice is stored in the browser (`localStorage`) and reused on later visits.

## Layout mapping

| grok.com/news | This theme |
|---------------|------------|
| Featured hero article | Sticky post, else latest post |
| Image cards | Next 3, 6, or 9 posts (Customizer → News feed) |
| Dated list + “Read” | Next list posts, default 4 (Customizer → News feed, max 50); label editable in Customizer → Article |
| Category uppercase label | First post category |
| Dates like `14 Dec 2026` | Custom `j M Y` |
| Post tags | Shown under single-post content; each tag links to its archive. Hidden when a post has no tags |

## Design notes

See `DESIGN-TOKENS.md` for colors, type, spacing, and known gaps vs the live site (proprietary `xVf` font → Geist Sans; mega-menus not cloned).

## Requirements

- WordPress 6.0+
- PHP 7.4+
