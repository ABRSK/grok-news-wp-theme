# Design tokens (from grok.com/news)

Captured from the live marketing site CSS (`grok-com` / news page), Dec 2026.

## Fonts

| Role | Reference | Theme approximation |
|------|-----------|---------------------|
| UI / body | `xVf` (proprietary variable) | Geist Sans variable (bundled) |
| Labels / mono | Geist Mono | Geist Mono variable (bundled) |

## Colors (light news surface)

HSL components unless noted:

| Token | Value | Approx hex |
|-------|-------|------------|
| `--background` | `0 0% 99%` | `#FCFCFC` |
| `--foreground` / primary text | `0 0% 1%` → jet `0 0% 4%` | `#030303` / `#0A0A0A` |
| `--secondary` (muted) | fog `216 4% 51%` | `#7C8088` |
| `--border` | `0 0% 91%` | `#E8E8E8` |
| `--card` / page wash | ivory-adjacent `#f8f8f6` / card `#f2f0ee` | |
| Header blur bg | `hsl(card / 0.92)` + `backdrop-filter: blur(12px)` | |

## Layout

- Content max width: `1200px`
- Horizontal padding: `24px` → `32px` (sm+)
- Site header height: `3.5rem` (56px), fixed
- Featured card radius: `28px`
- Secondary card image radius: `16px`
- List row: date `132px` | title stack | “Read”
- Breakpoints used: `sm` ~640px, `lg` ~1024px, `xl` ~1280px

## Type scale (news)

- Hero: ~44 / 60 / 68px, weight ~525, tracking `-0.01em`
- List title: 18px / 24px, medium
- Meta / date: 14px secondary
- Category chip: 11px uppercase mono, tracking `0.02em`
- Eyebrow: 13px “GROK | News”

## Color scheme (day / night)

- Default: follows `prefers-color-scheme` (device setting)
- Header icon toggles light ↔ dark; choice saved in `localStorage` key `grok-news-color-scheme`
- Early inline script in `header.php` prevents flash before paint
- Dark tokens mirror grok.com `.dark .grok-com` (`background 30 5% 7%`, card surface `#181716`, etc.)

## Gaps vs live site

- Proprietary `xVf` font not redistributed
- Mega-menu flyouts / product cards not recreated (simple nav)
- Auth / app CTAs link out or to home URL
- Live CMS feed approximated with WP posts + categories

