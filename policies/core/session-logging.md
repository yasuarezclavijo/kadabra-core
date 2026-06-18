---
policy: session-logging
version: 1.0
layer: 0
mandatory: true
overrideable: false
updated: 2026-06-18
---

# Logging de Sesiones IA — Política Transversal

> **Política de Capa 0 — No negociable.**
> Toda sesión de trabajo con agentes Claude Code debe registrarse en `.claude/logs/`
> para trazabilidad, control de costos y mejora continua del equipo.

## Propósito

El logging de sesiones permite:
- **Control de costos**: estimar el gasto real en tokens por proyecto y equipo
- **Trazabilidad**: saber qué tareas se delegaron a la IA y con qué resultado
- **Aprendizaje**: identificar patrones de uso eficiente e ineficiente
- **Auditoría**: evidencia de qué decisiones técnicas pasaron por revisión de IA

## Cuándo crear un log de sesión

Crear una entrada de log al **finalizar** cualquier sesión que incluya al menos una de:
- Creación o modificación de código de producción
- Decisión de arquitectura o diseño
- Auditoría de seguridad o accesibilidad
- Configuración de infraestructura o CI/CD
- Sesión de más de 10 minutos de duración

## Dónde guardar los logs

```
[proyecto-raíz]/.claude/logs/
└── YYYY-MM-DD-HH-MM-<slug>.md
```

Ejemplo: `.claude/logs/2026-06-18-14-30-crear-modulo-campanas.md`

## Formato de log de sesión

Ver la plantilla en `.claude/logs/_TEMPLATE.md`.

---

## Estimación de tokens y costos

### Precios de referencia (Claude API, USD)

> **Nota**: Los precios cambian. Verificar en https://anthropic.com/pricing
> antes de usar estas cifras para presupuestos formales.

| Modelo | Input ($/MTok) | Output ($/MTok) | Cache write ($/MTok) | Cache read ($/MTok) |
|---|---|---|---|---|
| claude-sonnet-4-6 | $3.00 | $15.00 | $3.75 | $0.30 |
| claude-haiku-4-5 | $0.80 | $4.00 | $1.00 | $0.08 |
| claude-opus-4-8 | $15.00 | $75.00 | $18.75 | $1.50 |

*MTok = 1 millón de tokens*

### Cómo estimar tokens

Cuando Claude Code muestra el uso de tokens en la sesión, usar esos valores directamente.
Si no están disponibles, usar estas heurísticas:

| Concepto | Estimación |
|---|---|
| 1 token | ~4 caracteres en inglés / ~3 caracteres en español |
| Mensaje corto del usuario | 50-200 tokens |
| Mensaje largo con contexto | 500-2,000 tokens |
| Un archivo de código (100 líneas) | ~800-1,500 tokens |
| Respuesta de código de un agente | 1,000-5,000 tokens |
| CLAUDE.md completo | ~1,500-3,000 tokens |
| Sesión típica de feature nueva | 30,000-80,000 tokens totales |
| Sesión de bug fix sencillo | 5,000-20,000 tokens totales |

### Ejemplo de cálculo

Sesión de 45 min, implementar módulo Drupal desde cero con tests:

```
Input:  50,000 tokens × ($3.00 / 1,000,000) = $0.15
Output: 15,000 tokens × ($15.00 / 1,000,000) = $0.225
Total estimado: $0.375 USD
```

### Categorías de costo por sesión

| Categoría | Rango típico | Ejemplos |
|---|---|---|
| Micro | < $0.10 | Pregunta rápida, fix de typo, explicación de código |
| Normal | $0.10 - $0.50 | Feature pequeña, bug fix, code review |
| Significativa | $0.50 - $2.00 | Feature compleja, módulo completo, arquitectura |
| Mayor | > $2.00 | Sistema complejo, auditoría extensa, refactor grande |

---

## Instrucciones para el agente

Al finalizar una sesión de trabajo, crear el log automáticamente:

1. Usar `.claude/logs/_TEMPLATE.md` como base
2. Completar todas las secciones con la información de la sesión actual
3. Estimar tokens basándose en el contador de Claude Code (si visible) o las heurísticas
4. Calcular el costo estimado con la tabla de precios vigente
5. Guardar en `.claude/logs/YYYY-MM-DD-HH-MM-<slug>.md`
6. El slug debe ser descriptivo de la tarea principal (kebab-case, máx. 5 palabras)

**Si el usuario dice "cierra la sesión" o "termina por hoy"**: crear el log antes de responder.
**Al final de cualquier tarea completada**: ofrecer crear el log si la sesión fue significativa.
