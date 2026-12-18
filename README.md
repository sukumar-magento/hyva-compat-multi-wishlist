# Mage2Expert Multiple Wishlists – Hyvä Compatibility

Makes [Mage2Expert Multiple Wishlists](https://magentoexpert.co.in/extensions/multi-wishlist.html) work on
stores that use the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features, admin settings, emails and APIs. This module only
replaces its Luma (RequireJS / jQuery / Magento UI modal / LESS) storefront code with plain JavaScript,
native dialogs and Tailwind CSS compiled into your Hyvä theme, so no RequireJS is loaded on Hyvä pages.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert Multiple Wishlists](https://magentoexpert.co.in/extensions/multi-wishlist.html)
  (`mage2expert/module-multi-wishlist`) 1.x
- Hyvä Theme with `hyva-themes/magento2-compat-module-fallback`

## Installation

```bash
composer require mage2expert/hyva-compat-multi-wishlist
bin/magento setup:upgrade
bin/magento setup:di:compile          # production mode
bin/magento hyva:config:generate
```

Then rebuild your Hyvä theme's CSS so the module's styles are included:

```bash
cd app/design/frontend/<Vendor>/<theme>/web/tailwind
npm run build
```

In production mode, finish with `bin/magento setup:static-content:deploy` and `bin/magento cache:flush`.

## What it supports on Hyvä

- **Wishlist picker**: Hyvä's heart buttons (product page, category and search lists) open the picker
  instead of adding to the single native wishlist. It shows which wishlists already contain the product
  (with Remove), lets the customer choose a wishlist or create a new one, and asks guests to sign in.
  Selected product options and quantity on the product page are saved with the item.
- **Move to Wishlist** from the shopping cart into any wishlist
- **My Wishlists**: list with item counts and the default badge, create and delete wishlists
- **Wishlist page**: rename, change quantities, remove items, copy an item to another wishlist,
  Add to Cart / Add All to Cart, pagination
- Items that need options are sent to the product page with an **Update Wishlist** button, so the chosen
  options can be saved back to the wishlist item (or the item added to the cart)
- **Share**: shareable link with a Copy button and the email form; the public shared wishlist page with
  Add to Cart
- Keyboard and screen reader friendly dialogs (focus returns to the button that opened them)
- Works with Hyvä's Content Security Policy (strict CSP) mode

## Notes

- Includes a small Hyvä-only fix for the wishlist page: on Hyvä the page's pager could be created twice
  ("An element with a mage2expert.multiwishlist.wishlist.view.pager ID already exists"). The compatibility
  module prepares Magento's view object before that page builds, which avoids it. Luma is not affected.

## How it works

On Hyvä themes the base module's storefront templates are replaced by Hyvä versions with the same
controllers, settings and customer-data section. Luma themes keep using the base module unchanged.

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com
