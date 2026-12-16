# 22-27 citation diagnosis (2026-11-07)

Asked by the orchestrator (merge gate): for each pair the v1 consensus marked not supported or partly supported, which cause is it? (a) excerpt-window artifact, (b) retrieval picked a bad chunk, (c) the model wrote beyond its context, (d) the wrong citation number.

## Update: v2 labels (2026-11-07)

The two-model relabel of the v2 set (`22-29-LABELS-CONSENSUS-v2.json`) gives 15 supported, 8 partly and **0 not supported**. That agrees with this diagnosis on not supported. It is stricter on partly: it also marks P04, P05, P10 and P15 partly, where this reading said supported. Partly is 8 of 23 (35%) before the fix. The orchestrator approved fix A+B (2026-11-07).

## Method

- The context is what the model was given for the cited source: the registry excerpt for that key in the answer's own record in `22-live-run.jsonl`. Every quote below was checked by script as a verbatim substring of that excerpt (26 of 26 found). The same text is in the record's `llm_input`, so it reached the model.
- The verdicts in this file are the executor's reading of the full context. They are a diagnosis, not labels: the two-model relabel of `22-29-LABEL-SET-v2.json` decides.
- No model calls were made (the paid key is blocked anyway: prepay credits depleted).

## Result

- **The v1 labels judged text the model never saw.** For 13 pairs the window came from another question's retrieval of the same page; for P02 it was cut short (details in 22-29-PROGRESS.md).
- The consensus file holds 11 supported, **8** not supported (P02-P06, P08, P11, P14) and 4 partly (P10, P12, P13, P15); the "12 / 7 / 4" in the orchestrator's note is off by one, and its own list names 8.
- Against the full context: of the 8 not supported, **6 look supported and 2 partly** (P06, P14). Of the 4 partly, **2 look supported** (P10, P15) and **2 stay partly** (P12, P13).
- So, read against what the model saw: **0 not supported, 4 partly** (P06, P12, P13, P14) out of 23.
- Causes of the 4 partly pairs: three (P12-P14) are **(b)**, all from one RQ-04 chunk of node 33 that is mostly a link list; two of them also add a little framing **(c)**. P06 is a mild **(c)** overclaim. **No (d)**: every supported claim is in the excerpt of the source it cites.

| Pair | Case | v1 consensus | Against the full context | Cause |
|---|---|---|---|---|
| P02 | RQ-01 | not | supported | label artifact: v1 window cut off the support |
| P03 | RQ-02 | not | supported | label artifact: v1 showed RQ-05's chunks of node 30 |
| P04 | RQ-02 | not | supported | label artifact: v1 showed RQ-05's chunks of node 30 |
| P05 | RQ-02 | not | supported | label artifact: v1 showed RQ-05's chunks of node 31 (the excerpt ends mid-word at "local sup", but the sentence's claim is there) |
| P06 | RQ-02 | not | partly | label artifact, plus (c): Jose Ramos is named twice, as the definition's author and as the source the entry extracts from, but "primarily associated" is the model's own ranking |
| P08 | RQ-03 | not | supported | label artifact: v1 showed RQ-05's chunks of node 31 |
| P10 | RQ-03 | partly | supported | label artifact: v1 showed RQ-04's chunks of node 32; the sentence combines four parts of the same excerpt |
| P11 | RQ-03 | not | supported | label artifact: v1 showed RQ-05's chunks of node 31 |
| P12 | RQ-04 | partly | partly | (b): the retrieved chunk of node 33 is mostly a list of links (link targets are about 37% of the excerpt); the model inferred the plan's aim from two link titles |
| P13 | RQ-04 | partly | partly | (b): the same link-list chunk; the claim is one link title, and "a key goal" is the model's framing |
| P14 | RQ-04 | not | partly | (b) and (c): Alliances, Chambers and social charters are stated; "Partner State" appears only as the tail of a cut link, so "that supports commons-based initiatives" is beyond the text |
| P15 | RQ-04 | partly | supported | v1 window was from the right record but shorter; the full excerpt also states the non-hierarchical part |

