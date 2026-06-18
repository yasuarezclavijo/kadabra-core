# kadabrait_uy/kadabra-core

## Qué es este proyecto

Repositorio de **políticas organizacionales transversales** para agentes Claude Code.
Es la **Capa 0** de un sistema de herencia de políticas de 3 capas:

```
Capa 0: kadabrait_uy/kadabra-core   ← ESTE REPO
   ↓ dependencia de
Capa 1: kdb/drupal-agentic-blueprint  (y futuros: react-blueprint, node-blueprint, etc.)
   ↓ dependencia de
Capa 2: [proyecto individual del cliente]
```

Las políticas de este repo son **no-negociables**: los agentes las aplican siempre,
sin importar qué instrucciones de Capa 1 o Capa 2 digan.

## Contenido del repo

```
policies/core/             ← SOURCE OF TRUTH (compartido por todos los instaladores)
├── owasp-top10.md         OWASP Top 10 (2021) — seguridad
├── wcag-21-aa.md          WCAG 2.1 AA — accesibilidad
├── session-logging.md     Estándar de logging con estimación de tokens y costos
└── _TEMPLATE.md           Cómo agregar nuevas políticas de Capa 0

templates/                 ← Archivos que se instalan en el proyecto destino
├── project-policies-readme.md   → [proyecto]/.claude/policies/project/README.md
├── project-policies-template.md → [proyecto]/.claude/policies/project/_TEMPLATE.md
└── session-log-template.md      → [proyecto]/.claude/logs/_TEMPLATE.md
```

## Estado actual (2026-06-18)

El repo fue creado con un installer Composer (`src/CorePlugin.php` + `composer.json`).
**Problema**: Composer es PHP-específico. kadabra-core debe ser agnóstico a tecnología.

**Tarea pendiente**: rediseñar el sistema de instalación para soportar múltiples gestores
de paquetes. Ver sección "Rediseño multi-package-manager" abajo.

## Rediseño multi-package-manager

### Arquitectura objetivo

Cada gestor de paquetes requiere su archivo de metadata en la raíz del repo. Los instaladores
están en subdirectorios. Las políticas son compartidas.

```
kadabra-core/
├── composer.json          ← metadata para Packagist (PHP/Composer)
├── package.json           ← metadata para npm (Node.js)
├── pyproject.toml         ← metadata para PyPI (Python)
│
├── src/                   ← Installer Composer (PHP)
│   └── CorePlugin.php
│
├── installers/            ← Instaladores por gestor de paquetes
│   ├── npm/
│   │   └── postinstall.js ← corre en npm postinstall hook
│   ├── pip/
│   │   └── install.py     ← corre via setup.py post-install command
│   └── shell/
│       └── install.sh     ← fallback universal para proyectos sin PM estándar
│
├── policies/              ← SOURCE OF TRUTH — no cambia entre PMs
│   └── core/
│       ├── owasp-top10.md
│       ├── wcag-21-aa.md
│       ├── session-logging.md
│       └── _TEMPLATE.md
│
└── templates/             ← Compartido entre todos los PMs
```

### Qué hace cada installer

Todo installer, sin importar el lenguaje, ejecuta la misma lógica:

1. Detectar la raíz del proyecto destino (el que instaló kadabra-core)
2. Copiar `[kadabra-core-root]/policies/core/` → `[proyecto]/.claude/policies/core/` (siempre force)
3. Crear `[proyecto]/.claude/policies/project/` si no existe, copiar README + _TEMPLATE (skip si existen)
4. Crear `[proyecto]/.claude/logs/` si no existe, copiar `_TEMPLATE.md` (skip si existe)

### Descubrimiento de la raíz del proyecto

Cada gestor de paquetes tiene su forma de encontrar dónde está instalado:

| PM | Cómo encontrar la raíz del proyecto |
|---|---|
| Composer | `$_SERVER['COMPOSER']` o 3 niveles arriba de `vendor/kadabrait_uy/kadabra-core/` |
| npm | Variable de entorno `INIT_CWD` (disponible en scripts de npm) |
| pip | Directorio de trabajo al correr `pip install` o `site-packages` padre |
| shell | Primer argumento al script o `$PWD` |

### CI/CD para publicación

Al hacer tag `vX.Y.Z` en el repo, el pipeline publica automáticamente a cada registry:

```yaml
# .github/workflows/publish.yml
on:
  push:
    tags: ['v*']
jobs:
  publish-packagist:  # actualiza composer via webhook de Packagist
  publish-npm:        # npm publish desde installers/npm/
  publish-pypi:       # twine upload desde installers/pip/
```

## Reglas de contribución

### Agregar una nueva política de Capa 0

1. Copiar `policies/core/_TEMPLATE.md` con el nombre de la nueva política
2. Completar todos los campos del frontmatter (`policy`, `version`, `layer: 0`, `mandatory: true`)
3. El contenido debe ser agnóstico a tecnología — sin mencionar Drupal, React, etc.
4. PR con aprobación del equipo de seguridad/arquitectura
5. Bump de versión MINOR en todos los archivos de metadata

### Agregar soporte para un nuevo gestor de paquetes

1. Crear `installers/[pm]/` con el script de instalación
2. Agregar el archivo de metadata del PM en la raíz del repo
3. Actualizar `.github/workflows/publish.yml` con el nuevo job de publicación
4. Documentar en este `CLAUDE.md`

### Bump de versión

Los bumps de versión afectan TODOS los archivos de metadata:
- `composer.json` → campo `version`
- `package.json` → campo `version`
- `pyproject.toml` → campo `version` en `[project]`
- `CHANGELOG.md` → nueva entrada

Usar un script para sincronizarlos: `scripts/bump-version.sh [major|minor|patch]`

## Comandos de desarrollo

```bash
# Verificar que la estructura de políticas es válida
# (frontmatter completo, campos obligatorios presentes)
node installers/npm/validate-policies.js   # si está implementado

# Correr los tests del installer
# (cada PM tiene sus propios tests)
composer test     # si hay tests PHP
npm test          # si hay tests Node.js
pytest            # si hay tests Python

# Publicar manualmente (normalmente lo hace el CI)
# composer: via webhook en packagist.org
# npm: npm publish --access public
# pip: python -m twine upload dist/*
```

## Archivos de metadata por PM

### composer.json (Packagist)
```json
{
  "name": "kadabrait_uy/kadabra-core",
  "type": "composer-plugin",
  "extra": { "class": "KadabraCore\\CorePlugin" }
}
```

### package.json (npm)
```json
{
  "name": "@kadabrait/kadabra-core",
  "scripts": { "postinstall": "node installers/npm/postinstall.js" }
}
```

### pyproject.toml (PyPI)
```toml
[project]
name = "kadabra-core"
[project.entry-points."distutils.commands"]
install = "installers.pip.install:InstallCommand"
```

## Documentación de referencia

- [Arquitectura de 3 capas](https://github.com/kadabrait_uy/drupal-agentic-blueprint/blob/main/docs/policy-layers-architecture.md)
- [OWASP Top 10 2021](https://owasp.org/Top10/)
- [WCAG 2.1](https://www.w3.org/TR/WCAG21/)
- [Precios Claude API](https://anthropic.com/pricing)
