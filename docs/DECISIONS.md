# Decisions

## Meaning

The choices behind Highlight Unread Posts that would be expensive to reverse or easy to undo by accident, with their reasons where known. It covers this repository only.

## Rebuilt for phpBB 3.3 without `wolfsblvt/core`

**Date:** 2026-12-09 · **Status:** Current

The extension is a fresh implementation for phpBB 3.3 and does not depend on `wolfsblvt/core`.

**Why.** It has to work on a stock board, and a shared helper extension is a second thing to install and keep current.

## No upgrade path from the 3.1 version

**Date:** 2026-12-09 · **Status:** Current

The 3.3 version does not migrate settings or data from the 3.1 version. A board that still has the old one disables it and deletes its data before installing this one.

**Why.** The code was written fresh, not ported.

## GPL-2.0-only

**Date:** 2026-12-09 · **Status:** Current

The extension is licensed under GPL-2.0-only.

**Why.** phpBB is, and the extension runs as part of it.

## The repository is named `phpbb-ext-highlightunreadposts`

**Date:** 2026-12-09 · **Status:** Current

The GitHub repository is `phpbb-ext-highlightunreadposts`, following the `phpbb-ext-<name>` pattern. The extension itself stays `wolfsblvt/highlightunreadposts`, so the install folder does not carry the prefix.

**Why.** It is the naming pattern for Wolfsblvt's phpBB extension repositories.

## The colour is checked on save and again on output

**Date:** 2026-12-09 · **Status:** Current

The setting accepts only a six-digit HTML colour such as `#669933`, offered through the browser's colour picker. The listener refuses anything else on save, and checks the stored value again before passing it to the template; an invalid stored value is ignored and the stylesheet's default colour applies.

**Why.** The value is printed into a `<style>` block. phpBB 3.3 has no built-in colour validator, and a value can reach the database without passing the form, so the save check alone does not make the output safe.