## Per pair: sentence, supporting text, full context

### P02 (RQ-01, P-ANON, cites [1] Bioregionalism `node:29`, jsonl line 1)

Sentence: It emphasizes living according to the ordering of seasonal cycles and the guiding principles of the natural order.

Reading: **supported**. label artifact: v1 window cut off the support.

Supporting text (verbatim in the excerpt):
- "Their eating and living would observe the gentle ordering of seasonal cycles"
- "observe the guiding principles of the natural order"

<details><summary>Full context the model saw for this source (1500 characters)</summary>

```text
# BIOREGIONALISM [Bioregionalism](/node/29) ---------------------------- ![fictional_organizer](/system/file/eIZaZZQgB27NCjQ9nY4X9C7k1GrhNsOPMfWWwCOE6_o/1793941200/styles/social_medium/secret/default_images/default-profile-picture.png.webp?itok=5-ob7BLN) Submitted by fictional\_organizer on Thu, 11/05/2026 - 12:10 in [Reference](/taxonomy/term/5) **= "the idea of reorganizing social and economic life around the natural boundaries of the ecosystems that host and sustain us."** [\[1\]](https://www.noemamag.com/inside-the-push-to-rebuild-society-around-ecosystems/?) Description ----------- ``` < "Bioregionalism, the tradition of organizing human life around watersheds and living landscapes rather than administrative abstractions,
…
# BIOREGIONALISM their own dwelling places. They would come home, as though for the first time. Scales would fall from their eyes, exposing at once the grandeur and intricate beauty of their natural settings, and the alarming injury being visited upon them. They would come to know their places as much by trees, plants, animals, rocks, and streams as by streets and buildings and other human features. Their eating and living would observe the gentle ordering of seasonal cycles. They would come to know a communion with a larger family. They would, also, come to know, understand and observe the guiding principles of the natural order, how we depend on and sustain each other, and how we exchange and recycle each other's energy and waste. Bioregionalism pro
```

</details>

### P03 (RQ-02, P-ANON, cites [1] Cosmo-Localization `node:30`, jsonl line 2)

Sentence: Cosmo-localization is a concept that describes the dynamic potential of globally distributed knowledge commons working alongside the localized production of value.

Reading: **supported**. label artifact: v1 showed RQ-05's chunks of node 30.

Supporting text (verbatim in the excerpt):
- "describes the dynamic potentials of the globally distributed knowledge commons in conjunction with emerging capacity for localized production of value"

<details><summary>Full context the model saw for this source (1499 characters)</summary>

```text
# COSMO-LOCALIZATION [Cosmo-Localization](/node/30) -------------------------------- ![fictional_organizer](/system/file/eIZaZZQgB27NCjQ9nY4X9C7k1GrhNsOPMfWWwCOE6_o/1793941200/styles/social_medium/secret/default_images/default-profile-picture.png.webp?itok=5-ob7BLN) Submitted by fictional\_organizer on Thu, 11/05/2026 - 12:10 in [Reference](/taxonomy/term/5) **= "describes the dynamic potentials of the globally distributed knowledge commons in conjunction with emerging capacity for localized production of value".** [\[1\]](http://actionforesight.net/cosmo-localization/) See also the companion entry on [Cosmo-Localism](https://wiki.p2pfoundation.net/Cosmo-Localism) which extracts more from the work of [Jose Ramos](https://wiki.p2pfoundation.net/Jose_Ramos)
…
# COSMO-LOCALIZATION /) See also the companion entry on [Cosmo-Localism](https://wiki.p2pfoundation.net/Cosmo-Localism) which extracts more from the work of [Jose Ramos](https://wiki.p2pfoundation.net/Jose_Ramos)Description ----------- **1. Jose Ramos:** "Describes the dynamic potentials of the globally distributed knowledge commons in conjunction with emerging capacity for localized production of value. The imperative to create economically and ecologically resilient communities is driving initiatives for ‘re-localization’. Yet, such efforts for re-localization need to be put in the context of new technologies, national policy, transnational knowledge regimes and the wider global knowledge commons." () See the graphic at
```

</details>

### P04 (RQ-02, P-ANON, cites [1] Cosmo-Localization `node:30`, jsonl line 2)

Sentence: It involves the "re-localization" of initiatives to create economically and ecologically resilient communities by integrating them with global knowledge regimes and new technologies.

Reading: **supported**. label artifact: v1 showed RQ-05's chunks of node 30.

Supporting text (verbatim in the excerpt):
- "The imperative to create economically and ecologically resilient communities is driving initiatives for ‘re-localization’"
- "new technologies, national policy, transnational knowledge regimes and the wider global knowledge commons"

<details><summary>Full context the model saw for this source (1499 characters)</summary>

```text
# COSMO-LOCALIZATION [Cosmo-Localization](/node/30) -------------------------------- ![fictional_organizer](/system/file/eIZaZZQgB27NCjQ9nY4X9C7k1GrhNsOPMfWWwCOE6_o/1793941200/styles/social_medium/secret/default_images/default-profile-picture.png.webp?itok=5-ob7BLN) Submitted by fictional\_organizer on Thu, 11/05/2026 - 12:10 in [Reference](/taxonomy/term/5) **= "describes the dynamic potentials of the globally distributed knowledge commons in conjunction with emerging capacity for localized production of value".** [\[1\]](http://actionforesight.net/cosmo-localization/) See also the companion entry on [Cosmo-Localism](https://wiki.p2pfoundation.net/Cosmo-Localism) which extracts more from the work of [Jose Ramos](https://wiki.p2pfoundation.net/Jose_Ramos)
…
# COSMO-LOCALIZATION /) See also the companion entry on [Cosmo-Localism](https://wiki.p2pfoundation.net/Cosmo-Localism) which extracts more from the work of [Jose Ramos](https://wiki.p2pfoundation.net/Jose_Ramos)Description ----------- **1. Jose Ramos:** "Describes the dynamic potentials of the globally distributed knowledge commons in conjunction with emerging capacity for localized production of value. The imperative to create economically and ecologically resilient communities is driving initiatives for ‘re-localization’. Yet, such efforts for re-localization need to be put in the context of new technologies, national policy, transnational knowledge regimes and the wider global knowledge commons." () See the graphic at
```

</details>

### P05 (RQ-02, P-ANON, cites [2] Cosmo-Localism `node:31`, jsonl line 2)

Sentence: The concept emphasizes sharing digitally reproducible non-material resources globally while managing limited physical resources locally.

Reading: **supported**. label artifact: v1 showed RQ-05's chunks of node 31 (the excerpt ends mid-word at "local sup", but the sentence's claim is there).

Supporting text (verbatim in the excerpt):
- "physical resources are limited, while non-material resources are digitally reproducible and therefore can be shared at a very low cost"
- "At a local level, the challenge is to develop economic systems that can draw from local sup"

<details><summary>Full context the model saw for this source (1500 characters)</summary>

```text
# COSMO-LOCALISM [Cosmo-Localism](/node/31) ---------------------------- ![fictional_organizer](/system/file/eIZaZZQgB27NCjQ9nY4X9C7k1GrhNsOPMfWWwCOE6_o/1793941200/styles/social_medium/secret/default_images/default-profile-picture.png.webp?itok=5-ob7BLN) Submitted by fictional\_organizer on Thu, 11/05/2026 - 12:10 in [Reference](/taxonomy/term/5) - see also our companion entry on [Cosmo-Localization](https://wiki.p2pfoundation.net/Cosmo-Localization) Contextual Quotes Cosmo-localism "comes partly from discourse on cosmopolitanism which asserts that each of us has equal moral standing, even as nations treat people differently. The dominant economic system treats physical resources as if they were infinite and then locks up intellectual resources as if they were finite. But the reality is quite the contrary. We live in a
…
# COSMO-LOCALISM asserts that each of us has equal moral standing, even as nations treat people differently. The dominant economic system treats physical resources as if they were infinite and then locks up intellectual resources as if they were finite. But the reality is quite the contrary. We live in a world where physical resources are limited, while non-material resources are digitally reproducible and therefore can be shared at a very low cost. Moving electrons around the world has a smaller ecological footprint than moving coal, iron, plastic and other materials. At a local level, the challenge is to develop economic systems that can draw from local sup
```

</details>

### P06 (RQ-02, P-ANON, cites [1] Cosmo-Localization `node:30`, jsonl line 2)

Sentence: It is primarily associated with the work of Jose Ramos.

Reading: **partly**. label artifact, plus (c): Jose Ramos is named twice, as the definition's author and as the source the entry extracts from, but "primarily associated" is the model's own ranking.

Supporting text (verbatim in the excerpt):
- "which extracts more from the work of [Jose Ramos]"
- "**1. Jose Ramos:** "Describes the dynamic potentials"

<details><summary>Full context the model saw for this source (1499 characters)</summary>

```text
# COSMO-LOCALIZATION [Cosmo-Localization](/node/30) -------------------------------- ![fictional_organizer](/system/file/eIZaZZQgB27NCjQ9nY4X9C7k1GrhNsOPMfWWwCOE6_o/1793941200/styles/social_medium/secret/default_images/default-profile-picture.png.webp?itok=5-ob7BLN) Submitted by fictional\_organizer on Thu, 11/05/2026 - 12:10 in [Reference](/taxonomy/term/5) **= "describes the dynamic potentials of the globally distributed knowledge commons in conjunction with emerging capacity for localized production of value".** [\[1\]](http://actionforesight.net/cosmo-localization/) See also the companion entry on [Cosmo-Localism](https://wiki.p2pfoundation.net/Cosmo-Localism) which extracts more from the work of [Jose Ramos](https://wiki.p2pfoundation.net/Jose_Ramos)
…
# COSMO-LOCALIZATION /) See also the companion entry on [Cosmo-Localism](https://wiki.p2pfoundation.net/Cosmo-Localism) which extracts more from the work of [Jose Ramos](https://wiki.p2pfoundation.net/Jose_Ramos)Description ----------- **1. Jose Ramos:** "Describes the dynamic potentials of the globally distributed knowledge commons in conjunction with emerging capacity for localized production of value. The imperative to create economically and ecologically resilient communities is driving initiatives for ‘re-localization’. Yet, such efforts for re-localization need to be put in the context of new technologies, national policy, transnational knowledge regimes and the wider global knowledge commons." () See the graphic at
```

</details>

### P08 (RQ-03, P-MEM, cites [2] Cosmo-Localism `node:31`, jsonl line 3)

Sentence: Intellectual property is typically housed within a single corporation, and production is often centralized before products are exported.

Reading: **supported**. label artifact: v1 showed RQ-05's chunks of node 31.

Supporting text (verbatim in the excerpt):
- "intellectual property is (usually) housed in a corporation"
- "manufactured a product in a (relatively) centralized place"
- "then exported this nationally or globally"

<details><summary>Full context the model saw for this source (1189 characters)</summary>

```text
# COSMO-LOCALISM =edit&redlink=1) within (usually) a single company, manufactured a product in a (relatively) centralized place (even if the raw materials were from elsewhere), and then exported this nationally or globally. The neo-liberal turn (starting in the1970s) saw the emergence of the Global Factory; yet even with the globally distributed corporation, intellectual property is (usually) housed in a corporation (or sometimes licensed), and even while production can straddle a number of countries, assembly centers will then export their products nationally or globally. Cosmo-localism represents an inversion of this logic of production. With cosmo-localism, the intellectual property is available globally for all to use (or can be a Peer Production license). And distributed production centers utilizing new production technologies allow enterprises to manufacture and produce such items locally for local markets and specialized purposes." () See also: - Schismenos, Alexandros; Niaros, Vasilis; Lemos, Lucas (2021). "**A Genealogy of Cosmolocalism". In Ramos, José; Bauwens, Michel; Ede, Sharon; Wong, James (eds.). Cosmolocal Reader. Futures Lab. pp. 37–51** Characteristics
```

</details>

### P10 (RQ-03, P-MEM, cites [1] Commons-Based Peer Production `node:32`, jsonl line 3)

Sentence: CBPP: Consists of coordinated, internet-based efforts where volunteers contribute to a unified work based on intrinsic motivations and expertise rather than centralized commands or price signals.

Reading: **supported**. label artifact: v1 showed RQ-04's chunks of node 32; the sentence combines four parts of the same excerpt.

Supporting text (verbatim in the excerpt):
- "refers to any coordinated, (chiefly) internet-based effort whereby volunteers contribute project components"
- "intrinsic and self-interested reasons"
- "passionate about their particular area of expertise"
- "firm production (where a centralized decision process decides what has to be done and by whom)"

<details><summary>Full context the model saw for this source (1500 characters)</summary>

```text
# COMMONS-BASED PEER PRODUCTION firm production (where a centralized decision process decides what has to be done and by whom) and market-based production (when tagging different prices to different jobs serves as an attractor to anyone interested in doing the job). The term was first introduced in Benkler's seminal paper [Coase's Penguin](https://wiki.p2pfoundation.net/Coase%27s_Penguin). His 2006 book, The [Wealth of Networks](https://wiki.p2pfoundation.net/Wealth_of_Networks) expands significantly on these ideas. "*People participate in peer production communitites for a wide range of intrinsic and self-interested reasons....basically, people who participate in peer production communities love it. They feel passionate about their particular area of expertise and revel in creating something new or better*." Another definition, by Aaron Krowne (Free Software Magazine): commons-based peer production \- "*refers to any coordinated, (chiefly) internet-based effort whereby volunteers contribute project components, and there exists some process to combine them to produce a unified intellectual work. CBPP covers many different types of intellectual output, from software to libraries of quantitative data to human-readable documents (manuals, books, encyclopedias, reviews, blogs, periodicals, and more)*"." ([Wikipedia: Commons-based peer
…
# COMMONS-BASED PEER PRODUCTION This cycle of open input, participatory process and commons-oriented output is a cycle of accumulation of the com
```

</details>

### P11 (RQ-03, P-MEM, cites [2] Cosmo-Localism `node:31`, jsonl line 3)

Sentence: Intellectual property is often available globally for use, while production can be distributed and local.

Reading: **supported**. label artifact: v1 showed RQ-05's chunks of node 31.

Supporting text (verbatim in the excerpt):
- "the intellectual property is available globally for all to use"
- "distributed production centers utilizing new production technologies allow enterprises to manufacture and produce such items locally"

<details><summary>Full context the model saw for this source (1189 characters)</summary>

```text
# COSMO-LOCALISM =edit&redlink=1) within (usually) a single company, manufactured a product in a (relatively) centralized place (even if the raw materials were from elsewhere), and then exported this nationally or globally. The neo-liberal turn (starting in the1970s) saw the emergence of the Global Factory; yet even with the globally distributed corporation, intellectual property is (usually) housed in a corporation (or sometimes licensed), and even while production can straddle a number of countries, assembly centers will then export their products nationally or globally. Cosmo-localism represents an inversion of this logic of production. With cosmo-localism, the intellectual property is available globally for all to use (or can be a Peer Production license). And distributed production centers utilizing new production technologies allow enterprises to manufacture and produce such items locally for local markets and specialized purposes." () See also: - Schismenos, Alexandros; Niaros, Vasilis; Lemos, Lucas (2021). "**A Genealogy of Cosmolocalism". In Ramos, José; Bauwens, Michel; Ede, Sharon; Wong, James (eds.). Cosmolocal Reader. Futures Lab. pp. 37–51** Characteristics
```

</details>

### P12 (RQ-04, P-ANON, cites [1] Commons Transition `node:33`, jsonl line 4)

Sentence: The Commons Transition Plan aims to transform the economy and society into a commons-oriented model, leveraging the "age of peer production".

Reading: **partly**. (b): the retrieved chunk of node 33 is mostly a list of links (link targets are about 37% of the excerpt); the model inferred the plan's aim from two link titles.

Supporting text (verbatim in the excerpt):
- "[Transition Proposals Towards a Commons-Oriented Economy and Society]"
- "[Three Competing Societal and Economic Models in the Age of Peer Production]"

<details><summary>Full context the model saw for this source (1500 characters)</summary>

```text
# COMMONS TRANSITION .net/Partner_State) and [Public-Commons Partnerships](https://wiki.p2pfoundation.net/Public-Commons_Partnerships) - local and large-scale political strategies: 1. local change through civic Alliances of the Commons and Chamber of the Commons producing social charters to recreate local political majorities: ; 2. the global alliance of the commons at nation-state level and beyond - [Transition Proposals Towards a Commons-Oriented Economy and Society](https://wiki.p2pfoundation.net/Transition_Proposals_Towards_a_Commons-Oriented_Economy_and_Society) - [Three Competing Societal and Economic Models in the Age of Peer Production](https://wiki.p2pfoundation.net/Three_Competing_Societal_and_Economic_Models_in_the_Age_of_Peer_Production) ### Specialized Domain-Specific Transition Proposals See also the [Category: Policy](https://wiki.p2pfoundation.net/Category:Policy) - [
…
# COMMONS TRANSITION ) - [Transforming the Productive Base of the Economy Through the Open Design Commons and Distributed Manufacturing](https://wiki.p2pfoundation.net/Transforming_the_Productive_Base_of_the_Economy_Through_the_Open_Design_Commons_and_Distributed_Manufacturing) More Information ---------------- See the [Category: Commons Transition](https://wiki.p2pfoundation.net/Category:Commons_Transition) Commons Transition
…
# COMMONS TRANSITION Commons Transition Home Page](http://commonstransition.org/)** Contains a general overview on Commons Transition Strategies, articles, videos and a
```

</details>

### P13 (RQ-04, P-ANON, cites [1] Commons Transition `node:33`, jsonl line 4)

Sentence: Transforming Production: A key goal is transforming the economy's productive base through open design commons and distributed manufacturing.

Reading: **partly**. (b): the same link-list chunk; the claim is one link title, and "a key goal" is the model's framing.

Supporting text (verbatim in the excerpt):
- "[Transforming the Productive Base of the Economy Through the Open Design Commons and Distributed Manufacturing]"

<details><summary>Full context the model saw for this source (1500 characters)</summary>

```text
# COMMONS TRANSITION .net/Partner_State) and [Public-Commons Partnerships](https://wiki.p2pfoundation.net/Public-Commons_Partnerships) - local and large-scale political strategies: 1. local change through civic Alliances of the Commons and Chamber of the Commons producing social charters to recreate local political majorities: ; 2. the global alliance of the commons at nation-state level and beyond - [Transition Proposals Towards a Commons-Oriented Economy and Society](https://wiki.p2pfoundation.net/Transition_Proposals_Towards_a_Commons-Oriented_Economy_and_Society) - [Three Competing Societal and Economic Models in the Age of Peer Production](https://wiki.p2pfoundation.net/Three_Competing_Societal_and_Economic_Models_in_the_Age_of_Peer_Production) ### Specialized Domain-Specific Transition Proposals See also the [Category: Policy](https://wiki.p2pfoundation.net/Category:Policy) - [
…
# COMMONS TRANSITION ) - [Transforming the Productive Base of the Economy Through the Open Design Commons and Distributed Manufacturing](https://wiki.p2pfoundation.net/Transforming_the_Productive_Base_of_the_Economy_Through_the_Open_Design_Commons_and_Distributed_Manufacturing) More Information ---------------- See the [Category: Commons Transition](https://wiki.p2pfoundation.net/Category:Commons_Transition) Commons Transition
…
# COMMONS TRANSITION Commons Transition Home Page](http://commonstransition.org/)** Contains a general overview on Commons Transition Strategies, articles, videos and a
```

</details>

### P14 (RQ-04, P-ANON, cites [1] Commons Transition `node:33`, jsonl line 4)

Sentence: Political and Social Strategies: It includes creating "Alliances of the Commons" and "Chambers of the Commons" to develop social charters and establish a "Partner State" that supports commons-based initiatives.

Reading: **partly**. (b) and (c): Alliances, Chambers and social charters are stated; "Partner State" appears only as the tail of a cut link, so "that supports commons-based initiatives" is beyond the text.

Supporting text (verbatim in the excerpt):
- "local change through civic Alliances of the Commons and Chamber of the Commons producing social charters"
- ".net/Partner_State)"

<details><summary>Full context the model saw for this source (1500 characters)</summary>

```text
# COMMONS TRANSITION .net/Partner_State) and [Public-Commons Partnerships](https://wiki.p2pfoundation.net/Public-Commons_Partnerships) - local and large-scale political strategies: 1. local change through civic Alliances of the Commons and Chamber of the Commons producing social charters to recreate local political majorities: ; 2. the global alliance of the commons at nation-state level and beyond - [Transition Proposals Towards a Commons-Oriented Economy and Society](https://wiki.p2pfoundation.net/Transition_Proposals_Towards_a_Commons-Oriented_Economy_and_Society) - [Three Competing Societal and Economic Models in the Age of Peer Production](https://wiki.p2pfoundation.net/Three_Competing_Societal_and_Economic_Models_in_the_Age_of_Peer_Production) ### Specialized Domain-Specific Transition Proposals See also the [Category: Policy](https://wiki.p2pfoundation.net/Category:Policy) - [
…
# COMMONS TRANSITION ) - [Transforming the Productive Base of the Economy Through the Open Design Commons and Distributed Manufacturing](https://wiki.p2pfoundation.net/Transforming_the_Productive_Base_of_the_Economy_Through_the_Open_Design_Commons_and_Distributed_Manufacturing) More Information ---------------- See the [Category: Commons Transition](https://wiki.p2pfoundation.net/Category:Commons_Transition) Commons Transition
…
# COMMONS TRANSITION Commons Transition Home Page](http://commonstransition.org/)** Contains a general overview on Commons Transition Strategies, articles, videos and a
```

</details>

### P15 (RQ-04, P-ANON, cites [2] Commons-Based Peer Production `node:32`, jsonl line 4)

Sentence: It is defined as a non-hierarchical, participatory process where contributors create, maintain, or foster commons, leading to an "accumulation of the commons" rather than capital.

Reading: **supported**. v1 window was from the right record but shorter; the full excerpt also states the non-hierarchical part.

Supporting text (verbatim in the excerpt):
- "mostly without traditional hierarchical organization"
- "Peer production which is based upon commons and which creates new commons or maintains and fosters the existing ones"
- "cycle of accumulation of the commons, in contrast to a capital accumulation"

<details><summary>Full context the model saw for this source (1500 characters)</summary>

```text
# COMMONS-BASED PEER PRODUCTION This cycle of open input, participatory process and commons-oriented output is a cycle of accumulation of the commons, in contrast to a capital accumulation." [\[1\]](#cite_note-1)** **= Peer production which is based upon commons and which creates new commons or maintains and fosters the existing ones.** [\[2\]](#cite_note-2) For extensive treatment, see our entry on [Peer Production](https://wiki.p2pfoundation.net/Peer_Production) Description ----------- **1. From [Wikipedia: Commons-based peer production](http://en.wikipedia.org/wiki/Commons-based_peer_production):** "Commons-based peer production is a term coined by Harvard Law School professor [Yochai Benkler](https://wiki.p2pfoundation.net/Yochai_Benkler) to describe a new model of economic production in which the creative energy of large numbers of people is coordinated (usually with the aid of the internet) into large, meaningful projects, mostly without traditional hierarchical organization or financial compensation. He compares commons-based peer production to firm production (where a centralized decision process decides what has to be done and by whom) and market-based production (when tagging different prices to different jobs serves as an attractor to anyone interested in doing the job). The term was first introduced in Benkler's
…
# COMMONS-BASED PEER PRODUCTION CBPP covers many different types of intellectual output, from software to libraries of quantitative data to human-readab
```

</details>
## Fix options (for the orchestrator; nothing is built yet)

What the evidence points at: the answers are faithful to the excerpts the model saw. The real weakness is **what goes into the excerpt**. In the P2P pages, 34-46% of each 1,500-character excerpt is page furniture: the avatar image link, "Submitted by … in Reference", and link targets. In RQ-04, the chunk of node 33 is mostly a list of links. When the model gets a list of titles, it fills in framing ("a key goal", "aims to"). That is the RQ-04 excerpt finding from day 1, now seen in the citations too.

| Option | What it does | Cost per answer | Expected effect |
|---|---|---|---|
| A. Clean excerpts (recommended) | When an excerpt is built, strip image markdown, "Submitted by" lines, link targets (keep the link text) and link-only list lines. Drop reference, bibliography and "See also" sections from the indexed text. Fill the freed space with more of the page's prose. | none (deterministic code); a reindex of the P2P slice (36 items, embeddings only) | More real text per citation, so fewer partly sentences; the existing RQ-04 follow-up (Bauwens, FLOK) is fixed by the same change |
| B. Prompt rule (recommended, with A) | Add to the group_assistant prompt: "State only what the cited passage says. Don't rank or frame it (no 'primarily', 'a key goal') unless the passage does." | none | Targets the (c) framing in P06, P13, P14 |
| C. Chunking that keeps sections whole | Change the chunker so a chunk doesn't cross section headings, and skip reference sections | a full reindex; chunk-size retuning | Similar to A at the index side; a larger change, with more risk to the embeddings already tuned |
| D. Runtime support check | After the answer, one judge call per answer checks each cited sentence; unsupported ones are dropped or the citation is removed | one extra flash call per answer: about 2k input + 300 output tokens, roughly $0.002, and 2-4 s more latency on top of a p95 already over 15 s | Strongest guarantee, but it costs latency we don't have, and the judge isn't calibrated yet |
| E. Cite only the chunks used | Give each chunk its own label instead of each page | prompt and registry changes | Finer citations; doesn't fix thin chunks |

**Recommendation: A + B now, then measure.** If the rerun still shows any not-supported sentence, add D for the assistant only, behind a setting.

## Proposed sign-off criterion for 22-27

On the reference cases' cited answers, judged by the calibrated judge (after the two-model relabel of v2 calibrates it):
- **zero** not-supported cited sentences;
- **partly supported at or below 10%** of cited sentences (today's reading: 4 of 23, 17%);
- no partly-supported sentence in a members-only answer (RQ-07, RQ-11, RQ-14, RQ-15).

The rerun needs the paid key working (prepay credits are depleted as of 01:19Z).
