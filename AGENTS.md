# MageSuite_SpeculationRules

## Overview

- Module: `MageSuite_SpeculationRules`
- Namespace: `MageSuite\SpeculationRules`
- Package: `creativestyle/magesuite-speculation-rules`
- GitLab repo: `magesuite/speculation-rules`
- Project: reusable MageSuite module
- Depends on:
  - `Magento_Theme`: the `head.additional` block the script is rendered into
  - `Magento_Config` / `Magento_Backend`: the admin section
- Admin config: MageSuite tab, section `speculation_rules`
- ACL: `MageSuite_SpeculationRules::speculation_rules`
- Config reader: `Helper/Configuration.php`
- Docs: Confluence page linked in `README.md`

## Summary

Adds a `<script type="speculationrules">` tag with an admin-configurable JSON (Speculation Rules API) to every storefront page except checkout, so the browser prefetches likely next pages such as product tiles, navigation and teaser links. On customer login and logout it sends a `Clear-Site-Data: "prefetchCache", "prerenderCache"` header so pages prefetched in the guest state are not shown to a logged-in customer and vice versa.

## Features

### 1. Speculation rules script (MGS-5697)

- Entry: `Block/SpeculationRules.php` added as `magesuite.speculationrules` to `head.additional` in `view/frontend/layout/default.xml` (`ifconfig="speculation_rules/general/is_enabled"`); removed in `checkout_index_index.xml`
- Config: `speculation_rules/general/is_enabled`, default `0`; `speculation_rules/general/configuration` (textarea, `validate-json`), default a `prefetch` rule with `eagerness: moderate` for theme-creativeshop selectors (`.cs-product-tile__*`, `.cs-navigation__link`, `.cs-image-teaser__link`, ...) excluding `/customer/account` and `/checkout` links
- Logic:
  - the JSON is decoded and re-encoded with `JSON_HEX_TAG`, so a `</script>` in the config cannot close the tag; invalid JSON renders nothing
  - rendered through `SecureHtmlRenderer::renderTag()` (CSP nonce)
- Gotchas:
  - decode/re-encode as associative arrays turns an empty object `{}` into `[]`
  - the default selectors are theme-creativeshop classes; child themes with other markup need their own JSON
  - the `executionContext` directive was removed because browsers do not support it

### 2. Clear prefetch cache on auth change (MGS-5697)

- Why: prefetched pages kept the guest state (e.g. customer-group badges) after login (found in a client project)
- Entry: `Observer/ClearSpeculationCacheOnAuthStateChange.php` on `customer_login` and `customer_logout`, `etc/frontend/events.xml`
- Logic:
  - when the module is enabled for the current store, adds `Clear-Site-Data: "prefetchCache", "prerenderCache"` to the response (no replace of other headers)
- Gotchas:
  - only works where the login/logout response is the one sent to the browser (standard controllers); REST/GraphQL logins are not covered (frontend area only)

## Tests

- `Test/Unit/Block/SpeculationRulesTest.php` (runs on the integration framework's object manager): disabled config, rendering, invalid JSON, tag-breaking payload
- Run as in `mgs-cli` with `vendor/bin/phing tests:integration -Dfolder=vendor/creativestyle/magesuite-speculation-rules/Test/`
- Not covered: the observer
