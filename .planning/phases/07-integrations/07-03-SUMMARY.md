---
phase: 07-integrations
plan: 03
subsystem: integrations
tags: [gtm, google-maps, gbp, analytics, contact-page]
requires:
  - plan: 07-01
    provides: HubSpot tracking and form constants
  - plan: 07-02
    provides: schema markup
provides:
  - GTM head/noscript snippets on all pages (conditional on VIP_GTM_CONTAINER_ID)
  - Google Maps embed section on Contact page
  - Google Business Profile link section on Contact page
key-files:
  modified: [inc/hooks-global-components.php, page-contact.php]
task-commits:
  - c9f2028
  - 9cbe4dd
checkpoint: approved
completed: 2026-03-01
---

# Phase 7 Plan 03 Summary

Wired GTM snippets and Google Maps + GBP integration on the Contact page. All IDs remain empty string placeholders — code is fully live but dormant until real values are provided.

## Results

- Added `vip_render_gtm_head()` to `inc/hooks-global-components.php` via `wp_head` priority 1 — injects GTM `<script>` tag when `VIP_GTM_CONTAINER_ID` is non-empty.
- Added `vip_render_gtm_body()` via `wp_body_open` priority 1 — injects GTM `<noscript>` fallback iframe.
- Added Google Maps section to `page-contact.php`:
  - Renders `<iframe>` when `VIP_GOOGLE_MAPS_EMBED_URL` is non-empty.
  - Shows placeholder message when URL is empty (correct dev-mode behaviour).
- Added Google Business Profile section to `page-contact.php`:
  - Renders "See our Google reviews" link only when `VIP_GBP_URL` is non-empty.
  - Hidden when empty — no orphan markup.

## Notes

- GA4 is configured inside GTM (as a Google Tag) — no separate GA4 snippet is needed in theme code.
- Phase 7 checkpoint approved — all code verified correct; placeholders will activate when client provides real IDs.
- Pre-launch items tracked in Phase 8 checkpoint (08-04): fill in real HubSpot, GTM, Maps, and GBP values in `inc/setup.php`.
