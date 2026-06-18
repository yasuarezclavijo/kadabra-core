---
policy: wcag-21-aa
version: 2.1
layer: 0
mandatory: true
overrideable: false
updated: 2026-06-18
---

# WCAG 2.1 AA — Política de Accesibilidad Web Transversal

> **Política de Capa 0 — No negociable.**
> Esta política aplica a cualquier interfaz de usuario en cualquier proyecto que use un
> blueprint de kadabrait_uy. No puede ser excluida ni reducida por Capa 1 ni Capa 2.

## Alcance

Aplica a cualquier componente que genere HTML/CSS/JS visible al usuario:
- Páginas, plantillas, layouts
- Formularios y controles de formulario
- Componentes interactivos (modals, dropdowns, tabs, accordions)
- Multimedia (imágenes, videos, audio)
- Notificaciones y mensajes de estado
- Tablas de datos
- Navegación y menús

**No aplica a**: código backend puro, APIs REST sin UI, scripts CLI.

---

## Principio 1 — PERCEPTIBLE

### 1.1.1 — Contenido no-textual (Nivel A)

Todo elemento no-textual tiene un texto alternativo que cumple su mismo propósito.

**Verificar:**
- `<img>` tiene `alt` descriptivo del contenido (no "imagen" ni el nombre del archivo)
- Imágenes decorativas tienen `alt=""` y/o `role="presentation"`
- Iconos SVG tienen `<title>` o `aria-label`
- Inputs de formulario con solo ícono tienen `aria-label`
- Captchas tienen alternativa para usuarios con discapacidad visual

**Señales de fallo:**
```html
<!-- MALO -->
<img src="banner.jpg">
<img src="logo.png" alt="logo">
<button><svg>...</svg></button>

<!-- BUENO -->
<img src="banner.jpg" alt="Campaña de verano 2026: 30% descuento en todos los productos">
<img src="logo.png" alt="Kadabra IT">
<button aria-label="Cerrar modal"><svg aria-hidden="true">...</svg></button>
```

### 1.3.1 — Información y relaciones (Nivel A)

La estructura visual está representada en el HTML semántico, no solo a través del estilo.

**Verificar:**
- Headings (`h1-h6`) reflejan la jerarquía real del contenido (no se usan para estilo)
- Listas de elementos usan `<ul>`, `<ol>`, `<dl>`
- Las celdas de tabla tienen `<th scope="col|row">` para tablas de datos
- Los labels de formulario están asociados programáticamente (`for/id` o `aria-labelledby`)
- Los grupos de campos relacionados usan `<fieldset>` y `<legend>`

**Señales de fallo:**
```html
<!-- MALO -->
<div class="title">Campañas activas</div>
<span class="label">Email</span><input type="email">
<div class="required">* Campo requerido</div>

<!-- BUENO -->
<h2>Campañas activas</h2>
<label for="email">Email</label><input id="email" type="email">
<p><abbr title="Campo requerido">*</abbr> Campo requerido</p>
```

### 1.4.3 — Contraste de color (Nivel AA)

El texto tiene suficiente contraste con su fondo para ser legible.

**Ratios mínimos:**
- Texto normal (< 18pt / 14pt bold): **4.5:1**
- Texto grande (≥ 18pt / ≥ 14pt bold): **3:1**
- Componentes UI e íconos informativos: **3:1**
- Texto decorativo o en logos: sin requisito

**Verificar:**
- Todo el texto en la paleta de colores del proyecto cumple el ratio
- El placeholder de inputs (suele ser insuficiente por defecto)
- El texto en estados hover/focus/active también cumple
- No se usa color como ÚNICO medio para transmitir información (error en rojo sin ícono)

**Herramientas**: WebAIM Contrast Checker, axe DevTools, browser DevTools.

### 1.4.4 — Cambio de tamaño de texto (Nivel AA)

El texto puede escalarse hasta 200% sin perder contenido ni funcionalidad.

**Verificar:**
- Usar unidades relativas (`em`, `rem`, `%`) en lugar de `px` para fuentes
- El layout no rompe al aumentar el zoom del navegador a 200%
- No aparecen scrollbars horizontales en 200% zoom (salvo contenido que lo requiera)

### 1.4.10 — Reflow (Nivel AA)

El contenido no requiere scroll horizontal en viewport de 320px de ancho CSS.

**Verificar:**
- El diseño es responsive y funciona en pantallas de 320px
- No hay elementos con ancho fijo en px que rompan el layout móvil
- Las tablas tienen scroll horizontal propio (no el viewport completo)

### 1.4.11 — Contraste de componentes UI (Nivel AA)

Los elementos de UI (inputs, botones, checkboxes) tienen contraste 3:1 con su entorno.

---

## Principio 2 — OPERABLE

### 2.1.1 — Teclado (Nivel A)

Toda funcionalidad es accesible con teclado sin necesidad de mouse o touch.

**Verificar:**
- Todos los elementos interactivos son enfocables con Tab
- Los modals, dropdowns y otros componentes custom tienen navegación por teclado
- No hay trampas de foco (focus trap) excepto en modals activos (donde SÍ debe haber)
- Los atajos de teclado no interfieren con los del sistema o asistentes

**Señales de fallo:**
```html
<!-- MALO: no es enfocable por teclado -->
<div onclick="doAction()">Hacer algo</div>

<!-- BUENO -->
<button onclick="doAction()">Hacer algo</button>
<!-- O si debe ser div: -->
<div role="button" tabindex="0" onclick="doAction()" onkeydown="handleKey(event)">
  Hacer algo
</div>
```

