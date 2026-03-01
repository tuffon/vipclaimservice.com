---
phase: 07-integrations
plan: 02
subsystem: integrations
tags: [schema, json-ld, seo, localbusiness, faqpage]
requires:
  - plan: 07-01
    provides: integration constants and runtime module hooks
provides:
  - LocalBusiness schema on all pages
  - FAQPage schema on `/faq/` only
  - Schema module wired into theme bootstrap
key-files:
  created: [inc/schema.php]
  modified: [functions.php]
task-commits:
  - 2cac7fa
  - cdd2996
completed: 2026-03-01
---

# Phase 7 Plan 02 Summary

Implemented JSON-LD schema output for LocalBusiness and FAQ content.

## Results

- Added `inc/schema.php` with:
  - `vip_render_schema_localbusiness()` on all pages.
  - `vip_render_schema_faqpage()` gated by `is_page( 'faq' )`.
- LocalBusiness schema uses project constants (`VIP_PHONE_DISPLAY`, `VIP_GBP_URL`) rather than hardcoded values.
- Loaded schema module in `functions.php` under the Phase 7 includes block.

## Notes

- FAQPage schema is included for structured content understanding; rich result eligibility is restricted for standard business sites.
- First-party review schema was intentionally omitted per current Google policy.
