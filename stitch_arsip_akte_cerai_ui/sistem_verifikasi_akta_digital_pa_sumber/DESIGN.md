---
name: Sistem Verifikasi & Akta Digital PA Sumber
colors:
  surface: '#fff8f3'
  surface-dim: '#e4d8c8'
  surface-bright: '#fff8f3'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#fff2e1'
  surface-container: '#f9ecdc'
  surface-container-high: '#f3e6d6'
  surface-container-highest: '#ede1d0'
  on-surface: '#201b11'
  on-surface-variant: '#4c463f'
  inverse-surface: '#362f25'
  inverse-on-surface: '#fcefde'
  outline: '#7d766e'
  outline-variant: '#cfc5bc'
  surface-tint: '#645d56'
  primary: '#645d56'
  on-primary: '#ffffff'
  primary-container: '#f8ede3'
  on-primary-container: '#726b63'
  inverse-primary: '#cfc5bb'
  secondary: '#934938'
  on-secondary: '#ffffff'
  secondary-container: '#ffa08b'
  on-secondary-container: '#793425'
  tertiary: '#6d5b4e'
  on-tertiary: '#ffffff'
  tertiary-container: '#ffebdf'
  on-tertiary-container: '#7c685a'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#ebe1d7'
  primary-fixed-dim: '#cfc5bb'
  on-primary-fixed: '#201b15'
  on-primary-fixed-variant: '#4c463f'
  secondary-fixed: '#ffdad3'
  secondary-fixed-dim: '#ffb4a4'
  on-secondary-fixed: '#3c0701'
  on-secondary-fixed-variant: '#763223'
  tertiary-fixed: '#f7decd'
  tertiary-fixed-dim: '#dac2b2'
  on-tertiary-fixed: '#26190f'
  on-tertiary-fixed-variant: '#544337'
  background: '#fff8f3'
  on-background: '#201b11'
  surface-variant: '#ede1d0'
typography:
  display-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 40px
    fontWeight: '700'
    lineHeight: 48px
  display-lg-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 30px
    fontWeight: '700'
    lineHeight: 38px
  headline-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
  headline-lg-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 24px
    fontWeight: '700'
    lineHeight: 32px
  headline-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  body-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '400'
    lineHeight: 18px
  label-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
  label-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
  label-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 11px
    fontWeight: '600'
    lineHeight: 14px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  gutter: 1rem
  gutter-md: 1.5rem
  gutter-lg: 2rem
  margin: 1rem
  margin-md: 2rem
  margin-lg: 3rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 1.5rem
  space-xl: 2.5rem
---

## Brand & Style

The design system bridges judicial authority and civic accessibility for public civil records tracking. Tailored specifically for the religious court environment (Pengadilan Agama Sumber), the system conveys official legitimacy, legal security, and compassionate efficiency during emotionally sensitive life transitions.

The design movement synthesizes **Warm Modern Governance** with refined structural hierarchy:
- Eliminates sterile, intimidating bureaucratic interfaces in favor of grounded, dignified terracotta and parchment tones.
- Prioritizes legibility, instant case verification states, and foolproof sequential validation.
- Communicates discretion, clarity, and institutional trust through structured card architectures and clear contrast ratios.

## Colors

The palette establishes an inverted high-contrast balance tailored for institutional transparency and ease of public interaction:

