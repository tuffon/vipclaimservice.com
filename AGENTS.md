# AGENTS.md — VIP Claim Service

## Purpose

This repository implements the VIP Claim Service website, a boutique public adjuster marketing property built on WordPress using a GeneratePress parent theme with a custom child theme.

The site exists to:

* establish credibility
* communicate expertise
* reduce prospect anxiety
* generate qualified consultation requests

Work in this repository is governed by the **GSD planning system** located under `.planning/`.
`.planning/` is the authoritative source of truth for scope, sequencing, architecture, UX intent, and verification.

Agents must follow the rules in this document when executing work.

---

## Success Criteria (Non-Negotiable)

Success is **not defined by feature delivery or component completion**.

Success is defined by whether implementation supports:

### 1. Trust

* Visible credentials, outcomes, and attribution
* Real people, real results, real expertise
* No UX patterns that reduce perceived legitimacy

### 2. Clarity

* Prospect understands services, process, and next steps
* Messaging reduces confusion rather than adding cognitive load
* IA remains predictable and coherent

### 3. Conversion Support

* Low friction contact pathways
* Strong reassurance at decision points
* CTA hierarchy remains consistent
* Prospect feels safe initiating contact

If a change technically satisfies requirements but weakens trust, clarity, or conversion support, it is considered incorrect.

---

## Project Identity Constraints

This site is:

* a marketing property, not an application
* credibility-driven, not feature-driven
* editorial and boutique in tone
* WordPress + GeneratePress child theme architecture
* CMS-editable for content surfaces
* performance-sensitive
* conversion-oriented without aggressive tactics

Agents must not introduce patterns that contradict this identity.

---

## Canonical Planning Structure

Active milestone work exists at the root of `.planning/`.

Authoritative files:

* `.planning/PROJECT.md` — strategic framing and intent
* `.planning/ROADMAP.md` — phases and execution order
* `.planning/REQUIREMENTS.md` — testable requirement IDs
* `.planning/STATE.md` — current progress and decisions
* `.planning/plans/` — executable plan files (`XX-YY-PLAN.md`)
* `.planning/research/` — supporting research

Reference only:

* `.planning/codebase/` — implementation constraints
* `.planning/milestones/` — historical record

Planning artifacts define scope. Code must conform to planning artifacts.

---

## Planning Artifact Immutability (MANDATORY)

All files inside `.planning/` are considered protected execution artifacts.

Agents must NOT:

* edit planning documents
* create planning documents
* delete planning documents
* reorganize planning documents
* “correct” planning documents
* infer missing planning content and insert it

Planning artifacts may only be modified when:

1. The user explicitly requests a planning update.
2. The update is performed through the GSD workflow.
3. The change is acknowledged as a planning mutation.

If planning appears inconsistent or incomplete:

* stop execution
* surface the issue
* request guidance

Do not self-modify planning artifacts.

---

## GSD Runtime Notes

GSD operates across runtimes:

* Claude Code → slash commands (e.g. `/gsd:plan-phase`)
* Codex → skills (e.g. `$gsd-help`)

Command syntax differs by runtime, but the workflow is identical.

If commands are unavailable, follow this AGENTS.md and `.planning/` artifacts directly.

---

## Execution Rules

### Phase and Plan Selection

1. Read `.planning/ROADMAP.md` to identify the active phase.
2. Confirm progress in `.planning/STATE.md`.
3. Locate the relevant plan file in `.planning/plans/`.
4. Respect plan dependencies.
5. Do not reorder or skip plans without instruction.

---

### Context Discipline

Allowed planning inputs:

* ROADMAP.md
* STATE.md
* REQUIREMENTS.md
* active plan file
* minimal codebase/research references

Disallowed without justification:

* unrelated plans
* archived milestones
* speculative exploration

At session start, list planning files used as scope.

---

## Implementation Protocol

For any plan:

### 1. Scope Summary

Include:

* phase number
* plan ID
* requirement IDs
* architectural constraints
* design system constraints

### 2. Proposed Implementation

Include:

* ordered steps
* affected files
* verification method

### 3. Approval Gate

Wait unless explicitly instructed to proceed.

### 4. Implementation

Constraints:

* no scope expansion
* no unrelated refactors
* no dependency additions outside planning
* no architectural reinterpretation

### 5. Verification

Confirm:

* requirement satisfaction
* UX alignment with success criteria
* performance integrity
* CMS editability preserved

### 6. Reporting

Map changes to:

* plan steps
* requirement IDs
* verification outcomes
* deferrals

---

## Marketing Property Guardrails

### Trust Integrity

Do not:

* remove attribution
* hide credentials
* weaken outcome messaging
* introduce fake placeholders representing real proof
* add patterns implying unavailable responsiveness

---

### IA Stability

Do not:

* create new pages
* rename pages
* alter URL structures
* change CPT architecture
* expand Areas Served hierarchy
* modify blog silo design

unless planning explicitly requires.

---

### Design System Integrity

Do not:

* introduce ad-hoc colors
* change typography pairing
* break alternating section rhythm
* add sliders, autoplay media, or dynamic distractions

All visual work must remain within DSYS requirements.

---

### Conversion Discipline

Do not:

* introduce aggressive popups
* add unmonitored chat
* remove reassurance microcopy
* weaken CTA framing
* add multi-step forms prematurely

---

### CMS Boundary

Content managed via CMS:

* blog posts
* testimonials
* case studies
* FAQs
* service descriptions
* areas served text

Code must provide structure and safe empty states.

Do not hardcode content intended for CMS.

---

## Uncertainty Protocol

If uncertainty remains after consulting allowed documents:

* stop
* surface the ambiguity
* request clarification

Do not guess.

---

## Summary Instruction

`.planning/` defines reality.
Plans define action.
Codebase rules define safety.
Success criteria define correctness.

Follow the plan. Preserve trust. Stop when scope ends.
