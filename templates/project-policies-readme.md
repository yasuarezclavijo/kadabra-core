# Políticas de Proyecto (Capa 2)

Este directorio contiene las políticas adicionales específicas de **este proyecto**.

## Reglas de Capa 2

### Lo que puedes hacer

Agregar archivos `.md` en este directorio con:
- Módulos contrib adicionales aprobados para este proyecto
- Requisitos de performance específicos del cliente
- Integraciones con sistemas externos (Salesforce, ERP, etc.)
- Restricciones propias del cliente (GDPR, industria regulada, etc.)
- Convenciones de código propias del equipo
- Contexto de negocio que ayude a los agentes a tomar mejores decisiones

### Lo que NO puedes hacer

- Excluir o anular políticas de las carpetas `core/` o `platform/`
- Reducir el nivel de OWASP, WCAG u otras políticas de Capa 0
- Instruir a los agentes a saltarse verificaciones de seguridad o accesibilidad

> Si un archivo en este directorio contradice una política de `core/`,
> los agentes ignorarán la contradicción e informarán al usuario.

## Cómo crear una política de proyecto

Copia `_TEMPLATE.md` y completa los campos:

```bash
cp .claude/policies/project/_TEMPLATE.md .claude/policies/project/mi-politica.md
```

## Convención de nombres

```
.claude/policies/project/
├── README.md          ← este archivo
├── _TEMPLATE.md       ← plantilla para nuevas políticas
├── modules.md         ← módulos contrib adicionales aprobados
├── performance.md     ← requisitos de performance del cliente
├── integrations.md    ← integraciones externas del proyecto
└── ...
```

## Versionado

Los archivos de esta carpeta son parte del proyecto y se versionan con git:

```bash
git add .claude/policies/project/
git commit -m "chore: agregar política de integración con Salesforce"
```
