---
phase: 06-trust-conversion-implementation
plan: 02
subsystem: backend
tags: [wordpress, cpt, meta-box, template]
requires:
  - phase: 03-content-architecture-cpt
    provides: CPT/meta/template patterns
  - phase: 05-core-page-templates
    provides: section composition patterns
provides:
  - `vip_case_study` CPT at `/case-studies/{slug}/`
  - Outcome meta box fields (claim type, insurer offer, settlement, delta)
  - Single case study template with structured outcome bar + narrative + CTA
affects: [TRST-07, phase-6-trust-surface]
key-files:
  created: [inc/cpt-case-studies.php, inc/meta-case-study.php, single-vip_case_study.php]
  modified: [functions.php, assets/css/sections.css]
task-commits:
  - 2b1de52
  - d8af6f9
  - 2fe1e52
  - 0f44db7
completed: 2026-03-01
---

# Phase 6 Plan 02 Summary

Implemented the case-study system: CPT registration, admin outcome fields, theme wiring, and a dedicated single template.

## Results

- Added `vip_case_study` CPT with rewrite slug `case-studies`, `has_archive: false`, and one-time rewrite version option guard.
- Added outcome data meta box for:
  - `vip_case_claim_type`
  - `vip_case_initial_offer`
  - `vip_case_final_settlement`
  - `vip_case_delta`
- Wired new modules in `functions.php`.
- Added `single-vip_case_study.php` template with:
  - GP content/main wrappers
  - Page header + optional claim type
  - Conditional outcome stat bar
  - Narrative content area
  - CTA banner
- Added supporting case-study styles in `assets/css/sections.css`.
