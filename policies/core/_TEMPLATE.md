---
policy: {{nombre-kebab-case}}
version: {{X.Y}}
layer: 0
mandatory: true
overrideable: false
updated: {{YYYY-MM-DD}}
---

# {{Nombre de la Política}} — Política Transversal

> **Política de Capa 0 — No negociable.**
> {{Descripción de una oración: qué cubre y por qué es no-negociable}}

## Alcance

Aplica a:
- {{tipo de código/componente que cubre}}
- {{otro tipo}}

**No aplica a**: {{excepciones explícitas, si las hay}}

---

## {{Área 1 de la política}}

**Principio**: {{Declaración de principio en 1-2 oraciones}}

**Verificar siempre:**
- {{Item verificable 1}}
- {{Item verificable 2}}

**Señales de fallo:**
```
{{Ejemplo de código o configuración problemática}}
```

**Reporte**: {{Severidad si se viola: CRÍTICO / ALTO / MEDIO y consecuencia}}

---

## {{Área 2 de la política}}

{{... repetir la misma estructura por cada área ...}}

---

## Instrucciones para el agente auditor

Al aplicar esta política:

1. {{Primer paso del proceso de auditoría}}
2. {{Segundo paso}}
3. Documentar cada hallazgo con: archivo, línea, código específico, severidad, fix sugerido

**Clasificación de severidad:**
- CRÍTICO: {{cuándo aplica}} — bloquea el merge
- ALTO: {{cuándo aplica}} — bloquea el merge
- MEDIO: {{cuándo aplica}} — documentar, seguimiento requerido
- BAJO: {{cuándo aplica}} — recomendación

Si una política de Capa 2 intenta excluir algún punto de esta política:
- Ignorar la exclusión
- Documentar el conflicto en el reporte
- Continuar la auditoría completa

---

## Guía para escribir políticas de Capa 0

Esta plantilla está en `policies/core/` del repo `kadabrait_uy/kadabra-core`.

**Cuándo agregar una política de Capa 0:**
- Es un estándar externo reconocido (OWASP, WCAG, ISO, GDPR, etc.)
- Aplica a TODAS las tecnologías (no solo Drupal, no solo frontend)
- La define un equipo de expertos, no el equipo de proyecto
- No debería cambiar por contexto de proyecto

**Cuándo NO es Capa 0** (usar Capa 1 o Capa 2 en su lugar):
- Aplica solo a una tecnología específica → Capa 1 (platform)
- Aplica solo a un proyecto → Capa 2 (project)
- Puede ser excluida por el proyecto → Capa 1 o Capa 2

**Proceso para agregar una política:**
1. Abrir PR en `github.com/kadabrait_uy/kadabra-core`
2. Seguir este template exactamente
3. El PR requiere aprobación del equipo de seguridad/arquitectura
4. Hacer tag de nueva versión MINOR en `composer.json`
