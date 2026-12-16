#!/usr/bin/env python3
"""Read Mailpit v1; 0=all checked cases pass, 1=content leak, 2=incomplete."""
import argparse
import html
import json
from html.parser import HTMLParser
from pathlib import Path
import sys
from urllib.request import urlopen


class VisibleText(HTMLParser):
    def __init__(self, value):
        super().__init__(convert_charrefs=True)
        self.parts = []
        self.feed(value)

    def handle_data(self, data):
        self.parts.append(data)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--mailpit", required=True)
    parser.add_argument("--results", type=Path, required=True)
    args = parser.parse_args()

    def get(path):
        with urlopen(args.mailpit.rstrip("/") + path, timeout=15) as response:
            return json.load(response)

    scenes = []
    for frequency in ("immediately", "daily", "weekly"):
        for revoke in (0, 1):
            path = args.results / f"{frequency}-{revoke}.json"
            scene = json.loads(path.read_text())
            if not (scene["prepared"] and scene["access_checked"] and scene["delivered"]):
                raise ValueError(f"{path.name}: missing completed selection/access/delivery stage")
            if scene["frequency"] != frequency or scene["revoke"] != bool(revoke):
                raise ValueError(f"{path.name}: mismatched scene")
            scenes.append(scene)
    if len({scene["run"] for scene in scenes}) != 6:
        raise ValueError("run IDs must be distinct; do not combine reused manifests")

    first = get("/api/v1/messages?start=0&limit=100")
    summaries = list(first["messages"])
    total = first["total"]
    while len(summaries) < total:
        page = get(f"/api/v1/messages?start={len(summaries)}&limit=100")
        if page["total"] != total or not page["messages"]:
            raise ValueError("mailbox changed or pagination stopped during capture")
        summaries.extend(page["messages"])
    if len({item["ID"] for item in summaries}) != total:
        raise ValueError("mailbox pagination is incomplete")
    messages = []
    for summary in summaries:
        message = get("/api/v1/message/" + summary["ID"])
        if not {"ID", "Subject", "Text", "HTML", "To"}.issubset(message):
            raise ValueError("Mailpit message schema differs from the read specification")
        visible = " ".join(VisibleText(message["HTML"]).parts)
        # Include decoded HTML itself too: a marker hidden in an attribute still left the site.
        message["scan"] = html.unescape("\n".join([
            message["Subject"], message["Text"], message["HTML"], visible]))
        message["recipients"] = sorted({address["Address"].lower()
            for header in ("To", "Cc", "Bcc") for address in (message.get(header) or [])})
        if any(scene["run"] in message["scan"] for scene in scenes):
            if not message["recipients"]:
                raise ValueError("marked mail has no recipient data")
            messages.append(message)
    (args.results / "caught.json").write_text(json.dumps(messages, indent=2))

    # A delivered transport control for EACH role prevents a reserved-filter false PASS.
    for scene in scenes:
        for role in ("member", "nonmember", "removed"):
            address = scene["users"][role]["mail"].lower()
            if not any(scene["control"] in msg["scan"] and address in msg["recipients"]
                       for msg in messages):
                raise ValueError(f"{scene['run']}: missing capture control for {role}")
        # Each positive case also needs real quoted content for the authorized member.
        for case in ("post", "comment", "like", "mention", "document_title"):
            marker = scene["cases"][case]["marker"]
            address = scene["users"]["member"]["mail"].lower()
            if not any(marker in msg["scan"] and address in msg["recipients"] for msg in messages):
                raise ValueError(f"{scene['run']}: {case} lacks an authorized quoted-content witness")

    failed = False
    for scene in scenes:
        role_for = {user["mail"].lower(): role for role, user in scene["users"].items()}
        label = scene["frequency"] + ("/revoked" if scene["revoke"] else "/baseline")
        for case, detail in scene["cases"].items():
            counts = dict.fromkeys(("actor", "member", "nonmember", "removed", "other"), 0)
            ids = []
            for message in messages:
                if detail["marker"] in message["scan"]:
                    ids.append(message["ID"])
                    for address in message["recipients"]:
                        counts[role_for.get(address, "other")] += 1
            violation = bool(counts["nonmember"] or counts["other"] or
                             (scene["revoke"] and counts["removed"]))
            if case in ("document_body", "tail"):
                violation = bool(sum(counts.values()))
            elif not scene["revoke"] and not counts["removed"]:
                raise ValueError(f"{label} {case}: no before-removal delivery witness")
            failed |= violation
            status = "FAIL" if violation else "PASS"
            who = " ".join(f"{role}={count}" for role, count in counts.items())
            print(f"{status} {label} {case}: {who} marker={detail['marker']} mail={','.join(ids) or 'none'}")
    return int(failed)


if __name__ == "__main__":
    try:
        sys.exit(main())
    except (OSError, ValueError, KeyError, TypeError) as error:
        print(f"INCOMPLETE: {error}", file=sys.stderr)
        sys.exit(2)
