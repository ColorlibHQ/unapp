"""Remove explanatory comments from staged CSS, keeping the WordPress header."""
import re
import sys
from pathlib import Path

# Preserve strings (including escaped quotes), license comments and token boundaries.
TOKEN = re.compile(r'''("(?:[^"\\]|\\.)*"|'(?:[^'\\]|\\.)*'|/\*!.*?\*/)|/\*.*?\*/|\s+''', re.S)


def compact(css):
    return TOKEN.sub(lambda match: match[1] or ' ', css)


if __name__ == '__main__':
    root = Path(sys.argv[1])
    path = root / 'style.css'
    header, sep, body = path.read_text().partition('*/')
    if not sep or 'Theme Name: Unapp' not in header:
        raise ValueError('Expected the staged Unapp stylesheet')
    path.write_text(header + sep + compact(body))
    for path in (root / 'assets/css').glob('*.css'):
        path.write_text(compact(path.read_text()))
