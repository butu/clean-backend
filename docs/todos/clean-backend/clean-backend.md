---
title: "Clean Backend – product extension for TYPO3 v13 and v14"
status: "open"
type: "feature"
priority: "medium"
owner: "@bb"
section: "product"
created_at: "2026-12-15"
completed_at: null
ticket_url: null
---

# Clean Backend – product extension for TYPO3 v13 and v14

Product extension (world B of the Orbit umbrella spec `~/Projekte/orbit/docs/todos/orbit/orbit.md`). It stands on its own
and does not know Orbit. Orbit includes it via `butu/orbit-live`. Binding references: skill
`coding-conventions`, skill `typo3-modern-code`, skill `ui-design` for design changes.

## 1. Context

Tidy, calm backend design with branding (colors, login logo, footnote) and reduced page types.
Origin: `github.com/butu/cleanbackend` (`butu/cleanbackend`), moved here via `t3-orbit-packages`
(Composer `butu/clean-backend`, extension key `clean_backend`, namespace `Butu\CleanBackend`).

## 2. Target picture

A marketable extension on Packagist and in the TER, with before/after screenshots, changelog, SemVer and green CI.
Supports v13 LTS and v14, as long as that is possible without maintaining the theme twice (see decision gate R2).

## 3. Scope / out of scope

**Scope:** v13 check, CI matrix, product docs, release preparation, replacing the old repo `butu/cleanbackend`.
**Out of scope:** new design, the release itself, migration of astrob2.at.

## 4. Reuse analysis

Code and CSS from `butu/cleanbackend` (reuse score high), branding extension from `t3-orbit-packages` P4.
QA setup from `~/Projekte/orbit-packages`.

## 5. Architecture decisions

| Topic | Status | Decision |
|---|---|---|
| Theme base | v14 backend theme via `be_users.user_settings.theme` and `[data-theme]`, CSS on v14 markup | v13 does not have this theme API. Maintaining two themes contradicts "easy to maintain" |
| v13 support | open | **Decision gate R2:** measure the effort. If a small v13 stylesheet without theme switcher is enough, v13 is supported. Otherwise Clean Backend stays v14-only and the README says so clearly |
| PHP | `^8.5` | `^8.2` if v13 is supported, otherwise `^8.2` anyway, because v14 runs from 8.2 |
| `ext_emconf.php` | missing | In R4 after checking the Tailor requirements |
| Old repo | `butu/cleanbackend` | After the first release mark it as abandoned with a pointer to `butu/clean-backend` |

## 6. Data model & DTOs

No tables. Value objects `BrandColors`, `LoginBranding` stay.

## 7. Implementation plan in increments

- [x] **R1 Extraction:** own repo, renaming, QA and tests green on v14
- [ ] **R2 v13 check (decision gate)**
  - [ ] v13.4 test installation, install the extension, document differences in markup and in the theme API
  - [ ] Estimate the effort, present the result to Benjamin, then implement v13 or settle on v14-only
  - [ ] For v13: CI matrix PHP 8.2 + TYPO3 13.4 and PHP 8.5 + TYPO3 14.3, smoke login, page tree, page module in both versions
- [ ] **R3 Product quality**
  - [ ] README: before/after screenshots, installation, branding settings, compatibility table, contributing
  - [ ] Functional test for the branding mapping onto the core options
  - [ ] German translation complete
  - [x] CHANGELOG for 0.1.0 (first public version, SemVer below 1.0)
- [ ] **R4 Release preparation** (without release)
  - [ ] Check Tailor requirements, GitHub Action for TER upload on tag
  - [ ] Register extension key `clean_backend` in the TER (Benjamin does this)
  - [x] Packagist preparation 0.1.0 (v14-only, v13 remains a later gate): `homepage` and `support` in `composer.json`, `CONTRIBUTING.md`, PR template, compatibility table for 0.1
  - [ ] Create the Packagist entry and push tag `0.1.0` (Benjamin does this)

## 8. Risks + mitigations

| Risk | Trigger | Validation | Mitigation |
|---|---|---|---|
| Core markup changes in a minor update | CSS selectors no longer match | Visual smoke after every core update (Renovate PR) | Limit selectors to stable core classes, prefer CSS variables over selectors |
| v13 doubles the maintenance | Own markup variant needed | Gate R2 | Settle on v14-only |
| Branding unintentionally overrides core defaults | Empty settings | Functional test R3 | Map only filled values (already implemented this way) |

## 9. QA/validation

`composer qa` and `composer test` green, visual smoke in the backend (login, page tree, page module, list) per
supported version, no new log errors.

## 10. Acceptance criteria

- [ ] Compatibility decided and consistent in README and `composer.json`
- [ ] README with before/after screenshots
- [ ] Release process (tag → Packagist + TER) documented and prepared
- [ ] No reference to Orbit or astrob2 in the repo

## 11. Handoff to builder

Builder: `designer` for CSS and visual smokes, `coder` for CI, tests and release preparation. R2 ends with a
decision by Benjamin. Benjamin takes care of screenshots and TER/Packagist accounts.

## 12. Cleanup plan

- [ ] Mark the old repo `butu/cleanbackend` as abandoned after release
- [ ] `grep -ri "orbit\|astrob2\|t3-clean\|cleanbackend" .` without hits except the CHANGELOG migration note
