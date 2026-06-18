# kadabrait_uy/kadabra-core

Políticas organizacionales transversales para agentes Claude Code.

**Tecnología-agnóstico.** Funciona con cualquier blueprint de kadabrait_uy:
`drupal-agentic-blueprint`, y futuros blueprints de React, Node.js, Python, etc.

## Qué instala

Al agregar este paquete como dependencia, se instalan automáticamente:

```
.claude/policies/core/         ← Políticas de Capa 0 (siempre actualizadas)
├── owasp-top10.md             OWASP Top 10 (2021) — auditoría de seguridad
├── wcag-21-aa.md              WCAG 2.1 AA — auditoría de accesibilidad
├── session-logging.md         Estándar de logging de sesiones IA
└── _TEMPLATE.md               Cómo agregar nuevas políticas a Capa 0

.claude/policies/project/      ← Políticas del proyecto (Capa 2) — nunca sobreescrito
├── README.md                  Reglas de uso de Capa 2
└── _TEMPLATE.md               Plantilla para políticas de proyecto

.claude/logs/                  ← Logs de sesiones IA
└── _TEMPLATE.md               Plantilla de log con estimación de tokens y costos
```

## Instalación directa

```bash
composer require kadabrait_uy/kadabra-core
```

## Instalación como dependencia de un blueprint

Si usas `kdb/drupal-agentic-blueprint`, este paquete se instala automáticamente.
No necesitas agregarlo manualmente.

```bash
composer require kdb/drupal-agentic-blueprint
# kadabrait_uy/kadabra-core se instala como dependencia
```

## Arquitectura de 3 capas

```
Capa 0: kadabrait_uy/kadabra-core  →  políticas transversales (este repo)
   ↓
Capa 1: kdb/drupal-agentic-blueprint  →  extensiones y agentes Drupal
   ↓
Capa 2: tu proyecto  →  adiciones propias en .claude/policies/project/
```

Las políticas de Capa 0 son **no-negociables**: los agentes las aplican siempre,
incluso si una política de proyecto intenta contradecirlas.

## Agregar una política nueva a Capa 0

1. Abrir PR en este repo
2. Copiar `policies/core/_TEMPLATE.md` con el nombre de la nueva política
3. Completar todos los campos del frontmatter y el contenido
4. El PR requiere aprobación del equipo de seguridad/arquitectura
5. Hacer tag de nueva versión MINOR

## Compatibilidad

- PHP 8.2+
- Composer 2.x
- Claude Code (cualquier versión)

## Licencia

MIT — ver LICENSE.
