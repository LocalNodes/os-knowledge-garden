# Small clean-up (low priority, behind the fund cards)

From the code health note (2026-11-20):
- delete the three unused sign-up helpers and the two obsolete demo update hooks;
- move the fixed sign-in fields and the inbox title to config or stock Views.

Leave the medium-confidence cache helper (`clearAllCache`) alone. Tests must be green before and after.
