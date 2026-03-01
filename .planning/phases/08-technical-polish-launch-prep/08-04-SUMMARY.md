---
phase: 08-technical-polish-launch-prep
plan: 04
subsystem: technical-seo
tags: [sitemap, robots, launch, checkpoint]
requires:
  - plans: [08-01, 08-02, 08-03]
    provides: performance, security, accessibility baseline
provides:
  - WordPress sitemap provider configuration
  - robots.txt sitemap directive
  - Human pre-launch checkpoint approval
key-files:
  modified: [functions.php]
task-commits:
  - 62e9f3f
checkpoint: approved
completed: 2026-03-01
---

# Phase 8 Plan 04 Summary

Completed sitemap/robots configuration and closed the Phase 8 launch-readiness checkpoint.

## Results

- Enabled sitemap hook and retained WordPress sitemap output.
- Excluded users sitemap provider for marketing-site context.
- Added `Sitemap: /wp-sitemap.xml` to robots output when site visibility is public.
- Human checkpoint approved after technical verification.

## Manual Pre-Launch Items (Tracked)

1. Fill real production constants in `inc/setup.php` (HubSpot, GTM, Maps, GBP, license, phone).
2. Uncomment HSTS header in `.htaccess` only after SSL is confirmed.
3. Add `define('DISALLOW_FILE_EDIT', true);` in `wp-config.php`.
4. Submit sitemap in Google Search Console.
