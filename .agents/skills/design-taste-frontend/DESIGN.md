---
name: Portal Ekonomi Desa Tejoasri
colors:
  surface: '#f9f9f7'
  surface-dim: '#dadad8'
  surface-bright: '#f9f9f7'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f4f4f2'
  surface-container: '#eeeeec'
  surface-container-high: '#e8e8e6'
  surface-container-highest: '#e2e3e1'
  on-surface: '#1a1c1b'
  on-surface-variant: '#404942'
  inverse-surface: '#2f3130'
  inverse-on-surface: '#f1f1ef'
  outline: '#707971'
  outline-variant: '#bfc9bf'
  surface-tint: '#296a46'
  primary: '#004527'
  on-primary: '#ffffff'
  primary-container: '#1b5e3b'
  on-primary-container: '#92d5a9'
  inverse-primary: '#92d5a9'
  secondary: '#735c00'
  on-secondary: '#ffffff'
  secondary-container: '#fed65b'
  on-secondary-container: '#745c00'
  tertiary: '#004524'
  on-tertiary: '#ffffff'
  tertiary-container: '#035f34'
  on-tertiary-container: '#88d7a1'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#aef2c4'
  primary-fixed-dim: '#92d5a9'
  on-primary-fixed: '#002110'
  on-primary-fixed-variant: '#085230'
  secondary-fixed: '#ffe088'
  secondary-fixed-dim: '#e9c349'
  on-secondary-fixed: '#241a00'
  on-secondary-fixed-variant: '#574500'
  tertiary-fixed: '#a4f4bc'
  tertiary-fixed-dim: '#89d7a1'
  on-tertiary-fixed: '#00210e'
  on-tertiary-fixed-variant: '#00522c'
  background: '#f9f9f7'
  on-background: '#1a1c1b'
  surface-variant: '#e2e3e1'
typography:
  display-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 60px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.02em
  headline-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 30px
    fontWeight: '600'
    lineHeight: 38px
    letterSpacing: -0.01em
  headline-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  body-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  label-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.05em
  caption:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '400'
    lineHeight: 16px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 4px
  xs: 8px
  sm: 16px
  md: 24px
  lg: 40px
  xl: 80px
  container-max: 1280px
  gutter: 24px
---

## Brand & Style

The design system is built to project an image of a modern, efficient, and transparent local government body. It balances "Institutional Trust" with "Community Accessibility." The aesthetic is rooted in **Modern Minimalism**, characterized by generous whitespace, a structured grid, and a sophisticated color palette that departs from typical bureaucratic aesthetics in favor of a clean, editorial feel.

The emotional response should be one of reliability and progress. By utilizing high-quality typography and a disciplined layout, the UI elevates village-level commerce to a professional, digital-first standard. The interface feels light and airy to prevent information overload, while sharp details and consistent iconography maintain an authoritative tone.

## Colors

The palette is inspired by the agricultural heritage and institutional growth of the region.

- **Primary & Tints:** Deep Green (#1B5E3B) is the anchor, used for headers, primary branding, and structural elements. A lighter tint (#E8F3EC) serves as a subtle surface color to differentiate sections without using harsh borders.
- **Accents:** Muted Gold (#D4AF37) is used as a functional accent to denote high-value entities like BUMDes or featured call-to-actions. It should never be used for large surfaces to maintain its status as a "highlight" color.
- **Neutrals:** The background strategy relies on Off-white (#F7F7F5) for the main canvas and pure White (#FFFFFF) for elevated cards and containers. This creates a soft, tiered depth that is easy on the eyes.
- **Text:** Body text uses a dark neutral gray to ensure high legibility while appearing softer and more modern than pure black.

## Typography

This design system utilizes **Plus Jakarta Sans** for its friendly yet professional geometric construction. It provides a contemporary "tech-forward" feel to the institutional portal.

- **Headings:** Use tight letter-spacing for large displays to create a compact, modern look. Bold weights are reserved for primary page titles and section headers.
- **Body:** The 16px base size ensures accessibility for all age groups within the village. 18px is used for lead paragraphs in articles or business descriptions.
- **Labels:** Small caps or uppercase with increased tracking are used for "Category" labels and table headers to distinguish them from interactive content.

## Layout & Spacing

The layout follows a **Fluid Grid** model with strict maximum widths to maintain readability on ultra-wide monitors.

- **Desktop (1280px+):** A 12-column grid with 24px gutters. Page margins are set to 40px minimum.
- **Tablet (768px - 1279px):** An 8-column grid with 24px gutters. Margins reduce to 24px.
- **Mobile (< 768px):** A 4-column grid with 16px gutters. Margins are 16px.

Spacing relies on a 4px base unit. Component-to-component spacing should generally be 24px (md), while section-to-section spacing should be 80px (xl) to emphasize the "clean and airy" design narrative.

## Elevation & Depth

Visual hierarchy is established through **Tonal Layering** rather than heavy shadows.

- **Level 0 (Background):** Off-white (#F7F7F5) used for the main page canvas.
- **Level 1 (Cards/Containers):** Pure White (#FFFFFF) with a very soft, 10% opacity Deep Green shadow (e.g., `0px 4px 12px rgba(27, 94, 59, 0.05)`). This makes the content feel integrated into the page.
- **Level 2 (Interactive/Floating):** Used for dropdowns and active state cards. Use a more pronounced shadow with a slightly larger blur (16px).
- **Outlines:** Subtle 1px borders in #E0E0E0 are used for input fields and data tables to maintain structure without adding visual weight.

## Shapes

The design system uses **Rounded** geometry to feel approachable and friendly. 

- **Standard Elements (Buttons, Inputs, Cards):** 0.5rem (8px) corner radius.
- **Large Containers (Hero sections, Large Image Cards):** 1.5rem (24px) corner radius.
- **Pill Elements (Tags, Category Chips):** Full round (999px) for a distinct "interactive" look.

Interactive elements should maintain these radii consistently to build a cohesive visual language.

## Components

### Buttons
- **Primary:** Solid Deep Green (#1B5E3B) with white text. High emphasis.
- **Secondary:** Outlined Deep Green with a 1px stroke. Used for secondary actions.
- **WhatsApp CTA:** Solid #2F7D4F with a Lucide "MessageCircle" icon. Positioned as a floating action button or a prominent card button for business contact.

### Cards
- **Business Cards:** Use white background, 8px radius. Include a top-right Badge: Gold (#D4AF37) for "BUMDes" and Green (#2F7D4F) for "UMKM".
- **Product Cards:** Focus on a large image, price in Bold Deep Green, and a small WhatsApp icon for instant inquiry.

### Navigation
- **Public Navbar:** Simple, high-contrast. Use a 72px height, white background, and a subtle bottom border.
- **Admin Sidebar:** Uses the Deep Green palette for the background with high-contrast icons. Active states should use a light green highlight strip on the left edge.

### Data Entry & Tables
- **Data Tables:** Clean rows with no vertical lines. Headers in Label-MD (Bold/Caps). Row hover state uses #E8F3EC.
- **Input Fields:** Soft gray borders, turning Deep Green on focus. Error states use #C62828 with a supporting caption.
- **Dropzones:** Dotted borders in #2F7D4F (20% opacity) with a centered "Upload" icon from the Lucide set.

### Icons
- Use **Lucide-style line icons** with a 1.5px or 2px stroke width. Icons should always be monochrome (either Primary Green or Neutral Gray) unless used as a status indicator.