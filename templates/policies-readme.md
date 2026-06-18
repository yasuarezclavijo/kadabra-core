---
managed-by: kadabrait_uy/kadabra-core
layer: 0
overrideable: false
---

# Sistema de políticas de agentes — 3 capas

**Los agentes leen este directorio antes de ejecutar cualquier tarea.**

```
.claude/policies/
├── core/        ← Capa 0: estándares transversales (OWASP, WCAG, logging)
├── platform/    ← Capa 1: extensiones de plataforma (Drupal, React, etc.) — si aplica
└── project/     ← Capa 2: políticas propias del proyecto
```

## Reglas de precedencia

1. **`core/` gana siempre.** Sus políticas son no-negociables. Si una instrucción de `platform/`
   o `project/` contradice algo de `core/`, el agente ignora la contradicción e informa el conflicto.

2. **`platform/` es obligatorio pero extensible.** El proyecto puede agregar contexto en `project/`
   pero no puede reducir ni excluir lo que define `platform/`.

3. **`project/` es del equipo del proyecto.** Aquí van módulos aprobados, restricciones del cliente,
   integraciones externas, contexto de negocio. Ver `project/README.md` para las reglas de uso.

## Flujo de trabajo del agente

Antes de ejecutar cualquier tarea:

1. Leer `core/` — aplicar OWASP, WCAG y logging como restricciones base
2. Leer `platform/` si existe — aplicar extensiones de plataforma
3. Leer `project/` si existe — incorporar contexto del proyecto
4. Si hay conflicto entre capas: la capa inferior (número menor) tiene precedencia

> Este archivo es gestionado por `kadabrait_uy/kadabra-core`.
> No editar — se sobreescribe en cada actualización del paquete.
