---
phase: 08-technical-polish-launch-prep
plan: 02
subsystem: security
tags: [security, htaccess, xmlrpc, headers, caching, gzip]
requires:
  - plan: 08-01
    provides: head cleanup baseline
provides:
  - Root `.htaccess` hardening + caching + compression rules
  - Theme-level XML-RPC and generator hardening filters
key-files:
  created: [.htaccess]
  modified: [functions.php]
task-commits:
  - a24d128
  - 38476ff
completed: 2026-03-01
---

# Phase 8 Plan 02 Summary

Applied baseline hardening and repeat-visit performance rules.

## Results

- Created root `.htaccess` with:
  - WordPress rewrite rules
  - `Options -Indexes`
  - sensitive file blocks (`wp-config.php`, `.env`, `.htaccess`, `debug.log`, `xmlrpc.php`)
  - security headers (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`)
  - HSTS guidance (commented pending SSL confirmation)
  - gzip compression rules
  - browser caching rules (CSS/JS/images/fonts)
- Added `functions.php` filters:
  - `xmlrpc_enabled => false`
  - `the_generator => ''`

## Notes

- `DISALLOW_FILE_EDIT` remains a manual `wp-config.php` item.
- CSP intentionally omitted in `.htaccess` due to integration allowlist complexity (HubSpot/GTM/GA4/Fonts).
