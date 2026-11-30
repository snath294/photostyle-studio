from pathlib import Path
import re,sys
root=Path(__file__).resolve().parents[1]
required=["photostyle-studio.php","includes/class-photostyle-studio.php","public/js/editor.js","public/css/editor.css","readme.txt","README.md","LICENSE","uninstall.php"]
errors=[f"Missing required file: {p}" for p in required if not (root/p).is_file()]
for p in root.rglob("*.php"):
    t=p.read_text(encoding="utf-8")
    if "ABSPATH" not in t and p.name!="uninstall.php": errors.append(f"Missing direct-access guard: {p.relative_to(root)}")
main=(root/"photostyle-studio.php").read_text(encoding="utf-8")
if not re.search(r"Version:\s+0\.1\.0",main): errors.append("Plugin header version not found")
js=(root/"public/js/editor.js").read_text(encoding="utf-8")
for token in ["MAX_FILE_BYTES","MAX_PIXELS","toDataURL('image/png')"]:
    if token not in js: errors.append(f"Missing JS check: {token}")
if errors:
    print("\n".join("FAIL: "+e for e in errors));sys.exit(1)
print(f"PASS: {len(required)} required files, PHP guards, version, upload limits and PNG export checks.")
