# module-xsearch-porto
# Amasty Advanced Search Compatibility for Porto Theme

> **Note:** This free solution adds partial/basic compatibility between Amasty Advanced Search and the Porto theme for Magento.

The module was created to address known issues that may occur when Amasty Advanced Search is used with Porto theme headers. It improves the search popup behavior and helps display search result blocks correctly inside the popup.

The module adds a new **Amasty Advanced Search** option to the Porto header search settings. This option should be selected to enable compatibility between Amasty Advanced Search and the Porto theme.

> Currently, this solution provides **partial compatibility**. Some Porto header types and theme configurations may still require additional styling adjustments.

---

## Installation

Run the following commands:

```bash
composer require amasty/module-advanced-search-porto
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento setup:static-content:deploy <your_locale>
php bin/magento cache:flush
```

See more details in the [Composer User Guide](https://amasty.com/docs/doku.php?id=magento_2:composer_user_guide).

---

## Usage

1. Open the Porto theme settings used for the header search configuration:
   **Porto → Settings Panel → Header → Search Type**

2. Select the **Amasty Advanced Search** option.
   This option must be enabled for the compatibility module to work correctly.

3. Go to the Advanced Search general settings:
   **Stores → Configuration → Extensions → Advanced Search**

4. In the **General Settings** section, find **Search Field Width** and set it to **Default** to avoid header layout issues.

5. Save the configuration and clear the Magento cache.

---

## Example: Enabling Amasty Advanced Search in Porto

1. Open the Porto header configuration section:
   **Porto → Settings Panel → Header**

2. Find the **Search Type** setting and select:
   **Amasty Advanced Search**

   
<img width="641" height="369" alt="Image" src="https://github.com/user-attachments/assets/aba1fbb4-7a44-4bf4-b120-66693c9594b1" />


4. Go to the Advanced Search module general settings, locate the **Search Field Width** setting, and set it to:
   **Default**

<img width="635" height="505" alt="Image" src="https://github.com/user-attachments/assets/046cd022-0448-4e2d-86b9-5fc1b996464c" />

---

## Known Limitations

The following functionality is not fully supported:

- **Popup Width (px)** may not work with all Porto header types.
- **Fullscreen Mode** is not supported.
- **Custom Search Field Width** values are not supported.
- Some Porto themes or header types may display incorrect popup sizes, colors, or widths.

