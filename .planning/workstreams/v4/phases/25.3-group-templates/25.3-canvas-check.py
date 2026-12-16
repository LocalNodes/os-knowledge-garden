#!/usr/bin/env python3
"""Local artifact check. Written for the host; not run during canvas creation.

Run beside the canvas with Python 3; --self-test checks deliberately damaged
copies in memory. This is not runtime, browser, accessibility or Tom approval.
Nothing in the public code tree imports or opens this private artifact.
"""
from html.parser import HTMLParser
from pathlib import Path
import re
import sys

TERMINALS = {
    'agreed', 'closed_blocked', 'closed_participation',
    'closed_no_agree', 'withdrawn', 'replaced',
}
SCREENS = {
    'setup', 'library', 'roster', 'roster-audit', 'proposal', 'respond',
    'register', 'history', 'replace', 'meeting', 'notices', 'denied',
    'empty', 'error', 'loading', 'live-blocked', 'ended_pending',
    'fund', 'fund-approvers', 'payment',
} | TERMINALS
RECORDS = TERMINALS | {
    'proposal', 'respond', 'register', 'history', 'replace',
    'meeting', 'live-blocked', 'ended_pending',
}
# TA-11 (the fund screens) was added after the founder's answers of 11-12.
ASKS = {f'TA-{n:02d}' for n in range(1, 12)}


class Canvas(HTMLParser):
    def __init__(self):
        super().__init__()
        self.screens = {}
        self.current = None
        self.asks = set()
        self.links = []
        self.errors = []
        self.review_hidden = False

    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if a.get('data-ask'):
            self.asks.add(a['data-ask'])
        if a.get('data-screen'):
            key = a['data-screen']
            if key in self.screens:
                self.errors.append(f'duplicate screen: {key}')
            self.current = key
            self.screens[key] = {'ask': a.get('data-ask'), 'authority': False}
        if 'authority' in a.get('class', '').split() and self.current:
            self.screens[self.current]['authority'] = True
        if a.get('id') == 'review':
            self.review_hidden = 'checked' not in a
        if tag == 'a' and a.get('href', '').startswith('#'):
            self.links.append(a['href'][1:])
        if tag in {'script', 'img', 'iframe', 'link', 'video', 'audio'}:
            if a.get('src') or a.get('href'):
                self.errors.append(f'external/separate resource: {tag}')

    def handle_endtag(self, tag):
        if tag == 'section':
            self.current = None


def inspect(source, asks, contract):
    p = Canvas()
    p.feed(source)
    errors = list(p.errors)
    errors += [f'missing screen: {s}' for s in sorted(SCREENS - p.screens.keys())]
    errors += [f'unknown ask: {a}' for a in sorted(p.asks - ASKS)]
    errors += [f'missing ask group: {a}' for a in sorted(ASKS - p.asks)]
    errors += [f'ungrouped screen: {s}' for s, v in p.screens.items()
               if v['ask'] not in ASKS]
    errors += [f'missing non-authority line: {s}' for s in sorted(RECORDS)
               if s in p.screens and not p.screens[s]['authority']]
    errors += [f'broken screen link: {s}' for s in p.links
               if s not in p.screens and s != 'content']
    if not p.review_hidden:
        errors.append('review notes switch must start off')
    # 'server' dropped: TA-02 (11-12) removed the server-limitation sentence (register G1).
    for phrase in ['house roster', 'does not authorize or send a payment',
                   'not decision records', 'not adopted']:
        if phrase not in source:
            errors.append(f'missing concept: {phrase}')
    if re.search(r'https?://|@import|fetch\(|XMLHttpRequest|localStorage', source):
        errors.append('canvas must stay self-contained with no network/persistence')
    if re.search(r'\b(GSD|Codex|ORCH|REVIEW PENDING)\b|\.planning/|Phase 25', source):
        errors.append('internal process text in publishable canvas')
    for ask in ASKS:
        if ask not in asks:
            errors.append(f'ask missing from ledger: {ask}')
    if 'status: review_pending' in contract:
        if 'reviewed_at: null' not in contract:
            errors.append('pending contract must not claim a review date')
    elif 'status: reviewed' in contract:
        if not re.search(r'reviewed_at: [\"\']?20[0-9]{2}-[0-9]{2}-[0-9]{2}', contract) or '**Disposition:** pending' in asks:
            errors.append('reviewed contract lacks dated mapped human dispositions')
    else:
        errors.append('unknown review status')
    return errors


def main():
    base = Path(__file__).resolve().parent
    source = (base / '25.3-CANVAS.html').read_text()
    asks = (base / '25.3-TOM-ASKS.md').read_text()
    contract = (base / '25.3-UI-SPEC.md').read_text()
    errors = inspect(source, asks, contract)
    if '--self-test' in sys.argv:
        for screen in SCREENS:
            damaged = source.replace(f'data-screen="{screen}"', '', 1)
            if not inspect(damaged, asks, contract):
                errors.append(f'check missed removed screen: {screen}')
        if not inspect(source, asks, contract.replace('review_pending', 'reviewed')):
            errors.append('check missed fabricated approval')
        if not inspect(source + '<script src="outside.js"></script>', asks, contract):
            errors.append('check missed external resource')
    if errors:
        print('\n'.join(errors))
        return 1
    print('CANVAS STRUCTURE CHECK PASS — no browser, runtime or human approval implied')
    return 0


if __name__ == '__main__':
    raise SystemExit(main())
