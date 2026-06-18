#!/usr/bin/env python3
"""
Instala las políticas de kadabra-core en el proyecto destino.

Se invoca automáticamente con:
    kadabra-core-install               # usa el directorio actual como proyecto destino
    kadabra-core-install /ruta/proyecto

O directamente desde el código fuente:
    python installers/pip/install.py [project_root]
"""

import importlib.resources as pkg
import shutil
import sys
from pathlib import Path


def _data_root() -> Path:
    """Localiza la raíz del paquete kadabra-core (donde están policies/ y templates/)."""
    # Caso 1: ejecutado desde el código fuente → 3 niveles arriba de installers/pip/install.py
    src = Path(__file__).resolve().parent.parent.parent
    if (src / 'policies' / 'core').is_dir():
        return src

    # Caso 2: instalado via pip → policies/ está al mismo nivel que installers/ en site-packages
    try:
        root = Path(str(pkg.files('policies'))).parent
        if (root / 'policies' / 'core').is_dir():
            return root
    except Exception:
        pass

    raise RuntimeError(
        'No se puede localizar los archivos de datos de kadabra-core.\n'
        f'  Intentado (fuente): {src}\n'
    )


def _force_copy_dir(src: Path, dest: Path) -> None:
    if dest.exists():
        shutil.rmtree(dest)
    shutil.copytree(src, dest)


def _copy_if_missing(src: Path, dest: Path) -> None:
    if not src.exists():
        return
    if dest.exists():
        print(f'  ⊖ {dest.name} already exists — skipped')
        return
    dest.parent.mkdir(parents=True, exist_ok=True)
    shutil.copy2(src, dest)
    print(f'  ✓ {dest.name}')


def install(project_root: Path) -> None:
    root = _data_root()
    t = root / 'templates'
    c = project_root / '.claude'

    print('\nkadabra-core: installing core policies...')

    # 1. Core policies — siempre force
    _force_copy_dir(root / 'policies' / 'core', c / 'policies' / 'core')
    print('  ↺ .claude/policies/core/ (Capa 0 — sobreescrito)')

    # 1b. Policies README — siempre force (infraestructura Capa 0)
    (c / 'policies').mkdir(parents=True, exist_ok=True)
    shutil.copy2(t / 'policies-readme.md', c / 'policies' / 'README.md')
    print('  ↺ .claude/policies/README.md (Capa 0 — sobreescrito)')

    # 2. Project policies scaffold — skip si ya existen
    (c / 'policies' / 'project').mkdir(parents=True, exist_ok=True)
    _copy_if_missing(t / 'project-policies-readme.md',   c / 'policies' / 'project' / 'README.md')
    _copy_if_missing(t / 'project-policies-template.md', c / 'policies' / 'project' / '_TEMPLATE.md')

    # 3. Logs scaffold — skip si ya existen
    (c / 'logs').mkdir(parents=True, exist_ok=True)
    gitkeep = c / 'logs' / '.gitkeep'
    if not gitkeep.exists():
        gitkeep.touch()
    _copy_if_missing(t / 'session-log-template.md', c / 'logs' / '_TEMPLATE.md')

    print('kadabra-core: done.\n')


def main() -> None:
    project_root = Path(sys.argv[1]) if len(sys.argv) > 1 else Path.cwd()
    install(project_root)


if __name__ == '__main__':
    main()
