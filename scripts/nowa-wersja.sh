#!/bin/bash
# Nowa wersja Content Forge: podbija numer wersji dla Codexa (plugin/.codex-plugin/plugin.json).
# Claude Code śledzi commity sam (plugin.json bez "version"), Codex trzyma wtyczkę według numeru wersji,
# więc bez podbicia użytkownicy Codexa nie dostaną zmian.
# Użycie: scripts/nowa-wersja.sh [patch|minor|major]   (domyślnie patch), potem commit i push.
set -euo pipefail
cd "$(dirname "$0")/.."
F=plugin/.codex-plugin/plugin.json
RODZAJ="${1:-patch}"
python3 - "$F" "$RODZAJ" <<'PY'
import json, sys
p, rodzaj = sys.argv[1], sys.argv[2]
d = json.load(open(p, encoding="utf-8"))
ma, mi, pa = (int(x) for x in d["version"].split("."))
if rodzaj == "major": ma, mi, pa = ma + 1, 0, 0
elif rodzaj == "minor": mi, pa = mi + 1, 0
else: pa += 1
d["version"] = f"{ma}.{mi}.{pa}"
json.dump(d, open(p, "w", encoding="utf-8"), ensure_ascii=False, indent=2)
open(p, "a").write("\n")
print("Nowa wersja:", d["version"])
PY
claude plugin validate . >/dev/null && echo "Walidacja Claude Code: OK"
