#!/usr/bin/env python3
"""Static validation for ProPress Suite without external dependencies."""
from __future__ import annotations

import hashlib
import json
import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
VERSION = "0.1.0"
PASS = []
WARN = []
FAIL = []


def ok(message: str) -> None:
    PASS.append(message)


def warn(message: str) -> None:
    WARN.append(message)


def fail(message: str) -> None:
    FAIL.append(message)


def read(path: Path) -> str:
    return path.read_text(encoding="utf-8", errors="replace")


def check_required() -> None:
    required = [
        ROOT / "themes/propress-foundation/style.css",
        ROOT / "themes/propress-foundation/theme.json",
        ROOT / "themes/propress-foundation/templates/index.html",
        ROOT / "themes/propress-classic-bridge/style.css",
        ROOT / "themes/propress-classic-bridge/index.php",
        ROOT / "plugins/propress-blocks/propress-blocks.php",
        ROOT / "docker-compose.yml",
        ROOT / ".wp-env.json",
        ROOT / "composer.json",
        ROOT / "package.json",
    ]
    missing = [str(path.relative_to(ROOT)) for path in required if not path.exists()]
    if missing:
        fail("Missing required files: " + ", ".join(missing))
    else:
        ok("Required repository files are present")


def check_json() -> None:
    files = list(ROOT.rglob("*.json"))
    for path in files:
        if any(part in {"node_modules", "vendor", "dist"} for part in path.parts):
            continue
        try:
            data = json.loads(read(path))
        except Exception as exc:
            fail(f"Invalid JSON: {path.relative_to(ROOT)}: {exc}")
            continue
        if path.name == "theme.json" and data.get("version") != 3:
            fail(f"theme.json must use version 3: {path.relative_to(ROOT)}")
        if path.name == "block.json":
            if data.get("apiVersion") != 3:
                fail(f"block.json must use apiVersion 3: {path.relative_to(ROOT)}")
            if not str(data.get("name", "")).startswith("propress/"):
                fail(f"Unexpected block namespace: {path.relative_to(ROOT)}")
    if not any(item.startswith("Invalid JSON") for item in FAIL):
        ok(f"Parsed {len(files)} JSON files")


def header_value(text: str, key: str) -> str:
    match = re.search(rf"^\s*(?:\*\s*)?{re.escape(key)}:\s*(.+?)\s*$", text, re.MULTILINE | re.IGNORECASE)
    return match.group(1).strip() if match else ""


def check_themes() -> None:
    theme_root = ROOT / "themes"
    for theme in sorted(path for path in theme_root.iterdir() if path.is_dir()):
        style = theme / "style.css"
        if not style.exists():
            fail(f"Theme lacks style.css: {theme.name}")
            continue
        text = read(style)
        if header_value(text, "Version") != VERSION:
            fail(f"Theme version mismatch: {theme.name}")
        template = header_value(text, "Template")
        is_foundation = theme.name == "propress-foundation"
        is_classic = theme.name == "propress-classic-bridge"
        if is_foundation:
            if not (theme / "templates/index.html").exists() or (theme / "index.php").exists():
                fail("Foundation must be a block theme with templates/index.html and no index.php")
            if template:
                fail("Foundation must not declare a parent Template")
        elif is_classic:
            if not (theme / "index.php").exists():
                fail("Classic Bridge must include index.php")
            if (theme / "templates/index.html").exists():
                fail("Classic Bridge must not become a block theme")
        elif template == "propress-foundation":
            if (theme / "index.php").exists():
                fail(f"FSE child must not contain index.php: {theme.name}")
        elif template == "propress-classic-bridge":
            pass
        else:
            fail(f"Unexpected parent contract for {theme.name}")
    ok("Theme parent/child boundaries checked")


def check_versions() -> None:
    files = [ROOT / "package.json"] + list((ROOT / "themes").rglob("style.css")) + [ROOT / "plugins/propress-blocks/propress-blocks.php"]
    for path in files:
        text = read(path)
        if path.name == "package.json":
            value = json.loads(text).get("version")
        else:
            value = header_value(text, "Version")
        if value != VERSION:
            fail(f"Version mismatch in {path.relative_to(ROOT)}: {value!r}")
    if not any("Version mismatch" in item for item in FAIL):
        ok("Public package versions are consistent")


