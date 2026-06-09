# Agents Agency WordPress Theme

A classic WordPress theme for the Agents Agency landing page. Built with vanilla PHP + CSS — no React, no page builders, no commercial plugins.

## Features

- 8-section landing page (Navbar, Hero, Customers, Services, Testimonials, Pricing, Contact, Footer)
- Dark design system with cyan (#06B6D4) accent
- Inter font via Google Fonts CDN
- Inline SVG icons (Lucide/Tabler style)
- Smooth scroll navigation
- Sticky navbar
- Desktop-optimized (1440px max-width)

## Installation

1. Copy the `agents-agency/` folder to your WordPress themes directory:
   ```
   wp-content/themes/agents-agency/
   ```

2. Log in to your WordPress admin panel (wp-admin).

3. Go to **Appearance > Themes** and activate **Agents Agency**.

4. Set the front page:
   - Go to **Settings > Reading**
   - Set "Your homepage displays" to "A static page"
   - Create a blank page titled "Home" and set it as the Homepage

5. The theme will automatically use `front-page.php` as the homepage template.

## File Structure

```
agents-agency/
  style.css          - Theme header + base CSS reset
  functions.php      - Enqueue scripts/styles, theme setup
  front-page.php     - Main template (all 8 sections)
  assets/
    logo.png         - Theme logo (146x34px)
    css/
      main.css       - All section styles + design system
    js/
      smooth-scroll.js - Anchor link smooth scroll
  README.md          - This file
```

## Design System

| Token | Value |
|-------|-------|
| Background dark | #09090B |
| Background mid | #27272A |
| Card background | #18181B |
| Primary text | #F4F4F5 |
| Muted text | #A1A1AA |
| Accent (CTA) | #06B6D4 |
| Accent dark | #083344 |
| Border | rgba(255,255,255,0.1) |

Typography uses **Inter** loaded from Google Fonts CDN.

## Requirements

- WordPress 5.0+
- PHP 7.4+
- No plugins required

## License

GNU General Public License v2 or later.