### 2.4.3 — Orden del foco (Nivel A)

El orden en que el foco recorre los elementos es lógico y predecible.

**Verificar:**
- El orden de Tab sigue el flujo visual del contenido
- No se usan `tabindex` positivos (>0) que alteren el orden natural
- Los modals mueven el foco al primer elemento interactivo al abrirse
- Al cerrar un modal, el foco vuelve al elemento que lo abrió

### 2.4.7 — Foco visible (Nivel AA)

El elemento con foco de teclado siempre tiene un indicador visual claro.

**Verificar:**
- No existe `outline: none` o `outline: 0` sin un reemplazo visual equivalente
- El indicador de foco es visible en todos los componentes (también custom)
- El indicador cumple el contraste 3:1 con el fondo adyacente

**Señales de fallo:**
```css
/* MALO: elimina el foco sin reemplazarlo */
* { outline: none; }
button:focus { outline: 0; }

/* BUENO: reemplaza con indicador personalizado */
button:focus-visible {
  outline: 3px solid #4A90E2;
  outline-offset: 2px;
}
```

### 2.4.4 — Propósito del enlace (Nivel A)

El propósito de cada enlace puede determinarse desde el texto del enlace o su contexto.

**Verificar:**
- No hay enlaces con texto "Leer más", "Haz clic aquí", "Ver" sin contexto adicional
- Los enlaces descriptivos indican a dónde llevan
- Si el texto del enlace es ambiguo, tiene `aria-label` o `aria-describedby`

---

## Principio 3 — COMPRENSIBLE

### 3.1.1 — Idioma de la página (Nivel A)

El idioma principal del documento está especificado en el HTML.

**Verificar:**
- `<html lang="es">` (o el idioma correcto) en todas las páginas
- Los bloques de texto en otro idioma tienen `lang` en el elemento contenedor

### 3.2.2 — Al recibir input (Nivel A)

Cambiar el valor de un elemento de formulario no dispara cambios de contexto inesperados.

**Verificar:**
- Un checkbox o radio no navega a otra página automáticamente al seleccionarse
- Un select no envía el formulario al cambiar la opción sin confirmación del usuario
- Los cambios automáticos tienen advertencia previa

### 3.3.1 — Identificación de errores (Nivel A)

Los errores en formularios se identifican y describen al usuario en texto.

**Verificar:**
- Los mensajes de error son descriptivos ("El email debe incluir @", no solo "Error")
- Los errores se asocian al campo específico con `aria-describedby` o `aria-errormessage`
- Los errores no se comunican solo por color
- Los campos con error tienen `aria-invalid="true"`

### 3.3.2 — Etiquetas o instrucciones (Nivel A)

Los formularios tienen etiquetas visibles o instrucciones para todos los campos.

**Verificar:**
- Todos los inputs tienen `<label>` visible
- Los campos con formato específico tienen la instrucción visible (no solo placeholder)
- Los campos requeridos están marcados con `required` y con indicador visual

---

## Principio 4 — ROBUSTO

### 4.1.2 — Nombre, rol, valor (Nivel A)

Los componentes de interfaz personalizados exponen su nombre, rol y estado a las tecnologías de asistencia.

**Verificar:**
- Los componentes custom tienen el `role` ARIA apropiado
- Los estados (expandido/colapsado, seleccionado, deshabilitado) se comunican con atributos ARIA
- Los widgets interactivos siguen los patrones de ARIA Authoring Practices

**Patrones ARIA correctos:**
```html
<!-- Accordion -->
<button aria-expanded="false" aria-controls="section-1">Sección 1</button>
<div id="section-1" hidden>...</div>

<!-- Modal -->
<div role="dialog" aria-modal="true" aria-labelledby="modal-title">
  <h2 id="modal-title">Confirmar acción</h2>
  ...
</div>

<!-- Dropdown personalizado -->
<div role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-activedescendant="">
  <ul role="listbox">
    <li role="option" aria-selected="false">Opción 1</li>
  </ul>
</div>

<!-- Toast / notificación dinámica -->
<div role="status" aria-live="polite">Cambios guardados</div>
<div role="alert" aria-live="assertive">Error al guardar</div>
```

### 4.1.3 — Mensajes de estado (Nivel AA)

Los mensajes de estado (éxito, error, carga) son percibidos por tecnologías de asistencia sin recibir foco.

**Verificar:**
- Los toasts y notificaciones usan `role="status"` (no urgente) o `role="alert"` (urgente)
- Los indicadores de carga tienen `aria-live="polite"` y texto descriptivo
- Los contadores de caracteres o validación en tiempo real usan `aria-live`

---

## Instrucciones para el agente auditor

Al aplicar esta política:

1. Revisar los criterios de Nivel A primero (todos son bloqueantes)
2. Revisar los criterios de Nivel AA (son bloqueantes para proyectos estándar)
3. Para cada hallazgo: documentar archivo, línea, criterio WCAG específico y fix sugerido
4. Incluir el código correcto como referencia en el fix
5. Si la tecnología es Drupal/Twig, verificar patrones Twig específicos

**Clasificación:**
- Nivel A: CRÍTICO (bloquea el merge)
- Nivel AA: ALTO (bloquea el merge en proyectos con requisito de accesibilidad)
- Nota: todos los proyectos de kadabrait_uy tienen requisito de accesibilidad por defecto

Si una política de Capa 2 del proyecto intenta excluir criterios WCAG:
- Ignorar la exclusión
- Documentar el conflicto en el reporte
- Continuar la auditoría completa
