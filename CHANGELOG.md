# Changelog

## 2.2.0

### Added

- The settings also apply to the elements of Hyvä themes, which have other names there.

## 2.1.3

### Fixed

- Blocks without a name in the layout (for example the price renderers of the product list) broke the page in PHP 8.5
  production mode: the null name was used as an array key, which PHP 8.5 reports as deprecated and Magento turns into
  an exception. The category pages showed no products.

## 2.1.2

### Fixed

- With "Hide Minicart Quantity", the list of products in the minicart showed a scrollbar for a single product: the
  height the minicart sets for its list did not fit the shorter products. The list now has the height of its products
  and scrolls only if they are higher than 60% of the window.

## 2.1.1

### Fixed

- The setting "Hide Minicart Quantity" of 2.1.0 was inside the dependencies of "Hide Minicart" in
  `etc/adminhtml/system.xml`, which made the file invalid: Magento's console and the configuration in the admin
  stopped with an error. Do not use 2.1.0.

## 2.1.0

### Added

- "Hide Minicart Quantity" in the settings of the header hides the quantity field (with its update button) and the edit
  link of the products in the minicart, for example in a shop of unique items. The body of the pages gets the class
  `page-elements-hide-minicart-qty`, and the styles of the module hide these elements, which the browser renders.

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-core` 5.0, `infrangible/m2-foundation` 3.0 and `fewedev/base` 2.4.3.
- The plugins for the quantity field, the compare links and the product lists are `after` plugins instead of `around`
  plugins, the classes have native types and use constructor property promotion.

### Changed

- The settings are only read for the elements they act on, instead of all settings for every block of a page.
- The replacements are rendered with Magento's `BlockByIdentifier` instead of the deprecated `Magento\Cms\Block\Block`;
  the setting still stores the ID of the CMS block.
- The settings "Hide Crosssell", "Hide Upsell" and "Hide Related" are labeled "Hide Cross-Sells", "Hide Up-Sells" and
  "Hide Related Products"; their values are kept.

### Added

- Translations into 24 languages.
- Unit tests.
