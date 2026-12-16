---
title: "Clean Backend – Produkt-Extension für TYPO3 v13 und v14"
status: "open"
type: "feature"
priority: "medium"
owner: "@bb"
section: "product"
created_at: "2026-12-15"
completed_at: null
ticket_url: null
---

# Clean Backend – Produkt-Extension für TYPO3 v13 und v14

Produkt-Extension (Welt B der Orbit-Umbrella-Spec `~/Projekte/orbit/docs/todos/orbit/orbit.md`). Sie steht für sich
und kennt Orbit nicht. Orbit bindet sie über `butu/orbit-live` ein. Verbindliche Referenzen: Skill
`coding-conventions`, Skill `typo3-modern-code`, Skill `ui-design` für Design-Änderungen.

## 1. Kontext

Aufgeräumtes, ruhiges Backend-Design mit Branding (Farben, Login-Logo, Footnote) und reduzierten Seitentypen.
Herkunft: `github.com/butu/cleanbackend` (`butu/cleanbackend`), über `t3-orbit-packages` hierher ausgelagert
(Composer `butu/clean-backend`, Extension-Key `clean_backend`, Namespace `Butu\CleanBackend`).

## 2. Zielbild

Eine vermarktbare Extension auf Packagist und im TER, mit Screenshots vorher/nachher, Changelog, SemVer und grüner CI.
Unterstützt v13 LTS und v14, sofern das ohne doppelte Pflege des Themes möglich ist (siehe Entscheidungs-Gate R2).

## 3. Scope / Out of Scope

**Scope:** v13-Prüfung, CI-Matrix, Produkt-Doku, Release-Vorbereitung, Ablösung des alten Repos `butu/cleanbackend`.
**Out of Scope:** neues Design, Release selbst, Umstellung von astrob2.at.

## 4. Reuse-Analyse

Code und CSS aus `butu/cleanbackend` (Reuse-Score hoch), Branding-Erweiterung aus `t3-orbit-packages` P4.
QA-Setup aus `~/Projekte/orbit-packages`.

## 5. Architektur-Entscheidungen

| Thema | Stand | Entscheidung |
|---|---|---|
| Theme-Basis | v14-Backend-Theme über `be_users.user_settings.theme` und `[data-theme]`, CSS auf v14-Markup | v13 hat diese Theme-API nicht. Zwei Themes zu pflegen widerspricht „leicht zu warten“ |
| v13-Unterstützung | offen | **Entscheidungs-Gate R2:** Aufwand messen. Reicht ein kleines v13-Stylesheet ohne Theme-Umschalter, wird v13 unterstützt. Sonst bleibt Clean Backend v14-only und das README sagt das klar |
| PHP | `^8.5` | `^8.2`, falls v13 unterstützt wird, sonst `^8.2` trotzdem, weil v14 ab 8.2 läuft |
| `ext_emconf.php` | fehlt | In R4 nach Prüfung der Tailor-Anforderungen |
| Altes Repo | `butu/cleanbackend` | Nach dem ersten Release als abandoned markieren mit Verweis auf `butu/clean-backend` |

## 6. Datenmodell & DTOs

Keine Tabellen. Value Objects `BrandColors`, `LoginBranding` bleiben.

## 7. Umsetzungsplan in Inkrementen

- [x] **R1 Auslagerung:** eigenes Repo, Umbenennung, QA und Tests grün auf v14
- [ ] **R2 v13-Prüfung (Entscheidungs-Gate)**
  - [ ] v13.4-Testinstallation, Extension installieren, Unterschiede im Markup und in der Theme-API dokumentieren
  - [ ] Aufwand schätzen, Ergebnis Benjamin vorlegen, dann v13 umsetzen oder v14-only festschreiben
  - [ ] Bei v13: CI-Matrix PHP 8.2 + TYPO3 13.4 und PHP 8.5 + TYPO3 14.3, Smoke Login, Seitenbaum, Seitenmodul in beiden Versionen
- [ ] **R3 Produktqualität**
  - [ ] README: Vorher/Nachher-Screenshots, Installation, Branding-Einstellungen, Kompatibilitätstabelle, Contributing
  - [ ] Functional-Test für das Branding-Mapping auf die Core-Optionen
  - [ ] Deutsche Übersetzung vollständig
  - [x] CHANGELOG für 0.1.0 (erste öffentliche Version, SemVer unter 1.0)
- [ ] **R4 Release-Vorbereitung** (ohne Release)
  - [ ] Tailor-Anforderungen prüfen, GitHub Action für TER-Upload bei Tag
  - [ ] Extension-Key `clean_backend` im TER registrieren (macht Benjamin)
  - [x] Packagist-Vorbereitung 0.1.0 (v14-only, v13 bleibt späteres Gate): `homepage` und `support` in `composer.json`, `CONTRIBUTING.md`, PR-Vorlage, Kompatibilitätstabelle auf 0.1
  - [ ] Packagist-Eintrag anlegen und Tag `0.1.0` pushen (macht Benjamin)

## 8. Risiken + Gegenmaßnahmen

| Risk | Trigger | Validation | Mitigation |
|---|---|---|---|
| Core-Markup ändert sich in einem Minor-Update | CSS-Selektoren greifen nicht mehr | Visueller Smoke nach jedem Core-Update (Renovate-PR) | Selektoren auf stabile Core-Klassen beschränken, CSS-Variablen vor Selektoren bevorzugen |
| v13 verdoppelt die Pflege | Eigene Markup-Variante nötig | Gate R2 | v14-only festschreiben |
| Branding überschreibt Core-Defaults ungewollt | Leere Einstellungen | Functional-Test R3 | Nur gefüllte Werte mappen (bereits so umgesetzt) |

## 9. QA/Validierung

`composer qa` und `composer test` grün, visueller Smoke im Backend (Login, Seitenbaum, Seitenmodul, Liste) je
unterstützter Version, keine neuen Log-Fehler.

## 10. Akzeptanzkriterien

- [ ] Kompatibilität entschieden und in README und `composer.json` konsistent
- [ ] README mit Vorher/Nachher-Screenshots
- [ ] Release-Ablauf (Tag → Packagist + TER) dokumentiert und vorbereitet
- [ ] Kein Bezug zu Orbit oder astrob2 im Repo

## 11. Handoff an Builder

Builder: `designer` für CSS und visuelle Smokes, `coder` für CI, Tests und Release-Vorbereitung. R2 endet mit einer
Entscheidung von Benjamin. Screenshots und TER-/Packagist-Konten macht Benjamin.

## 12. Cleanup-Plan

- [ ] Altes Repo `butu/cleanbackend` nach Release als abandoned markieren
- [ ] `grep -ri "orbit\|astrob2\|t3-clean\|cleanbackend" .` ohne Treffer außer CHANGELOG-Migrationshinweis
