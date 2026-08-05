# DigitalPro Agency — Commercial Native WordPress Theme

**DigitalPro Agency** is a high-performance, commercial-grade native WordPress theme engineered for creative marketing agencies, personal brand consultants, and enterprise SaaS performance marketers.

This theme features a high-end, Swiss-editorial dark aesthetic with glassmorphic containers, vignette backdrop layers, dynamic interactive modals, a live ROI strategy calculator, and a responsive case study slider.

## 🚀 Key Features

- **100% Native WordPress Implementation**: No React, Vite, Babel, or page builder plugins required.
- **Zero Heavy Build Tooling**: Runs on standard HTML5, CSS3, PHP 7.4+, and modular Vanilla JavaScript.
- **Interactive ROI Estimator**: Client-side financial calculator that projects impressions, qualified leads, and target ROAS based on ad spend sliders and campaign objectives.
- **Interactive Case Study Slider**: Dynamic case study showcase with before/after impact comparison and category tabs.
- **AJAX Inquiry Form**: Built-in nonced WordPress AJAX form submission (`wp_ajax_digitalpro_contact_form`).
- **Responsive Outer Frame Architecture**: Swiss editorial dark aesthetics with decorative background typography, vertical side rails, and glassmorphic canvas.
- **High-Performance Asset Enqueuing**: Standardized WordPress asset pipeline using `wp_enqueue_style()` and `wp_enqueue_script()`.

## 📋 Installation

### Option 1: Install from ZIP

1. Download and extract `digitalpro-agency-theme-v1.0.0.zip`.
2. Upload the extracted folder to your WordPress themes directory:

```text
wp-content/themes/digitalpro-agency-theme/
```
3. Log into WordPress Admin and navigate to **Appearance → Themes**.
4. Activate **DigitalPro Agency**.

### Option 2: Install from Theme Folder

1. Copy the theme folder directly into your WordPress installation:

```text
wp-content/themes/digitalpro-agency-theme/
```
2. Activate from **Appearance → Themes**.

## ⚙️ Theme Setup

1. Create a new page called **Home**.
2. Assign the **Front Page** template if needed.
3. Go to **Settings → Reading** and set **Your homepage displays** to **A static page**.
4. Choose **Home** as the homepage.

## 📌 Recommended Menu Setup

1. Go to **Appearance → Menus**.
2. Create a menu called **Main Navigation**.
3. Add the following custom links:
   - Expertise → `#about`
   - Services → `#services`
   - Cases → `#cases`
4. Assign the menu to the **Primary Header Menu** location.

## 🧩 Files Included

- `style.css`
- `functions.php`
- `header.php`, `footer.php`, `sidebar.php`, `searchform.php`
- `404.php`, `archive.php`, `single.php`, `page.php`, `front-page.php`
- `page-templates/template-fullwidth.php`
- `inc/` modules for theme setup, enqueue, AJAX, customizer, widgets, post types, compatibility, cleanup, and SEO
- `assets/` folder with theme JavaScript, editor styles, and images
- `screenshot.jpg`

## 🔧 Notes

- Requires **WordPress 6.0+** and **PHP 7.4+**.
- Use the native WordPress customizer to configure logos, colors, and widget areas.
- The theme is translation-ready with the `digitalpro` text domain.
