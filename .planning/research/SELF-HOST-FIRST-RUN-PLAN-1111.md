# Run LocalNodes on your own server: first-run audit and plan

Recommend a four-question setup script, after proving the present guide on a clean server.
The guide makes random secrets correctly, but skipped settings leave unsafe defaults; HTTPS and the first group still need help.
Aim for under 15 minutes of volunteer attention to sign in, add a document and get a cited answer; this is an untested target, not a promise.

**Job 12 · 2026-11-11 · Audit and proposal only.** No script, product change, server run or provider call was made. The volunteer can rent a server and paste commands, but does not know Drupal or Docker internals. Managed hosting, sign-up, backups, export, Kubernetes and a web installer are outside this job.

## Source and reading method

Read **hub main `d500bdb36a86e4a514565a0078cf21899bb4671e`**, fetched 2026-11-11 into a detached `.hubmain` side worktree. The new documentation branch starts at this lane's Job 11 head `f982cd85`; main is unchanged. All source findings below were checked **2026-11-11**, by reading files, not by executing them. No real `.env` was opened or created; `.env.example` is the tracked blank template.

CodeGraph was tried first. It warned that its index belonged to the parent worktree, so its returned source was not used as hub evidence. The numbered files in `.hubmain` are authoritative here. Public availability of this hub revision and the image that a public clone would pull is **UNVERIFIED**, not inferred from the local checkout or CI definition.

Source key: `G` = `docs/SELF-HOST.md`; `C` = `docker-compose.yaml`; `E` = `docker/entrypoint.sh`; `W` = `docker/worker-loop.sh`; `D` = `docker/Dockerfile`; `S` = `html/sites/default/settings.php`; `P` = `html/modules/custom/localnodes_platform/`. Line references use these exact files at the audited commit.

