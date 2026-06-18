# Sesión IA — {{YYYY-MM-DD}}

**Proyecto**: {{nombre del proyecto}}
**Modelo**: {{claude-sonnet-4-6 / claude-opus-4-8 / otro}}
**Inicio**: {{HH:MM}} | **Fin**: {{HH:MM}} | **Duración**: {{N}} min
**Agentes usados**: {{coordinator, drupal-architect, security-reviewer, etc. o "—"}}

---

## Tareas realizadas

1. {{Descripción breve de tarea 1}}
2. {{Descripción breve de tarea 2}}
3. {{... agregar las que correspondan}}

## Archivos creados o modificados

| Acción | Archivo |
|---|---|
| Creado | `ruta/al/archivo` |
| Modificado | `ruta/al/archivo` |
| Eliminado | `ruta/al/archivo` |

## Decisiones tomadas

> Documentar solo decisiones no obvias: elecciones de arquitectura, tradeoffs, motivos de diseño.

- {{Decisión 1 y por qué se tomó}}
- {{Decisión 2 y por qué se tomó}}

---

## Estimación de uso y costo

> Si Claude Code muestra el contador de tokens, usar esos valores.
> Si no, usar las heurísticas de `.claude/policies/core/session-logging.md`.

| Concepto | Tokens (est.) |
|---|---|
| Input (contexto + mensajes del usuario) | ~{{N}} |
| Output (respuestas + código generado) | ~{{N}} |
| Cache reads (si aplica) | ~{{N}} |
| **Total** | **~{{N}}** |

### Costo estimado

| Componente | Cálculo | Subtotal |
|---|---|---|
| Input | {{N}} tokens × ${{precio}}/MTok | ${{subtotal}} |
| Output | {{N}} tokens × ${{precio}}/MTok | ${{subtotal}} |
| Cache reads | {{N}} tokens × ${{precio}}/MTok | ${{subtotal}} |
| **Total estimado** | | **${{total}} USD** |

**Categoría**: Micro (<$0.10) / Normal ($0.10-$0.50) / Significativa ($0.50-$2.00) / Mayor (>$2.00)

> Precios de referencia en `.claude/policies/core/session-logging.md`.
> Verificar precios actuales en https://anthropic.com/pricing para cálculos formales.

---

## Resultado

**Estado**: ✅ Completado / 🟡 Parcial — continúa en próxima sesión / ⛔ Bloqueado

**Próximos pasos** (si los hay):
- {{Tarea pendiente 1}}
- {{Tarea pendiente 2}}

**Notas adicionales**:
> {{Observaciones sobre eficiencia, uso del modelo, sugerencias para próximas sesiones}}
