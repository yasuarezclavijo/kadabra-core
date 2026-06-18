#!/usr/bin/env bash
# Instala las políticas de kadabra-core en el proyecto destino.
#
# Uso:
#   ./installers/shell/install.sh [project_root]
#
# Si no se pasa project_root, usa el directorio actual ($PWD).

set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PACKAGE_ROOT="$(cd "${SCRIPT_DIR}/../.." && pwd)"
PROJECT_ROOT="${1:-$PWD}"

T="${PACKAGE_ROOT}/templates"
C="${PROJECT_ROOT}/.claude"

echo ""
echo "kadabra-core: installing core policies..."

# 1. Core policies — siempre force
rm -rf "${C}/policies/core"
mkdir -p "${C}/policies/core"
cp -r "${PACKAGE_ROOT}/policies/core/." "${C}/policies/core/"
echo "  ↺ .claude/policies/core/ (Capa 0 — sobreescrito)"

# 1b. Policies README — siempre force (infraestructura Capa 0)
mkdir -p "${C}/policies"
cp "${T}/policies-readme.md" "${C}/policies/README.md"
echo "  ↺ .claude/policies/README.md (Capa 0 — sobreescrito)"

# 2. Project policies scaffold — skip si ya existen
mkdir -p "${C}/policies/project"

if [ ! -f "${C}/policies/project/README.md" ]; then
  cp "${T}/project-policies-readme.md" "${C}/policies/project/README.md"
  echo "  ✓ README.md"
else
  echo "  ⊘ README.md already exists — skipped"
fi

if [ ! -f "${C}/policies/project/_TEMPLATE.md" ]; then
  cp "${T}/project-policies-template.md" "${C}/policies/project/_TEMPLATE.md"
  echo "  ✓ _TEMPLATE.md"
else
  echo "  ⊘ _TEMPLATE.md already exists — skipped"
fi

# 3. Logs scaffold — skip si ya existen
mkdir -p "${C}/logs"
touch "${C}/logs/.gitkeep"

if [ ! -f "${C}/logs/_TEMPLATE.md" ]; then
  cp "${T}/session-log-template.md" "${C}/logs/_TEMPLATE.md"
  echo "  ✓ _TEMPLATE.md"
else
  echo "  ⊘ _TEMPLATE.md already exists — skipped"
fi

echo "kadabra-core: done."
echo ""
