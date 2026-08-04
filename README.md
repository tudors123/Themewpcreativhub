# DigitalPro Agency — Commercial Native WordPress Theme

**DigitalPro Agency** is a high-performance, commercial-grade native WordPress theme engineered for creative marketing agencies, personal brand consultants, and enterprise SaaS performance marketers. 

This theme features a high-end, Swiss-editorial dark aesthetic with glassmorphic containers, vignette backdrop layers, dynamic interactive modals, a live ROI strategy calculator, and a responsive case study slider.

---

## 🚀 Key Features

- **100% Native WordPress Implementation**: No React, Vite, Babel, or page builder plugins required.
- **Zero Heavy Build Tooling**: Runs on standard HTML5, CSS3, PHP 7.4+, and modular Vanilla JavaScript.
- **Interactive ROI Estimator**: Client-side financial calculator that projects impressions, qualified leads, and target ROAS based on ad spend sliders and campaign objectives.
- **Interactive Case Study Slider**: Dynamic case study showcase with before/after impact comparison and category tabs.
- **AJAX Inquiry Form**: Built-in nonced WordPress AJAX form submission (`wp_ajax_digitalpro_contact_form`).
- **Responsive Outer Frame Architecture**: Swiss editorial dark aesthetics with decorative background typography, vertical side rails, and glassmorphic canvas.
- **High-Performance Asset Enqueuing**: Standardized WordPress asset pipeline using `wp_enqueue_style()` and `wp_enqueue_script()`.

---

## 🛠️ Theme Installation

1. **Upload Theme Folder**:
   - Compress the `digitalpro-agency-theme` folder into a `.zip` archive or copy the folder directly to your WordPress installation directory:
     ```text
     wp-content/themes/digitalpro-agency-theme/
     ```
2. **Activate the Theme**:
   - Log into your WordPress Dashboard (`wp-admin`).
   - Navigate to **Appearance -> Themes**.
   - Locate **DigitalPro Agency** and click **Activate**.

3. **Set Up Front Page**:
   - Go to **Pages -> Add New** and title it "Home".
   - Under **Page Attributes**, set the Template to **Front Page Template** (or leave default as the theme automatically serves `front-page.php`).
   - Navigate to **Settings -> Reading**.
   - Select **A static page**, and set **Homepage** to "Home".

---

## 📋 Navigation Menu Setup

1. Go to **Appearance -> Menus**.
2. Create a new menu named "Main Navigation".
3. Add custom section links:
   - **Expertise**: `#about`
   - **Services**: `#services`
   - **Cases**: `#cases`
4. Under **Menu Settings**, check **Primary Header Menu**.
5. Save Menu.

---

## ✏️ How to Edit Content

- **Front Page Content**: Edit `front-page.php` directly or hook dynamic custom fields (e.g., ACF or standard custom post types) into the services and cases arrays.
- **Images**: Theme images are located in `assets/images/`. Replace `hero_3d_sculpture_1785883049758.jpg`, `about_3d_torus_1785883064467.jpg`, or `case_3d_fluid_1785883077510.jpg` with your own assets using `get_template_directory_uri()`.
- **Form Submissions**: Form inquiries are handled via standard WordPress `wp_mail()` sending directly to the site administrator email configured in **Settings -> General**.