def check_territory_and_dependencies() -> None:
    source_files = []
    for base in [ROOT / "themes", ROOT / "plugins"]:
        source_files.extend(path for path in base.rglob("*") if path.is_file() and path.suffix.lower() in {".php", ".js", ".css", ".json", ".html"})
    combined = "\n".join(read(path) for path in source_files)
    prohibited = {
        "Bootstrap dependency": ["bootstrap.min.css", "bootstrap.bundle", "cdn.jsdelivr.net/npm/bootstrap"],
        "Remote Google Font": ["fonts.googleapis.com", "fonts.gstatic.com"],
        "Hard-coded credential marker": ["AKIA", "BEGIN PRIVATE KEY", "password=production"],
    }
    for label, needles in prohibited.items():
        hits = [needle for needle in needles if needle.lower() in combined.lower()]
        if hits:
            fail(f"{label} detected: {', '.join(hits)}")
    theme_php = "\n".join(read(path) for path in (ROOT / "themes").rglob("*.php"))
    if "register_post_type(" in theme_php or "add_shortcode(" in theme_php:
        fail("Plugin territory found in theme PHP")
    else:
        ok("No obvious custom post type or shortcode functionality in themes")
    if not any("Bootstrap dependency" in item for item in FAIL):
        ok("No Bootstrap or prohibited remote font dependency")


def check_patterns() -> None:
    pattern_files = list((ROOT / "themes").rglob("patterns/*.php"))
    for path in pattern_files:
        text = read(path)
        for key in ["Title:", "Slug:", "Categories:"]:
            if key not in text[:800]:
                fail(f"Pattern metadata missing {key} in {path.relative_to(ROOT)}")
    if pattern_files:
        ok(f"Checked metadata for {len(pattern_files)} patterns")
    else:
        fail("No patterns found")


def check_blocks() -> None:
    blocks = list((ROOT / "plugins/propress-blocks/blocks").glob("*/block.json"))
    names = []
    for path in blocks:
        data = json.loads(read(path))
        names.append(data.get("name"))
        for adjacent in ["index.js", "index.asset.php", "style.css"]:
            if not (path.parent / adjacent).exists():
                fail(f"Missing {adjacent} beside {path.relative_to(ROOT)}")
    if len(blocks) == 3 and len(set(names)) == 3:
        ok("Three unique ProPress dynamic block packages are present")
    else:
        fail("Expected three unique block packages")


def check_budgets() -> None:
    css = ROOT / "themes/propress-foundation/assets/css/foundation.css"
    if css.stat().st_size > 30_000:
        fail("Foundation CSS exceeds the 30 KB source budget")
    else:
        ok(f"Foundation CSS source budget: {css.stat().st_size} bytes")
    js_files = list((ROOT / "themes/propress-foundation").rglob("*.js"))
    if js_files:
        warn("Foundation contains custom JavaScript; verify it is necessary")
    else:
        ok("Foundation has no custom frontend JavaScript")


def check_binary_assets() -> None:
    for path in (ROOT / "themes").glob("*/screenshot.png"):
        if path.stat().st_size > 2_000_000:
            fail(f"Theme screenshot exceeds 2 MB: {path.relative_to(ROOT)}")
    ok("Theme screenshots are within the 2 MB budget")


def report() -> int:
    lines = ["ProPress Suite static validation", "=" * 36, ""]
    lines.extend(f"[PASS] {item}" for item in PASS)
    lines.extend(f"[WARN] {item}" for item in WARN)
    lines.extend(f"[FAIL] {item}" for item in FAIL)
    lines.extend(["", "Summary:", f"  PASS: {len(PASS)}", f"  WARN: {len(WARN)}", f"  FAIL: {len(FAIL)}"])
    output = "\n".join(lines) + "\n"
    print(output, end="")
    out_dir = ROOT / "dist"
    out_dir.mkdir(exist_ok=True)
    (out_dir / "propress-suite-static-validation.txt").write_text(output, encoding="utf-8")
    return 1 if FAIL else 0


if __name__ == "__main__":
    check_required()
    check_json()
    check_themes()
    check_versions()
    check_territory_and_dependencies()
    check_patterns()
    check_blocks()
    check_budgets()
    check_binary_assets()
    sys.exit(report())
