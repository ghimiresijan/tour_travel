from pathlib import Path
from zipfile import ZIP_DEFLATED, ZipFile

root = Path(__file__).resolve().parent
output = Path('/home/ubuntu/nepaltravels_image_fix_php.zip')
excluded_names = {'.env', '.env.example'}
excluded_parts = {'.git', 'visual-checks'}
excluded_suffixes = {'.log'}

with ZipFile(output, 'w', ZIP_DEFLATED) as archive:
    for path in sorted(root.rglob('*')):
        if not path.is_file() or path == output:
            continue
        relative = path.relative_to(root)
        if any(part in excluded_parts for part in relative.parts):
            continue
        if path.name in excluded_names or path.suffix in excluded_suffixes:
            continue
        archive.write(path, relative.as_posix())

print(output)
