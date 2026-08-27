#!/usr/bin/env python3
"""Update public version strings for a new release."""
from __future__ import annotations

import argparse
import json
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
FILES = [ROOT / "package.json", ROOT / "CHANGELOG.md"] + list((ROOT / "themes").rglob("style.css")) + list((ROOT / "themes").rglob("readme.txt")) + [ROOT / "plugins/propress-blocks/propress-blocks.php", ROOT / "plugins/propress-blocks/readme.txt"] + list((ROOT / "plugins/propress-blocks/blocks").glob("*/block.json"))


def main() -> None:
    parser = argparse.ArgumentParser()
    parser.add_argument("version")
    args = parser.parse_args()
    if not re.fullmatch(r"\d+\.\d+\.\d+", args.version):
        raise SystemExit("Version must be numeric Semantic Versioning, for example 0.2.0")
    package = ROOT / "package.json"
    data = json.loads(package.read_text())
    old = data["version"]
    data["version"] = args.version
    package.write_text(json.dumps(data, indent=2) + "\n")
    for path in FILES:
        if path == package or not path.exists():
            continue
        text = path.read_text(encoding="utf-8")
        text = text.replace(old, args.version)
        path.write_text(text, encoding="utf-8")
    for script in [ROOT / "scripts/validate.py", ROOT / "scripts/package.py"]:
        text = script.read_text(encoding="utf-8").replace(f'VERSION = "{old}"', f'VERSION = "{args.version}"')
        script.write_text(text, encoding="utf-8")
    print(f"Updated {old} -> {args.version}")


if __name__ == "__main__":
    main()
