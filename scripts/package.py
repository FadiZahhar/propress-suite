#!/usr/bin/env python3
"""Create deterministic install packages and source archives."""
from __future__ import annotations

import hashlib
import json
import shutil
import zipfile
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
DIST = ROOT / "dist"
VERSION = "0.1.0"
FIXED_TIME = (2026, 1, 1, 0, 0, 0)
PACKAGES = [
    ("theme", "themes/propress-foundation"),
    ("theme", "themes/propress-child-starter"),
    ("theme", "themes/propress-corporate"),
    ("theme", "themes/propress-editorial"),
    ("theme", "themes/propress-commerce"),
    ("theme", "themes/propress-public-sector"),
    ("theme", "themes/propress-classic-bridge"),
    ("theme", "themes/propress-classic-child-starter"),
    ("plugin", "plugins/propress-blocks"),
]
EXCLUDED_PARTS = {".git", ".github", "node_modules", "vendor", "dist", "artifacts", "test-results", "playwright-report", "__pycache__"}


def include(path: Path) -> bool:
    return not any(part in EXCLUDED_PARTS for part in path.parts) and path.name not in {".DS_Store", ".env"}


def add_file(archive: zipfile.ZipFile, source: Path, arcname: str) -> None:
    info = zipfile.ZipInfo(arcname, FIXED_TIME)
    info.compress_type = zipfile.ZIP_DEFLATED
    info.external_attr = (0o644 & 0xFFFF) << 16
    archive.writestr(info, source.read_bytes())


def zip_directory(source: Path, target: Path, root_name: str) -> None:
    with zipfile.ZipFile(target, "w", compression=zipfile.ZIP_DEFLATED, compresslevel=9) as archive:
        for path in sorted(p for p in source.rglob("*") if p.is_file() and include(p.relative_to(ROOT))):
            add_file(archive, path, f"{root_name}/{path.relative_to(source).as_posix()}")


def sha256(path: Path) -> str:
    digest = hashlib.sha256()
    with path.open("rb") as stream:
        for chunk in iter(lambda: stream.read(1024 * 1024), b""):
            digest.update(chunk)
    return digest.hexdigest()


def main() -> None:
    if DIST.exists():
        shutil.rmtree(DIST)
    DIST.mkdir(parents=True)
    built = []
    for package_type, relative in PACKAGES:
        source = ROOT / relative
        slug = source.name
        target = DIST / f"{slug}-{VERSION}.zip"
        zip_directory(source, target, slug)
        built.append((package_type, slug, target))

    source_zip = DIST / f"propress-suite-source-{VERSION}.zip"
    with zipfile.ZipFile(source_zip, "w", compression=zipfile.ZIP_DEFLATED, compresslevel=9) as archive:
        for path in sorted(p for p in ROOT.rglob("*") if p.is_file() and include(p.relative_to(ROOT))):
            add_file(archive, path, f"propress-suite/{path.relative_to(ROOT).as_posix()}")
    built.append(("source", "propress-suite-source", source_zip))

    install_readme = DIST / "INSTALL.txt"
    install_readme.write_text(
        "ProPress Suite install pack\n\n"
        "Upload individual theme/plugin ZIP files through WordPress. Do not upload this outer install pack.\n"
        "Modern path: Foundation + one FSE child + optional ProPress Blocks.\n"
        "Classic path: Classic Bridge + optional Classic Child + optional ProPress Blocks.\n",
        encoding="utf-8",
    )
    install_pack = DIST / f"propress-suite-install-pack-{VERSION}.zip"
    with zipfile.ZipFile(install_pack, "w", compression=zipfile.ZIP_DEFLATED, compresslevel=9) as archive:
        add_file(archive, install_readme, "INSTALL.txt")
        for package_type, slug, target in built:
            if package_type in {"theme", "plugin"}:
                add_file(archive, target, target.name)
    built.append(("install-pack", "propress-suite-install-pack", install_pack))

    manifest = {
        "name": "ProPress Suite",
        "version": VERSION,
        "generated": "2026-08-28",
        "packages": [
            {
                "type": kind,
                "slug": slug,
                "filename": path.name,
                "size_bytes": path.stat().st_size,
                "sha256": sha256(path),
            }
            for kind, slug, path in built
        ],
    }
    manifest_path = DIST / "propress-suite-manifest.json"
    manifest_path.write_text(json.dumps(manifest, indent=2) + "\n", encoding="utf-8")

    checksum_path = DIST / "propress-suite-SHA256SUMS.txt"
    checksum_path.write_text(
        "".join(f"{item['sha256']}  {item['filename']}\n" for item in manifest["packages"]),
        encoding="utf-8",
    )
    install_readme.unlink(missing_ok=True)
    print(f"Built {len(built)} archives in {DIST}")


if __name__ == "__main__":
    main()
