# 🎨 UI Style Guide — TourStack

## Design Philosophy
TourStack's visual identity is inspired by Rwanda's natural and cultural landscape:
the warm terracotta soil, volcanic rock formations, lush green hillsides, and Imigongo geometric art.
The palette avoids generic "tech-startup" aesthetics in favor of something authentic and grounded.

---

## Color Palette

| Name            | Hex       | Usage |
|-----------------|-----------|-------|
| Terracotta      | `#C4622D` | Primary actions, brand color |
| Terracotta Light| `#E8845A` | Hover states |
| Terracotta Dark | `#8B3A14` | Headings, deep accents |
| Volcanic Green  | `#2C4A35` | Navbars, headers, tables |
| Volcanic Light  | `#3D6B4A` | Gradient stops, secondary nav |
| Cream           | `#FBF5EE` | Page backgrounds, cards |
| Warm White      | `#FFFCF8` | Main body background |
| Gold            | `#D4A853` | Highlights, tags, callouts |
| Charcoal        | `#1C1C1C` | Body text |
| Mid Gray        | `#5C5C5C` | Secondary text, labels |
| Light Gray      | `#E8E2DA` | Borders, backgrounds |

---

## Typography

| Role         | Font            | Weight       | Usage |
|--------------|-----------------|--------------|-------|
| Display/Title| Playfair Display| 400, 700, 900| H1, H2, brand name |
| Body         | DM Sans         | 300, 400, 500, 600 | Paragraphs, labels, UI |
| Code         | System mono     | 400          | Credentials, code snippets |

---

## Components

### Buttons
- **Primary** — Terracotta background, white text
- **Success** — Volcanic green background, white text
- **Danger** — Red (`#DC3545`), white text
- **Ghost** — Transparent with terracotta border
- **Outline** — Transparent with white border (used on dark backgrounds)
- Border radius: `8px` (standard), `14px` (large)

### Cards
- Background: White
- Border: `2px solid #E8E2DA`
- Border-radius: `22px`
- Box shadow: `0 6px 24px rgba(0,0,0,.12)` on hover

### Status Badges
- Pending: amber background (`#FFF3CD`)
- Confirmed / Verified: green (`#D4F5E2`)
- Cancelled / Unverified: red (`#FDECEA`)

---

## Spacing System
- Base unit: `8px`
- Common spacings: 8, 14, 20, 28, 40, 60, 80px
- Max content width: `1200px`

---

## Iconography
- Emoji icons used throughout for cultural warmth and accessibility
- No external icon library dependency
- Key emoji: 🏡 (brand), 🌋 (volcanic), 🎨 (Imigongo), 🏺 (traditional), ✅ (verified), ⏳ (pending)

---

## Page Layout Patterns

| Pattern | Description |
|---------|-------------|
| Hero split | Two-column: text left, visual right |
| Grid listings | `auto-fill` CSS grid, `minmax(300px, 1fr)` |
| Dashboard | Full-width header + stats row + sections |
| Detail + sidebar | Main content left, sticky booking panel right |
| Auth pages | Centered single card, max-width 460px |
