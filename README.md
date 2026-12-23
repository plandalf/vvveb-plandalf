# Plandalf for Vvveb

Drag a Buy button, inline Checkout or Deadline timer onto a page. Sellers need a Plandalf account. Free for your first $2k in sales.

Setup guide with screenshots: https://plandalf.com/docs/websites/vvveb

## Install and use

1. Download the [1.0.0 release ZIP](https://github.com/plandalf/vvveb-plandalf/releases/download/v1.0.0/plandalf-1.0.0.zip). In Plugins, open Installed Plugins, choose Upload plugin, select the ZIP and activate Plandalf.
2. Open Plugins > Plandalf. For Deadline timers replace admin.plandalf.dev with your shop's own host ending in .plandalf.dev. Enter the hostname alone. Save settings.
3. Open the page builder. In Components, expand Plandalf. Drag a component into the visible page layout and select it. Use the content properties to paste a Checkout link or slug, or enter a Timer slug. For a link, the final path segment identifies the Checkout. Use letters, digits, underscores or hyphens for slugs. A button can also use a Timer slug. Choose the button text and display options, save and check the public page. Missing or malformed identifiers hide the element. Verify the actual destination yourself.
4. To edit again, select the placeholder in the builder. To remove the plugin, deactivate it and delete it from Installed Plugins. Saved placeholders are empty divs.

Live is the default. Add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test.

## External service

The visitor's browser loads https://admin.plandalf.dev/js/plandalf-sdk.js asynchronously once on pages with a valid element, using your configured host in place of admin.plandalf.dev. Load on every page is optional and off by default. Plandalf serves the Checkout and timer. The plugin needs no API key and makes no server requests to Plandalf. See [content security policy](https://plandalf.com/docs/help/troubleshooting#csp).

## Verification and licence

Vvveb 1.0.9.0, Landing theme, SQLite and PHP 8.4.19 with DOM. Ran PHP lint, Node component registration and option checks, PHP markup tests, admin template rendering and HTTP body checks through ZIP installation, replacement and removal. In Chrome, uploaded and activated the ZIP, saved the settings, dragged each component onto a page, saved it, reopened it and opened the checkout from the published button. No payment was made. Run ./test.sh from the source checkout with php84 and Node. Licensed under AGPL-3.0-or-later. The settings layout adapts Vvveb's Insert Scripts template, copyright 2022 Ziadin Givan.