| Source | Primary source URL / location | Checked |
|---|---|---|
| G, 155 lines | [SELF-HOST.md](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/docs/SELF-HOST.md) | 2026-11-11, locally |
| C, 218 lines | [docker-compose.yaml](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/docker-compose.yaml) | 2026-11-11, locally |
| E, 591 lines | [entrypoint.sh](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/docker/entrypoint.sh) | 2026-11-11, locally |
| W, 75 lines | [worker-loop.sh](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/docker/worker-loop.sh) | 2026-11-11, locally |
| D; Solr build | [Dockerfile](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/docker/Dockerfile), [Dockerfile.solr](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/docker/Dockerfile.solr) | 2026-11-11, locally |
| Example, 56 lines | [.env.example](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/.env.example) | 2026-11-11, locally |
| Development example, 19 lines | [.ddev/.env.example](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/.ddev/.env.example) | 2026-11-11, locally; distinct from the self-host template |
| README | [README.md](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/README.md) | 2026-11-11, locally |
| S; proxy trust | [settings.php](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/html/sites/default/settings.php), [trusted-proxies.php](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/html/sites/default/trusted-proxies.php) | 2026-11-11, locally |
| Module defaults / warnings | [P/localnodes_platform.install](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/html/modules/custom/localnodes_platform/localnodes_platform.install) | 2026-11-11, locally |
| First-use guide | [P/templates/localnodes-guide.html.twig](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/html/modules/custom/localnodes_platform/templates/localnodes-guide.html.twig), [P/src/Controller/GuideController.php](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/html/modules/custom/localnodes_platform/src/Controller/GuideController.php) | 2026-11-11, locally |
| Import route | [localnodes_import.routing.yml](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/html/modules/custom/localnodes_import/localnodes_import.routing.yml), lines 1–38 | 2026-11-11, locally |
| Publication definition | [build-image.yml](https://github.com/LocalNodes/os-knowledge-garden/blob/d500bdb36a86e4a514565a0078cf21899bb4671e/.github/workflows/build-image.yml), lines 73–115 | 2026-11-11, locally; not a publication/pull record |

External documentation checked on its own pages **2026-11-11**: Docker's [default substitution](https://docs.docker.com/reference/compose-file/interpolation/) applies `:-` defaults to unset **or empty** values. Its [environment-file rules](https://docs.docker.com/compose/how-tos/environment-variables/variable-interpolation/) cover literal quoting and shell-variable precedence. [Container exec](https://docs.docker.com/reference/cli/docker/container/exec/) inherits the environment from container creation. [Startup order](https://docs.docker.com/compose/how-tos/startup-order/) distinguishes a running service from a healthy one. [Caddy HTTPS](https://caddyserver.com/docs/automatic-https) requires working DNS, reachable ports and persistent certificate storage. These explain proposed behavior; no Docker or Caddy behavior was tested here.

## Cold read: where the volunteer stops

“Agrees” below means source agrees with the written instruction. It does not mean the step ran successfully. Every runtime check is **UNVERIFIED** and has an exact operator command or procedure in the run sheet below.

| Guide step | What it says | What the code does / agreement | Volunteer stall and smallest repair |
|---|---|---|---|
| Before step 1 | Linux, Docker Compose v2, 4 GB RAM, 10 GB free disk, git, openssl; mail/AI can come later (`G:7–16`). | Compose pulls the app, MariaDB and Qdrant and builds Solr (`C:3–4,124,142–175`); the app image already contains dependencies (`D:28–42,110–115`). **Partly sufficient:** no need for host PHP/Composer/Drush, but the RAM/disk figures, CPU compatibility, public image pull and download time need R01/R02. | “Docker Compose v2” has a version check but no installation link or daemon-permission check. A new server may have none of the tools. List the prerequisite commands, link official installation instructions, and separate preparation from timed setup. Do not quietly install packages from the proposed script. |
| 1. Get the software | Clone the public repository, enter `localnodes`, stay in that folder (`G:18–25`). | `C:143–145` needs the checkout's `docker/` build context; the app uses a registry image rather than a build of the cloned PHP. CI intends `latest`/commit tags (`.github/workflows/build-image.yml:95–113`), but that is not proof they are public or match this checkout. **Agrees structurally; release match UNVERIFIED (R01).** | Private-image login prompts or “manifest unknown” strand a volunteer. Stop with a public-release error; do not substitute a private login or local app build and call the guide proved. README correctly leads with the server guide (`README.md:5–7`) but still opens with “OS Knowledge Garden” and technical terms (`:1–3`). |
| 2. Write settings | Copy the example, restrict file permissions and generate three secrets with `sed`/`openssl`; edit domain, full URL, site name, admin email; leave demo as `none` (`G:27–53`). | **The secret-changing instruction is present and correct for the exact template.** Its blank lines match the substitutions (`.env.example:10–12`). The example sets `DEMO_MODULE=none` (`:29–31`); Compose's missing/empty-file defaults differ (`C:10–12,28–34`). Domain affects both links (`E:9–29`) and host access (`S:293–298`). **Agrees when followed exactly; skips are not refused.** | Five manual edits after the generated secrets; two similar addresses; “hash salt” and “FQDN” unexplained. `cp` replaces an existing settings file, and a failed/changed `sed` match can silently leave blanks. Plain questions and preflight validation replace editing. Explain the salt as “a permanent random value used to protect sign-in”; do not make the volunteer invent it. |
| 3. Make reachable | Write an override publishing `8080:80`; later bind it to `127.0.0.1` behind HTTPS (`G:55–68`). | Base Compose publishes no service port (`C:1–218`); Apache listens on 80 (`D:96–108,154`). **Agrees.** Reachability, firewall and conflicting port remain UNVERIFIED (R03). | A quoted heredoc is pasteable; understanding “publish a port” and changing firewall rules is not supplied. This command overwrites an existing override, too. The first mapping exposes plain HTTP on the server; never treat that as a safe final place to enter a real password or keep house records. |
| 4. Start | Start four named services, follow logs, wait for `Starting Apache...`, allow “about ten minutes”; relayer left out (`G:70–81`). | `C:109–118` waits for dependency health; `E:37–48` also waits for ports. Fresh install checks for an empty DB, installs, enables the platform, indexes, then starts worker/Apache (`E:401–453,252–323,570–591`). **Agrees about sequence and service selection. Timing UNVERIFIED (R02).** | Pull/build work can happen before app logs exist; waits have no deadline/heartbeat (`E:39,43,47`). SQL/Drush errors require interpretation. Health has a five-minute start period (`C:113–118`), so “unhealthy” can appear before a slow install is done. `Starting Apache...` is printed before the HTTP process starts; verify the real address, not that line alone. |
| 5. First sign-in | Random admin password, define a Drush shortcut, print a one-time link, set a password, check name/sender (`G:83–99`). | Blank or literal `admin` admin-password input is randomized (`E:434–451`); default account name is `admin`. The exec path exists in the image (`D:110–112`). **Agrees in source.** Actual link, password-setting route and menu wording need R04. | The volunteer must paste a function and replace an address inside a second command. The guide hardcodes HTTP here even for an HTTPS address configured earlier. Generate the link against the validated secure origin, print it only to this terminal, then give the exact account-password URL confirmed in the drill. |
| 6. Mail / assistant | Add keys and sender; paid Gemini declaration or OpenRouter; run `up -d opensocial`; worker fills search every minute (`G:101–122`). | Env values are forwarded (`C:24–27,46–47,69–75`) and read in settings (`S:84–120`); OpenRouter is enabled on install/redeploy (`E:264–267,507–540`). Existing install does DB updates/cache rebuild (`E:464–475`). Worker runs indexing then cron and **sleeps** 60 seconds (`W:64–74`), so this is not a guaranteed once-a-minute completion. **Mostly agrees; service/account/delivery/answer success UNVERIFIED (R05).** | “API key”, “Cloud project billing”, sender verification and “index” need links/plain explanations. Without mail there is no password-reset delivery. Without AI there is no cited-answer finish. Adding `MAIL_FROM` late also needs a manual site setting, as the guide correctly says (`G:120`, `P/localnodes_platform.install:410–417`). |
| 7. Domain / HTTPS | Point DNS, change two settings, use a proxy “you already use”; show a Caddyfile; make backend loopback-only (`G:124–136`). | Compose supplies neither a TLS listener nor Caddy (`C:1–218`); `D:154` exposes HTTP only. App host and background links read the two settings. **Correct as a proxy recipe; incomplete as a cold-server setup.** | No instructions to install/start Caddy, place its file, open 80/443 or check a certificate. A volunteer with only Docker cannot complete this step from the page alone. R06 must prove a secure public address. Add a narrowly scoped self-host proxy overlay to the proposed script, or explicitly require a helper; do not claim automatic HTTPS already exists. |

Two follow-on stalls belong to “first run”, even though they are beyond the seven numbered steps:

- **No first group is made by this manual route in the entrypoint.** `ORGANIZER_EMAIL` gates organizer/group setup (`E:327–386`); the guide explicitly leaves it unset (`G:51`). Yet the in-site guide says the community already has a group and assumes welcome email (`P/templates/localnodes-guide.html.twig:28–47`). Its controller returns no Import link when there is no group (`P/src/Controller/GuideController.php:107–131`). Whether the distribution independently creates any suitable empty group is **UNVERIFIED**: inspect it with R07. The short guide must explain creating the first group; the setup script must not turn on sign-up provisioning to make one.
- **The entrypoint's “container retries” wording is not a Compose restart policy.** Failure exits (`E:82–89,421–429`); `C:1–218` has no `restart:` rule. Do not tell the volunteer an exited container will recover by itself. Preserve settings, explain the failed stage, and offer a non-destructive retry after correction (R08).

The “Running it” section also places `docker compose down -v` next to ordinary operations (`G:138–155`). Its data-loss warning is correct. Keep that destructive reset out of the proposed normal setup/retry path. Backups/export themselves remain outside this audit's plan.

README's DDEV commands and “free tier works” are explicitly under **development** (`README.md:9–18`); they must not be read as instructions for real house records. Its `.ddev/.env.example:4–14` has a dummy Gemini key and commented development search credentials, not the production settings block. Keep the server link ahead of those sections and label the two example files clearly; do not copy development defaults into the proposed setup.

## Defaults when a first-run setting is skipped

These are source-confirmed fallbacks, not newly discovered live credentials. Empty example values also trigger Compose's `:-` defaults. A person following step 2 exactly avoids the first three rows; the audit must not claim otherwise.

| Setting / fallback | What happens if skipped | Already refused or randomized? | First-build treatment |
|---|---|---|---|
| `DB_PASSWORD=changeme` | App and MariaDB use the same known password (`C:10,130`; `E:421,449`; `S:23`). Database port is not published by this Compose file, which limits exposure but does not make a known credential acceptable. | **No refusal/randomization.** | Generate a 32-byte random hex secret before any container starts; refuse blank, template/default values or an effective Compose value different from the generated setting. Never change it after DB creation. |
| `DB_ROOT_PASSWORD=rootpassword` | MariaDB's root password is known (`C:11,131`); it is also passed to the app container. | **No refusal/randomization.** | Generate independently; same refusal and persistence rules. Do not print it or the resolved environment. |
| Salt: Compose `generate-random`; PHP fallback `change-me-in-production` | Entrypoint generates a random process value on each start (`E:31–35`) but does not write it back to settings. PHP's own fallback is `S:33`. An explicit other weak nonempty salt is accepted. | **Randomizes sentinel/empty inside the entrypoint only; no durable repair.** | Save a 32-byte random hex salt once. Inference: because exec gets the container-creation environment, a skipped salt can make the web process and `docker compose exec ... user:login` use different salts. Actual link failure/session invalidation is **UNVERIFIED**, R09. Persisted settings avoid both the mismatch and a different salt after restart. |
| Admin name/password: `admin`, blank | Username is predictable, but an unset password or literal `admin` becomes random and is never shown (`C:30–34`; `E:434–448`). A different weak supplied password is accepted. | **Blank/`admin` randomized; no general password-strength check.** | Leave the password unset for the installer; print a one-time link on success and direct the person to set a password. This script must reject a caller-supplied weak/default override, not accidentally override the random-password path. |
| Admin email: `admin@example.com`; name: `LocalNodes` | A blank address is replaced by the installer default (`E:445–448`); wrong recovery/contact identity and generic branding. | **Neither validated nor refused by this shell.** | Ask for site name and admin email, validate nonempty/format, explain that email does not work until mail is configured. Do not claim the address is verified. |
| No host: trusted `localhost` only | `S:293–298` always allows localhost and adds the literal configured host. An external request with no allowed host is expected to be refused, while the localhost healthcheck can pass (`C:114`). Background URLs fall back to `http://localhost` with a warning (`E:9–29`). | **Host access is constrained, not silently open. Startup does not require the correct public host.** | Ask for one bare domain, derive one HTTPS origin, validate using that actual host. Do not “fix” access with a wildcard. `DRUPAL_TRUSTED_HOST_PATTERNS` is forwarded (`C:13`) but not read by the trusted-host block; it is not an escape hatch. R03 verifies host behavior. |
| Reverse proxy always enabled | Compose sets `DRUPAL_REVERSE_PROXY=true` (`C:14`); settings trust configured/derived proxy addresses plus shipped Cloudflare ranges (`S:279–287`; `html/sites/default/trusted-proxies.php:90–116`). | **No blanket all-address trust.** Exact new-proxy behavior is UNVERIFIED. | Preserve scoped trust; prove scheme/client-address handling for the proposed Caddy overlay. Do not add `0.0.0.0/0`. |
| Demo: `localnodes_demo` if absent/empty | Omitting the example can load made-up people/pages (`C:28`; `E:292–319`). Changing it later does not remove them (`G:153–155`). | **No refusal.** Example explicitly supplies `none`. | Always write and validate `DEMO_MODULE=none`; confirm zero demo nodes/users/groups before the volunteer uploads anything. Do not clear an existing site to achieve this. |
| Mail: blank key; sender `noreply@localnodes.xyz` | Default SMTP transport uses `placeholder`, not a working key (`P/localnodes_platform.install:389–417`); only a supplied key overrides it (`S:118–120`). This is failed/unconfigured mail, not an explicit “mail disabled” switch. | **No startup refusal; no mail setup by the volunteer's admin email.** | Print “Email is not set up; password resets and invitations will not be delivered.” Mail can wait for the administrator's trial; it cannot be treated as tested or ready for inviting members. No fifth mail prompt. |
| AI: Gemini, missing key; missing paid-tier declaration | Default assistant/key refer to Gemini (`P/config/install/ai_assistant_api.ai_assistant.group_assistant.yml:32–33`; `P/config/install/key.key.gemini_api_key.yml:6–11`). Blank-key calls/indexing cannot be assumed to work; failures do not stop the worker (`W:22–27,43–74`). Non-demo paid-tier absence raises a **status error, not a runtime block** (`P/localnodes_platform.install:583–625`; `S:99–110`). | **No startup refusal or automatic credential/billing verification.** | Fourth question offers a key from a Gemini project with billing on, or `later`. State the billing condition before asking. Entering a key at that qualified prompt is the operator's declaration, not verification by the script. Never label `later` as a working assistant or send real records to a provider by surprise. |
| Web3: `false`; worker: `true`, 60 seconds | Fund features are opt-in (`C:79`, `E:285–290`); the worker is needed for ongoing indexing (`C:94–95`, `E:578–586`). | **Web3 kept off by default.** | Set off explicitly; retain worker. A deliberately disabled worker is not a valid successful library/assistant setup. |

Other fixed names (`DB_NAME`/`DB_USER=opensocial`, service hostnames and search ports) are internal connection defaults, not passwords to invent (`C:6–9,19–23,128–129`). Keep them in the normal path. `.env.example` intentionally omits organizer/provision/billing values; do not copy those from a hosted deployment (`G:51`, `E:167–180`).

## What a library-only house needs

- **Before first start:** the three durable random values, one domain/origin, community name, admin email, `DEMO_MODULE=none`, the four core services and a reachable web route. The existing guide can use an IP temporarily; the recommended command below uses a domain with HTTPS. These are two explicitly different entry paths, not a promise that IP-only HTTPS is solved.
- **To try the library:** admin sign-in, a first group, correct audience, one supported document and ordinary search. The actual Import files route is `/group/{group}/import/files` (`html/modules/custom/localnodes_import/localnodes_import.routing.yml:14–25`). Solr is still required; Qdrant is also a startup dependency even when the AI key is deferred (`C:109–112`). Do not remove either to make a “later” run look faster.
- **For a cited answer:** a usable supported provider key, approved processing choice and search/indexing complete for that document. Choose Gemini or OpenRouter as the guide permits; do not supply both blindly (`G:109–112`). Source does not prove current account/model access. For the first four-question script use the existing default Gemini path; OpenRouter remains a documented manual option, not another interactive branch to build now.
- **Before real invitations:** set up mail, the sender domain and HTTPS; pass actual delivery and access checks. These are not prerequisites for an administrator-only fictional-content trial, but do not call that trial a complete community launch.
- **Skip:** every optional fund/network setting, relayer credentials, organizer/provision callbacks and billing integration. Do not skip the worker or the first group's permissions. No network fee or crypto setup belongs in this volunteer's path.

**The relayer distinction:** the present guide's exact four-service command already leaves it out (`G:73,79`); it will not start merely because its service appears in the file. An unqualified `docker compose up -d` selects all services, including the relayer (`C:177–210`), regardless of `WEB3_ENABLED=false`. The comments describe keyless/disabled behavior; that image's actual response was **not** tested here. Its name in `docker ps` would reasonably confuse this volunteer.

Suggested single sentence: **“For a library-only site, use the four-service start command shown here; starting every service also starts an unused payments helper, even though fund features stay off.”** Keep the script's service list explicit, so this sentence describes a detour rather than the default path.

## Smallest proposed command

After the public checkout and named prerequisites are available:

```sh
bash scripts/self-host/setup.sh
```

**That script does not exist yet.** This is a proposed contract, not a command to try in this lane. Do not add a web installer, remote `curl | sh`, package installation, cloud provisioning or sign-up integration.

### Four questions, no more

| Question | Meaning and handling |
|---|---|
| “Community name?” | Human name; allow spaces, apostrophes and non-ASCII text. Reject control characters/newlines. No shell interpolation. |
| “Domain for this site?” | One public DNS name, already pointing to this server; no scheme, port, path or wildcard. Explain DNS before this prompt. Derive the secure origin, rather than asking for the same address twice. Refuse an IP-only attempt with a link to the manual trial route. |
| “Administrator email?” | Address for this person's account; syntax validation only, not ownership proof. Explain that sending mail is a separate later step. |
| “Gemini API key from a project with billing on, or ‘later’?” | Read without echo. Explain document text goes to the chosen AI service. Save a supplied key privately and the operator's paid-tier declaration; do not claim to inspect their billing. `later` saves no key and prints that assistant setup is unfinished. |

No password, database, group, mail, provider-picker, proxy or image-version questions. Set `DEMO_MODULE=none`, Web3 off and worker on. Let the entrypoint make the administrator's random initial password. The first group is a short browser step, not a reason to enable `ORGANIZER_EMAIL` or rewrite module configuration in the entrypoint.

### What that one script owns

1. **Preflight before asking for a key.** Check Bash, Docker daemon access, Compose v2, git/openssl, the release's supported CPU image, available disk/RAM against the guide's stated minimum, and free ports 80/443. Check public image access. Refuse an existing `.env`, override/config output, an existing project/volumes under the chosen name, or a symlink destination. Explain where the existing setup is; never offer automatic deletion. Check bounds, not a new host-wide scheduling system.
2. **Save once.** Generate two independent 32-byte hex database secrets and one 32-byte hex salt. Use private temporary files with umask 077 and atomic/no-overwrite placement of settings; keep `.env` mode 0600. Serialize Compose literal values correctly, including `$`, `#`, quotes and backslashes. Never `source`/`eval` the settings or user input. Prevent inherited Compose-setting variables from replacing generated values, and validate the effective configuration privately. Refuse default/sentinel credentials before creating resources. Never rotate secrets on retry or print keys, resolved config or one-time links into shared logs.
3. **Make the domain usable.** Generate a **self-host-only Caddy overlay and Caddyfile** alongside the settings; one script can write these files without adding a second installer. Proposed output names are root `.env`, root `docker-compose.override.yml` and `.self-host/Caddyfile`; refuse existing output paths. The ordinary Compose commands below therefore select the generated override as well as the base file. Use an official release image pinned at implementation time, persistent certificate storage and internal `opensocial:80` upstream. Publish only proxy 80/443, not an open backend port. This fills the current guide's external-proxy gap without installing Caddy on the host. Require real DNS/certificate success; do not bypass certificate errors or fall back to public HTTP. Existing proxy/occupied ports use the manual guide, not a fifth configuration interview. Image pin and this integration remain **UNVERIFIED** until built/proved; Caddy's documented requirements are linked above.
4. **Start and explain.** Invoke Compose with explicit files, settings and service names: MariaDB, Solr, Qdrant, opensocial and this proxy only. Reuse the existing entrypoint; no duplicate Drupal installation logic, update hook, config import or app configuration in startup shell. A matching public app image is required; do not turn a missing public release into an automatic source build.
5. **Show bounded progress.** Print named stages: “Downloading the software”, “Starting the database and search”, “Installing your community site”, “Checking the secure address”. During a wait, show elapsed time at least every 15 seconds and the last safe stage, not a fake percentage. Use a bounded wait, proposed 20 minutes overall; if exceeded, preserve state and say which check is still waiting. Inspect container exit/health and known install markers; do not infer ready from a TCP port or a single log line. Raw tool output stays in a private diagnostic stream, with known-secret redaction, not the normal volunteer display.
6. **Verify then hand over.** Require the completion marker, successful HTTP response at the **configured HTTPS host**, valid TLS and no redirect to a different origin. Generate `user:login --uri=<that HTTPS origin>` only then. Print the one-time link to the requesting terminal, plus the confirmed password-setting and first-group creation links. State “Email is not set up” and, for `later`, “The assistant is not set up”. Do not claim document import or a cited answer until the volunteer actually completes them.
7. **Keep failure recoverable.** Nonzero exit, one plain cause and a next step. Keep settings/volumes for inspection; never `down -v`, reinstall over tables, switch provider or start demo content to “repair” a failure. Refuse a new initial setup over those files. A retry after correcting the problem uses the same generated settings and Compose files; it must not create another community or change credentials. Define/document that retry invocation when building the helper, rather than making the volunteer recreate the settings.

Failure messages to implement:

| Trigger | Plain result |
|---|---|
| Existing settings | “This folder already has a site setup. I have not changed it. Use its status/retry instructions, or choose a new empty folder.” |
| Docker absent/inaccessible | “Docker is not ready for this account. Follow the linked Docker setup step, then run this command again.” |
| Public image unavailable | “This release cannot be downloaded without a private login. No site was started. Ask the project for a published release.” |
| Domain/TLS not ready | “The secure address is not working yet. Check that the domain points to this server and ports 80 and 443 are open. Your saved settings are unchanged.” |
| Install stopped/timed out | “The site stopped while {stage}” / “The site is still installing after 20 minutes. Settings and records are kept. Use {documented status command} before retrying.” |
| Key later / bad key | “The site is ready to open; the assistant is not set up” / “The assistant could not use this key. The site and your records are still here.” No key in the message. |

The script must not promise to create the first group, deliver mail or validate a provider account. For those, it provides the short, rehearsed next steps. A manual trial on an IP and an already-configured external proxy remain guide paths, outside this first four-question helper.

### Cheapest alternative and recommendation

| Choice | Build/maintenance cost | Volunteer cost / limit |
|---|---|---|
| Shorter guide with one guarded copy-paste settings block | Cheapest: reorganize the present instructions, keep random-secret generation, add “do not overwrite” guards, explain errors/first group, and link a complete proxy setup. No installer code. | Still needs literal edits, several commands and a separate proxy procedure; no automatic validation/progress. Easier to ship first, but does not meet the one-command outcome. |
| One four-question script plus generated proxy overlay | More work: careful value handling, preflight, persistent settings, progress and one real Docker/HTTPS drill. No Drupal install engine or web setup flow. | One setup command after prerequisites; hides internal variable names and gives a usable secure origin. Restricts the initial supported path to an empty server with a working domain. |

**Recommend the script, with a shorter guide as its manual fallback.** First run the baseline below; fix the guide's wrong assumptions before implementing the wrapper. Do not automate a broken public image, unknown first-group flow or unproved HTTPS recipe. If the project chooses not to own the small proxy overlay, recommend the shorter guide and call the external-proxy preparation out explicitly; do not advertise the result as one-command cold-server setup.

## Build order for a later authorized implementation

This job implements none of these. Each row is one reviewable change with a proof obligation.

| Unit | Change | Proof |
|---|---|---|
| U1 | Run baseline; revise self-host guide/README wording, prerequisite links, first-group route and safe address instructions. | Docker lane's recorded run A below; actual menu/link text and every volunteered extra step recorded. No success based on the guide alone. |
| U2 | Script's four inputs, preflight and private/no-overwrite settings writer. | Shell/unit fixtures for blank/default secrets, existing files/symlinks/project, denied Docker access, inherited variable overrides and names containing quotes/`$`/non-ASCII. Check valid Compose round trip without printing secrets. |
| U3 | Generated self-host proxy overlay and explicit core-service start. | Clean Docker/HTTPS integration: correct public host/certificate, no backend exposure or relayer, persistent certificates; failure for occupied ports/bad DNS. Module install config remains authoritative. |
| U4 | Progress, bounded wait, safe status/failure and link output. | Shell fixtures for pending/exited/healthy states and marker/host mismatch; restart with the saved salt/DB credentials; no key/default password/link in diagnostic logs. Real run B proves the output makes sense to a volunteer. |
| U5 | Short post-login instructions and complete first-document rehearsal. | Browser: set password, create private group, import fixture, see search catch up and open a citation. “Later” leaves a clear unfinished assistant step. No new group-provisioning code. |

## Proof run sheet — for a Claude lane with Docker

**All commands/procedures below are UNVERIFIED here.** They are instructions for a later authorized operator on disposable resources, not commands executed by this lane. Use fictional documents and test accounts. Never run reset/cleanup commands against an existing community. Record results privately without settings, keys, passwords or full sign-in links.

### Preparation and clock

Use a named, otherwise empty Linux test server with Docker/Compose v2, git and openssl installed, at least the guide's stated memory/disk, plus a disposable domain pointing at it. Record actual OS, CPU architecture, RAM, free disk, network, versions, release commit and image digest. These requirements' sufficiency is part of the test, not already proved. For a cold test use a fresh VM/image cache; do not delete another lane's shared image cache to simulate it.

Prepare a usable approved provider account/key before the “key supplied” variants. Record its preparation time separately. Mail stays deferred for the administrator-only fixture run, with the limitation visible. DNS, server rental, Docker installation and provider account preparation must be recorded as preparation, not made invisible in a “15 minutes from nothing” claim.

```sh
docker version
docker compose version
git --version
openssl version
uname -m
free -h
df -h .
```

Record UTC timestamps with `date -u +%FT%TZ`. Start **T0 before the public clone and reading step 1**, not after images/install have finished. Run a separate attention stopwatch: count reading, typing, editing, deciding, fixing errors, browser work and help. Pause it only for unattended waits. Keep total wall time from T0 running throughout; record preparation and interruptions separately.

### Run A: guide as written

1. On the clean server start T0, then use the guide's public clone, not a hub clone:

   ```sh
   git clone https://github.com/localnodes/os-knowledge-garden.git localnodes-guide-proof
   cd localnodes-guide-proof
   git rev-parse HEAD
   sha256sum docs/SELF-HOST.md docker-compose.yaml docker/entrypoint.sh .env.example
   ```

   Compare the files read with the audit snapshot. If public HEAD differs or the guide is missing, record the difference. A run of different files cannot close this audit's source claims. Do not silently check out a private hub ref or build a local app image to get past a public release problem.
2. Follow **G steps 2–4 verbatim**, including generated settings, the five manual values and port override. Use a test administrator email. Do not give the volunteer an edited script or extra credentials. Record every unfamiliar word, lookup, error and intervention; if they stop, record that stall before any operator rescue.
3. The guide's exact start commands are:

   ```sh
   docker compose up -d mariadb solr qdrant opensocial
   docker compose logs -f opensocial
   ```

   Record when pulling/building begins, when fresh install begins, completion marker/Apache message, and when the actual login page responds. Press Ctrl+C only to leave logs. If Compose fails before logs exist, capture that stage rather than waiting forever.
4. Follow **G step 5**, defining its Drush function and generating the link with the correct test address. Open it once. Record success/failure and the actual password-setting path. The current guide's HTTP link is only a disposable-fixture observation; complete HTTPS before treating this as a safe real-data setup. Do not publish the bearer link in evidence.
5. Follow **G steps 6–7** for the chosen approved key and HTTPS. Record all work the guide omits for the proxy. A stop because no proxy is installed is a valid baseline failure, not grounds to invent a hidden prerequisite. Record the necessary assisted steps separately.
6. Attempt the first document using the site's `/guide`. If it assumes an absent group/welcome email, record that stall. Then the operator records the real group-creation route and supplies the smallest explicit browser step; this assistance counts. Create a private test group and upload the fixture below through its Import tab with the proper audience and rights checkbox. Do not use a Drush import as a browser proof.
7. Wait for that document's search status, ask the question below and open its citation. Record the milestones and failed attempts. A front-page 200 or a container “healthy” is not this finish.

### Run B: proposed path, only after it is built

Use another clean server/checkout/project and separate test domain; no volumes shared with A. Record the implementation commit and repeat the same cache/preparation conditions. T0 is again before public clone/read. Run:

```sh
git clone https://github.com/localnodes/os-knowledge-garden.git localnodes-setup-proof
cd localnodes-setup-proof
bash scripts/self-host/setup.sh
```

The script is absent today; the operator must record that as **not runnable** until its reviewed implementation is published. Answer the four questions only. Record prompt count, each safe progress stage, wait gaps, secure page readiness and the private terminal link. In the browser set a password, follow the printed group-creation instruction, upload the same fixture and open a cited answer. The no-key variant chooses `later`: record a library-ready partial result and the clear assistant-next-step message, **not** a full cited-answer pass. When a key is added later, time that remaining work too.

Fixture, created as a plain text file on the machine whose browser performs the upload:

```text
Fictional co-op: repair notes
Members record repair requests in the blue binder beside the kitchen noticeboard.
Urgent water leaks should be reported to the duty coordinator.
```

Ask: **“Where do members record repair requests?”** Done means a correct answer about the blue binder with a source link that opens this uploaded record. Record the source URL/title and whether a signed-out visitor can access the private record. Never use a live house's document to complete this installation test.

### Exact operator checks for remaining unknowns

Use these after recording the volunteer's unassisted result; diagnostic commands are operator work, not knowledge the guide may assume. Unless stated otherwise, run in the disposable proof checkout. Do not print `.env`, full `docker inspect`, resolved Compose config or secret-bearing logs into the report.

| ID | UNVERIFIED claim to settle | Exact check / expected observation |
|---|---|---|
| R01 | Public release, supported image architecture and checkout/image match | `docker manifest inspect ghcr.io/localnodes/os-knowledge-garden:latest` without a private registry credential; then the guide's normal `up`. After start: `docker image inspect ghcr.io/localnodes/os-knowledge-garden:latest --format '{{json .RepoDigests}}'` and `docker compose exec -T opensocial cat /var/www/html/BUILD_COMMIT`. Record missing/unknown build identity or mismatch; never infer publication from CI. |
| R02 | Cold install time/resources, dependency health and finish | `docker compose ps -a`; `docker compose exec -T opensocial /var/www/html/vendor/bin/drush -r /var/www/html/html state:get localnodes.install_complete`; `free -h`; `df -h .`. Record UTC milestone times and actual disk peak/image storage on this named server. “About ten minutes” remains unproved until measured. |
| R03 | Configured host works; wrong host denied; relayer absent | On either run, test inside the app so B needs no exposed backend: `docker compose exec -T opensocial curl -s -o /dev/null -w '%{http_code}\n' -H 'Host: definitely-wrong.invalid' http://localhost/user/login` (expect refusal, normally 400). Repeat with `Host: <the configured bare host>` (replace the placeholder; expect 200). `docker compose ps --services --status running` must list the four requested services, and the proposed proxy on B, with no relayer. Final TLS check uses R06. |
| R04 | First link works; admin is not using the known old password; password-setting wording | G's exact `drush user:login --uri=<test origin>` after its function definition; replace the placeholder before running. Open the private output once, set a chosen test password, sign out, and sign in with that password. Try the old literal `admin` as a wrong password. Record the actual account-settings route and one-use behavior, never the link/password itself. |
| R05 | Deferred/valid/invalid AI, worker and mail status | `docker compose logs --tail=30 opensocial` in a private terminal, reporting stage/exit codes only; `docker compose exec -T opensocial /var/www/html/vendor/bin/drush -r /var/www/html/html core:requirements --format=json`; then the fixture's real Import/search/citation browser path. Run `later` and invalid-key cases separately. For OpenRouter, inspect the live status report: the platform's Gemini-tier check has no provider branch (`P/localnodes_platform.install:608–625`), so do not misdiagnose its message as an install failure or claim OpenRouter is proved by a green HTTP check. Mail delivery is not tested by this job's no-mail variant. |
| R06 | Public HTTPS and backend exposure | Set the operator's actual test origin once, for example `SELFHOST_PROOF_ORIGIN=https://<test domain>` with the placeholder replaced. Run `curl --fail --silent --show-error --output /dev/null --write-out '%{http_code} %{url_effective}\n' "$SELFHOST_PROOF_ORIGIN/user/login"` without `-k`; inspect the browser certificate/origin. `docker compose ps` and `ss -ltn` show the intended listeners. From a second machine run `curl --connect-timeout 5 http://<server address>:8080/user/login`: after securing A or on B this must not expose the site. Verify the proxy survives a normal restart with its certificate storage. |
| R07 | Empty-site group and real import route | `docker compose exec -T opensocial /var/www/html/vendor/bin/drush -r /var/www/html/html php:eval 'echo \Drupal::entityTypeManager()->getStorage("group")->getQuery()->accessCheck(FALSE)->count()->execute(), PHP_EOL;'`. If zero, list available creation routes with `docker compose exec -T opensocial /var/www/html/vendor/bin/drush -r /var/www/html/html php:eval 'foreach (\Drupal::service("router.route_provider")->getAllRoutes() as $name => $route) { if (str_contains($name, "group") && str_contains($name, "add")) { echo $name, " ", $route->getPath(), PHP_EOL; } }'`. Prove the actual link in the signed-in browser and record clicks. Do not hardcode an unverified route into the proposed helper. |
| R08 | A stopped install does not silently recover; retry preserves settings/data | On a separate disposable failure case, stop the install once with `docker compose stop opensocial`; inspect `docker compose ps -a`; retry with `docker compose up -d opensocial`. Record whether the resume marker path finishes. The proposed helper must use its explicit generated files on retry. After a normal completed run, `docker compose restart opensocial` must preserve sign-in credentials/content and not reinstall. No volume deletion for retries. |
| R09 | Salt consistency and the skipped-salt link problem | With correct saved settings, generate/open a fresh link before and after `docker compose restart opensocial`; both should work. On a separate disposable skipped-salt case only: `DRUPAL_HASH_SALT=generate-random docker compose up -d --force-recreate opensocial`, wait for actual readiness, then use G's **new exec** `user:login` link. Test it in the browser and record whether it fails; repeat one restart to check session loss. This is the source-based exec/web mismatch hypothesis, not a claimed reproduction. Never modify a real site's salt. |

Some commands need placeholder substitution because the real test server/domain is chosen by the Docker lane; all substitutions are named above. Report a command/tool failure as such. Do not change the stack privately until a failing baseline has been recorded.

### Record and pass criteria

Keep one row per run: guide or script, key supplied or later, source/image identity, cache state, preparation time, T0, first page, first secure sign-in, password set, group created, document imported, document searchable, correct cited answer opened, attention minutes, wall minutes, help/unknown words, failures and cleanup. Record zero prompts beyond the four and any correction/retry time. Do not count a ready banner as an answer.

**Complete pass:** HTTPS sign-in and chosen password work; an empty real-content site has the intended private group/document; search catches up; a correct cited answer opens that private source and it stays closed when signed out. Admin-only `later` may pass its partial contract, but cannot satisfy “one cited answer”. No real invitations or mail-delivery pass is implied.

**Timing target:** under **15 minutes of active volunteer attention**, including group creation/import/citation and all help, with prerequisites already recorded as ready. Report total wall time and preparation separately even if much longer. One successful operator rehearsal checks mechanics; a volunteer without Drupal/Docker experience must then repeat it before making an ease-of-use claim. Failure to meet the target is evidence for the next small fix, not a reason to omit work from the clock.

Cleanup belongs to the authorized Docker lane: only after identifying the disposable project and retaining the redacted record, remove that run's containers/volumes and private generated files. Do not delete another project, shared image cache or a real site's settings. This lane only removes its clean source-reading worktree and temporary commit-message file.

## Hand-off limits

Source audit complete; all runtime outcomes above remain **UNVERIFIED**. No Docker/DDEV, package install, PHP suite, setup-script execution, browser/provider/mail call, deployment or product edit was performed. The proposed script, self-host proxy integration, first-group link and 15-minute result are not shipped facts. The next authorized work is the baseline Docker run and independent Claude review, then an approved implementation of the small helper. Questions about actual test-server availability or provider credentials go to the orchestrator, not to the founder from this lane.
