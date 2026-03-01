---
phase: 07-integrations
plan: 01
subsystem: integrations
tags: [hubspot, tracking, forms, wordpress]
requires:
  - phase: 06-trust-conversion-implementation
    provides: contact conversion surface and form container markup
provides:
  - Integration constants in setup
  - Conditional HubSpot tracking snippet in head
  - Lazy-loaded HubSpot forms bootstrap script
  - Contact form now fed from constants (not inline empty strings)
key-files:
  created: [assets/js/hubspot-forms.js]
  modified: [inc/setup.php, inc/hooks-global-components.php, functions.php, page-contact.php]
task-commits:
  - c525862
  - 1931540
  - 473fd77
  - c154d58
  - 70f551e
completed: 2026-03-01
---

# Phase 7 Plan 01 Summary

Implemented HubSpot integration plumbing with safe placeholder defaults.

## Results

- Added constants: `VIP_HUBSPOT_PORTAL_ID`, `VIP_HUBSPOT_FORM_ID_CONTACT`, `VIP_GTM_CONTAINER_ID`, `VIP_GOOGLE_MAPS_EMBED_URL`, `VIP_GBP_URL`.
- Added conditional HubSpot tracking in `wp_head` (silent when portal ID is empty).
- Added `assets/js/hubspot-forms.js` to lazy-load HubSpot Forms SDK and initialize `.hs-embed-container` nodes.
- Enqueued new HubSpot forms script in footer.
- Updated `page-contact.php` to pass HubSpot IDs from constants.
