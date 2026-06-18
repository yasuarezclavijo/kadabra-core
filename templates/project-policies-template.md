---
policy: {{nombre-kebab-case}}
version: {{1.0}}
layer: 2
mandatory: true
project: {{nombre-del-proyecto}}
updated: {{YYYY-MM-DD}}
---

# {{Nombre de la política}} — {{Nombre del proyecto}}

## Contexto del proyecto

> {{Breve descripción del por qué esta política existe para este proyecto específico.
> Ejemplo: "El cliente opera en el sector financiero y tiene auditorías anuales de SOC 2."}}

---

## {{Área 1 — ej. Módulos adicionales aprobados}}

{{Descripción libre. Agregar tanto contexto como sea útil para los agentes.}}

### Módulos aprobados (ejemplo de sección)

Además de los módulos de la lista base del blueprint:
- `drupal/module`: ^1.0 — {{motivo de aprobación}}

### Restricciones específicas (ejemplo de sección)

{{Listar restricciones propias del cliente/proyecto}}

---

## {{Área 2 — ej. Integraciones externas}}

{{...}}

---

## Contactos de referencia

> Opcional. Útil para que los agentes sepan a quién escalar dudas.

| Rol | Nombre | Contacto |
|---|---|---|
| Arquitecto del proyecto | {{Nombre}} | {{email/slack}} |
| DPO / Seguridad | {{Nombre}} | {{email/slack}} |
| Cliente técnico | {{Nombre}} | {{email/slack}} |
