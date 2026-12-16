---
created: 2026-11-11
title: The importer should rebuild a library page's body and attachments from its .md
area: import
gate: launch
source: 22.2 export Part 2 (library/), 22.2-EXPORT-LIBRARY-PLAN.md "README.md: the index and an honest import guide"
---

## Problem

The export's `library/` writes each published topic, event and page as Markdown with a `<title> files/` folder beside it. Uploading such a `.md` through the document importer today gives a Topic with the right title and searchable text, but the Topic's body is the importer's usual stub and the attachments in the files folder are not reattached. The library README says this plainly.

## Wanted

On import of a library `.md`: the body filled from the Markdown (rendered to the site's text format), front matter used for type, date and visibility where the importer allows it, and files from the beside-it folder attached with their relative links rewritten. Needed before a community is told it can move its pages into another LocalNodes site from the library alone.
