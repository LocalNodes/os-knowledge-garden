# After launch, a redeploy that turns on a module rewrites a live site's administrator role (LAUNCH GATE)

Rating: launch gate (the laptop lead's order of 2026-11-26; from reading by the cut worker, the walk of the allow-list cut shows it by a run).
What happens: the administrator role's list of what it may do is written when the site is installed and again whenever a module is next turned on (`localnodes_platform_modules_installed()`). A site moved to a new image keeps its old administrator role until a module is turned on there; a redeploy that turns on a newly required module then settles the role to the fixed list.
Before launch this is accepted as built: no real site exists and no update function is wanted.
To decide before the first real site: whether a redeploy may change a running site's administrator role this way, or whether the list is written only at install and a deliberate step moves an existing site.

Added 2026-11-26, shown by the walk of the allow-list cut on a site moved from the cut before it (cut-walks/1126e/moved-admin-roles/ and moved-admin-roles-form/): until the role's list is written again, the moved site's administrator
- is still offered the people list's "Add a role" and "Remove a role" (Administrator is not among the roles offered; Site manager, Content manager and Verified user are, and are given: the rule allows a role that holds nothing withheld);
- still sees the Administrator box on another person's account form; ticking it and saving does not give the role, and the page shows no message (the save looks normal).
A fresh install offers neither. Accepted for moved sites before launch (laptop lead, 2026-11-26). To decide with the question above: whether a moved site should hide those controls at once, or say why the tick did not hold.

Added 2026-11-28, from the same walk's moved-site legs (cut-walks/1126e/existing-site-2/steps.txt and existing-site-3/steps.txt): also until then the moved site's administrator still opens the roles page, the permissions page and the modules page (each answered 200; a fresh install, and a moved site after a module is next turned on, answer 403). Not tried: saving anything on those three pages.
