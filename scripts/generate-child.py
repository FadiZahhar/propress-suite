#!/usr/bin/env python3
"""Generate an update-safe FSE or Classic Bridge child theme."""
from __future__ import annotations

import argparse
import re
import shutil
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]


def valid_slug(value: str) -> str:
    if not re.fullmatch(r"[a-z][a-z0-9-]{1,62}", value):
        raise argparse.ArgumentTypeError("Use a lowercase slug containing letters, numbers, and hyphens.")
    return value


def replace_tree(target: Path, replacements: dict[str, str]) -> None:
    for path in target.rglob("*"):
        if not path.is_file() or path.suffix.lower() in {".png", ".jpg", ".jpeg", ".gif"}:
            continue
        text = path.read_text(encoding="utf-8", errors="replace")
        for old, new in replacements.items():
            text = text.replace(old, new)
        path.write_text(text, encoding="utf-8")


def main() -> None:
    parser = argparse.ArgumentParser()
    parser.add_argument("slug", type=valid_slug)
    parser.add_argument("name")
    parser.add_argument("--classic", action="store_true")
    args = parser.parse_args()
    source_slug = "propress-classic-child-starter" if args.classic else "propress-child-starter"
    source = ROOT / "themes" / source_slug
    target = ROOT / "themes" / args.slug
    if target.exists():
        raise SystemExit(f"Target already exists: {target}")
    shutil.copytree(source, target)
    function_prefix = args.slug.replace("-", "_")
    replacements = {
        "ProPress Classic Child Starter" if args.classic else "ProPress Child Starter": args.name,
        source_slug: args.slug,
        "propress_classic_child": function_prefix,
        "propress_child_starter": function_prefix,
        "ProPressClassicChildStarter": "".join(part.title() for part in args.slug.split("-")),
        "PropressChildStarter": "".join(part.title() for part in args.slug.split("-")),
    }
    replace_tree(target, replacements)
    print(target)


if __name__ == "__main__":
    main()
