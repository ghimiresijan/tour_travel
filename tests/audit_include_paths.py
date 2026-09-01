from pathlib import Path
import re

root = Path(__file__).resolve().parents[1]
missing = []
pattern = re.compile(r"(?:include|require(?:_once)?)\s+__DIR__\s*\.\s*['\"]([^'\"]+)['\"]")

for path in root.rglob("*.php"):
    if "vendor" in path.parts:
        continue
    source = path.read_text(errors="ignore")
    for match in pattern.finditer(source):
        raw = match.group(1).lstrip("/\\")
        target = (path.parent / raw).resolve()
        if not target.exists():
            missing.append((path.relative_to(root), match.group(1), target))

print("Missing __DIR__ include references:")
for source, raw, target in missing:
    print(f"{source} -> {raw} ({target})")
print(f"Count: {len(missing)}")
raise SystemExit(1 if missing else 0)