- **Primary Interactive (#F8EDE3)**: Acts as the high-visibility focal token for main CTAs, active segmented tabs, focused inputs, and prominent status identifiers. All text overlaying this color is anchored strictly in dark umber `#2D241E`.
- **Secondary Tone (#C5705D - Deep Warm Terracotta)**: Used for primary structural branding, header surfaces, critical alert badges, legal verification timestamps, and institutional emphasis.
- **Surface & Base Neutral (#DFD3C3)**: Forms canvas regions, soft card backgrounds, and layered container backdrops to prevent screen glare.
- **Structural Accent & Border (#D0B8A8)**: Governs dividers, outer input borders, segmented frame tracks, and inactive structural contours.
- **Text & Foreground Foundation (#2D241E)**: High-contrast ink tone used across headings, legal case numbers, validation statuses, and body content.

## Typography

Typographic scale is constructed for swift scanning by citizens, paralegals, and court clerks across various devices:

- **Typeface Selection**: `Plus Jakarta Sans` across all display, body, and label roles. Its wide apertures, clean geometric proportions, and tall x-height ensure complete legibility for numeric case strings (e.g., `Nomor Perkara: 1422/Pdt.G/2024/PA.Sbr`).
- **Hierarchy & Weight Distribution**: Weight is intentionally restrained. Headings leverage SemiBold (600) and Bold (700) to communicate certitude. Body copy relies on Regular (400) set in dark brown-charcoal (`#2D241E`) to protect visual comfort during long validation reviews.
- **Data & Verification Numerics**: Tracking is neutral across body text, while case identification numbers and verification codes utilize tabular figures where appropriate to align search outputs and validation manifests.

## Layout & Spacing

The layout adheres to a structured fluid-responsive framework built around an 8px base rhythm unit:

- **Desktop (>= 1024px)**: 12-column layout with `2rem` gutters and `3rem` lateral margins. Verification steps and live document tracking run on an asymmetric 8:4 split—search parameters and timeline on the left, authenticated document summary and QR validator on the right.
- **Tablet (768px - 1023px)**: 8-column layout with `1.5rem` gutters and `2rem` margins. Side panels fold into structured stack rows directly under search inputs.
- **Mobile (< 768px)**: 4-column single-stream vertical layout with `1rem` gutters and `1rem` screen edges, ensuring thumb-accessible validation searches and prominent single-tap verification cards.

## Elevation & Depth

To preserve an official, clean legal environment without distraction, depth is conveyed primarily through **Tonal Layering** supplemented with **Low-Contrast Outlines** and subtle warm-tinted ambient containment:

- **Canvas Foundation**: Base background surfaces are rendered in `#DFD3C3`.
- **Level 1 (Card & Content Blocks)**: Raised cards sit on `#F8EDE3` or pure `#FFFFFF` wrapped with a structural border in `#D0B8A8` (1px solid), producing crisp tactile boundaries.
- **Level 2 (Active Verification Drawers & Modals)**: Floating overlays utilize an ambient diffuse shadow tinted with terracotta undertones: `box-shadow: 0 12px 32px -4px rgba(45, 36, 30, 0.12), 0 4px 12px -2px rgba(197, 112, 93, 0.08)`.
- **Level 3 (Interactive Active States & Badges)**: Solid, high-contrast flat elevation. Elements do not rely on skeuomorphic gradients; depth is expressed through the contrast between `#C5705D` containment against `#F8EDE3` surfaces.

## Shapes

The design system applies a **Rounded (Level 2)** shape standard:
- Standard UI interactive elements (inputs, tracking buttons, standard cards) apply `0.5rem` (8px) corner radii.
- Medium containers and case status indicator envelopes apply `1rem` (16px) corner radii.
- Floating badges, step counters, and modal verification sheets scale to `1.5rem` (24px) or full pill radii to provide immediate focal hierarchy without feeling informal.

## Components

### Buttons
- **Primary Action (Cari / Verifikasi / Unduh Bukti)**: Background `#F8EDE3`, border `1.5px solid #C5705D`, text `#2D241E` (weight 600). Hover shifts background to `#C5705D` with text `#F8EDE3`. Focus creates a `2px` offset outline in `#C5705D`.
- **Institutional Primary (Pengambilan Selesai / Tanda Tangan Digital)**: Solid `#C5705D` background, text `#F8EDE3`, border `none`. Hover darkens by 8%.
- **Secondary / Ghost**: Background transparent, border `1px solid #D0B8A8`, text `#2D241E`. Hover background `#DFD3C3`.

### Input Fields (Pencarian Nomor Perkara & NIK)
- **Container**: Background `#F8EDE3`, border `1.5px solid #D0B8A8`, border-radius `0.5rem`, padding `0.75rem 1rem`.
- **Typography**: Text `#2D241E`, placeholder `#2D241E` at 50% opacity.
- **Active / Focused**: Border color transitions to `#C5705D` with a subtle ring: `box-shadow: 0 0 0 3px rgba(197, 112, 93, 0.2)`.

### Cards & Case Status Containers
- **Standard Dossier Card**: Background `#FFFFFF`, border `1px solid #D0B8A8`, border-radius `1rem`, internal padding `1.5rem`.
- **Verified Status Header Card**: Background `#C5705D`, text `#F8EDE3`, providing unambiguous affirmation of document authenticity (Akta Cerai Siap Diambil / Sudah Diserahkan).

### Chips & Verification Badges
- **Status "Siap Diambil"**: Background `#F8EDE3`, border `1px solid #C5705D`, text `#2D241E`, font-size `12px`, font-weight `600`, border-radius `9999px`.
- **Status "Dalam Proses / Verifikasi Berkas"**: Background `#DFD3C3`, border `1px solid #D0B8A8`, text `#2D241E`, border-radius `9999px`.

### Lists & Stepper Tracker (Alur Pengambilan)
- **Vertical Step Progress**: Connected via a 2px vertical spine in `#D0B8A8`.
- **Completed Steps**: Solid `#C5705D` circular nodes with `#F8EDE3` check glyphs.
- **Current Step**: Ring node with `#C5705D` outer contour, `#F8EDE3` core, and bold `#2D241E` step title.

### Checkboxes & Verification Radio Inputs
- **Base Checkbox**: 20px x 20px, border `2px solid #D0B8A8`, radius `4px`, background `#F8EDE3`.
- **Checked State**: Background `#C5705D`, border `#C5705D`, check icon in `#F8EDE3`.

### Domain-Specific Components
- **QR Code Legal Authenticator Card**: High-contrast framed tile containing the official digital signature QR, bordered with `#D0B8A8` on `#F8EDE3` surface, verifying cryptographic match with PA Sumber repository.
- **Identity Matching Matrix**: Side-by-side verification rows comparing entered credentials against court records with clear affirmative check markers.