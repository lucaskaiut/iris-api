---
name: git-publish
description: >-
  Stages all intended changes, bumps the root composer.json "version" using
  semantic versioning inferred from the diff, commits with a short English
  message, and pushes the current branch to origin. Use only when the user
  explicitly asks to publish, push, ship, or commit and push current work.
disable-model-invocation: true
---

# git-publish

**Invoke this skill only** when the user clearly wants to **publish** current work: push to remote, commit and push, “git publish”, enviar/publicar alterações, etc.

## Workflow

1. **Inspect** — `git status --short`; `git diff` and/or `git diff --stat` (more detail if needed). Classify change impact for SemVer.
2. **Bump `version`** in **root** `composer.json` — see below. If the key is missing, add `"version": "1.0.0"` unless the repo documents another policy, then apply normal increments.
3. **Stage** — `git add -A` from repo root for all changes meant for this shipment, except local-only artifacts the user asked to exclude. Include the updated `composer.json`.
4. **Commit** — one line, **English**, **short** (aim ≤ 72 chars), imperative. Examples: `bump version to 1.2.0`, `fix user factory state`, `add docker agent rules`.
5. **Push** — current branch to `origin`: if no upstream, `git push -u origin "$(git branch --show-current)"`; else `git push origin HEAD`.
6. **Report** — branch name, commit message, new `version` if changed, commit SHA after push when available.

If the worktree has **nothing to commit**, stop and tell the user.

## Semantic version (composer.json)

- Format: `MAJOR.MINOR.PATCH` only, no `v` prefix in JSON.
- On each publish: read current version, pick **one** of MAJOR / MINOR / PATCH, increment **exactly one** level (never two steps at once).
- If multiple change types apply, use the **highest** bump required.

| Bump | When |
|------|------|
| **MAJOR** `X+1.0.0` | Breaking changes: removed/changed public HTTP routes or API contracts, new required env without default, renamed/removed public commands or classes, destructive migrations, composer changes that are clearly breaking. |
| **MINOR** `X.Y+1.0` | Backward-compatible features: new endpoints, Artisan commands, jobs/events used in prod, additive-only migrations, new optional capabilities or deps. |
| **PATCH** `X.Y.Z+1` | Fixes, refactors without contract change, tests only, Pint/formatting, docs, `.agents` rules, CI tweaks, bugfixes without new public API. |

Prefer **PATCH** for changes that do not alter runtime behavior (e.g. only `.gitignore`) when anything is still being shipped.

Spec: [Semantic Versioning 2.0.0](https://semver.org/).

## Other project rules

- **Git** may run on the host even if Docker rules apply to PHP/Composer **execution**; editing `composer.json` is normal workspace work.
