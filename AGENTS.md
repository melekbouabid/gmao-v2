# AGENTS.md

## Project Overview

This repository is a Laravel 12 proof of concept for the GMAO installation module. The main domain object is `Installation`, with profile-specific branches for IRM/MRI and CathLab.

Use these docs as the source of truth for project intent and current scope:

- [README.md](README.md)
- [docs/installation-graph.md](docs/installation-graph.md)
- [docs/poc_implementation_split.md](docs/poc_implementation_split.md)

## Working Rules

- Keep changes small and aligned with existing Laravel conventions.
- Prefer existing layers: controllers in `app/Http/Controllers`, policies in `app/Policies`, services in `app/Services`, graph logic in `app/Services/Graph`, and tests in `tests`.
- Treat the POC docs as guidance, but verify against the current code and migrations before changing schemas or behavior.
- Reuse existing services such as `InstallationStatusService`, `InstallationBudgetService`, and the graph readiness strategies instead of duplicating logic.
- Do not widen the scope of a change just because adjacent code looks incomplete.

## Domain Conventions

- `Installation` is the parent record; profile data belongs in the matching child profile table.
- Status changes and access control should go through the existing policy/service layer.
- The graph feature is strategy-based; profile-specific rules belong in the matching readiness strategy class.
- Repository docs intentionally separate the MRI and CathLab workstreams; keep that split visible in code and tests.

## Verification

- For backend changes, run `php artisan test` when practical.
- For frontend asset changes, run `npm run build`.
- If you touch setup or environment behavior, prefer validating through the documented Composer and Artisan scripts in [composer.json](composer.json).

## Notes for Agents

- Prefer linking to existing documentation rather than repeating it here.
- If a task touches the installation graph or the POC split, review the linked docs first.
- When a change depends on unclear business rules, confirm the rule in code or docs before editing.