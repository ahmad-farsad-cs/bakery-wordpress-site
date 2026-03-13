# Advanced WordPress Bakery Project (PowerShell / No Docker)

This package gives you a more commercial WordPress version of the bakery project for a role like **Honeycomb Creative**.

## Stack
- WordPress
- WooCommerce
- Advanced Custom Fields (ACF)
- Custom PHP theme
- Custom companion plugin
- JavaScript / CSS
- PowerShell setup scripts

## What makes this version stronger
- Custom **WordPress + WooCommerce** implementation instead of Spring Boot + React
- No theme builders like Elementor / Divi / WPBakery
- Reusable theme structure with `inc/`, templates, assets, and a small companion plugin
- Programmatic ACF field registration
- Commercial storefront sections: hero, featured products, promotional banners, testimonials, FAQ, shop archive, product page
- Better alignment with agency-style WordPress work

## Recommended local setup on Windows
Use **XAMPP**.

### 1) Install XAMPP
Install XAMPP with:
- Apache
- MySQL
- PHP

Default expected path:
`C:\xampp`

### 2) Download WordPress
Download WordPress from the official WordPress site and extract it into:
`C:\xampp\htdocs\hcb-bakery`

### 3) Start local services from PowerShell
Open PowerShell and run:
```powershell
Set-ExecutionPolicy -Scope Process Bypass
cd .\scripts
.\start-xampp.ps1
```
Then start **Apache** and **MySQL** in the XAMPP Control Panel.

### 4) Create database
Open:
`http://localhost/phpmyadmin`
Create a database named:
`hcb_bakery`

### 5) Install the custom theme and plugin from PowerShell
From the extracted project folder:
```powershell
Set-ExecutionPolicy -Scope Process Bypass
cd .\scripts
.\install-theme.ps1 -WordPressPath "C:\xampp\htdocs\hcb-bakery"
```

### 6) Run WordPress install
Open:
`http://localhost/hcb-bakery`

Use these values:
- Database name: `hcb_bakery`
- Username: `root`
- Password: *(blank by default in XAMPP)*
- Database host: `localhost`
- Table prefix: `wp_`

### 7) Activate everything in wp-admin
Go to:
`Appearance > Themes`
- Activate **HCB Bakery Pro**

Go to:
`Plugins`
- Activate **HCB Core**
- Install and activate **WooCommerce**
- Install and activate **Advanced Custom Fields**

### 8) Create the basic pages
Create:
- Home
- Shop
- About
- Contact
- Cart
- Checkout
- My Account

Then:
- Set **Home** as homepage in `Settings > Reading`
- Assign **Shop** page in WooCommerce settings

### 9) Add products
Add sample products in WooCommerce:
- Cakes
- Croissants
- Bread
- Macarons
- Gift boxes
- Seasonal pastries

Mark some as **Featured** to populate the homepage.

### 10) Edit homepage ACF content
Edit the Home page and fill the custom fields:
- Hero title
- Hero text
- Hero image
- CTA buttons
- Promo text

## Folder structure
```text
advanced-wp-bakery/
  theme/
    hcb-bakery/
  plugin/
    hcb-core/
  scripts/
    install-theme.ps1
    start-xampp.ps1
  README.md
```

## Resume / portfolio wording
Use this version instead of saying Spring Boot + React for this job:

**Bakery & Pastry E-Commerce Website (WordPress / WooCommerce / ACF / PHP / JavaScript)**
- Built a custom WordPress + WooCommerce bakery storefront using PHP, JavaScript, ACF, and custom theme templates without relying on page builders.
- Developed a commercial-style product catalog and merchandising experience for cakes, pastries, breads, and seasonal collections.
- Implemented reusable homepage sections, custom WooCommerce product views, and editor-friendly ACF-managed content for marketing and e-commerce pages.
- Organized the project with a maintainable theme/plugin structure suitable for team-based WordPress development and real client website workflows.

## Notes
- This is a strong **starter commercial codebase**, not a finished enterprise product.
- To make it even closer to production, next upgrades could include:
  - AJAX product filtering
  - custom order inquiry form
  - delivery date picker
  - subscription boxes
  - performance optimization
  - SEO schema markup
  - custom checkout fields
