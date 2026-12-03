# Pruebas unitarias del módulo Productos (Guía 04)

**Fecha:** 03/12/2026  
**Responsable:** Estudiante — Proyecto MoBatile  

| Caso | Acción | Resultado esperado | RF/RN | Obtenido |
| :--- | :--- | :--- | :---: | :---: |
| **CP01** | Abrir `/productos` | Muestra los 6 productos activos con etiqueta verde `<x-estado />` y conteo de ventas | RF03 | OK |
| **CP02** | Cambiar filtro de estado a `Inactivos` y luego `Todos` | Muestra 1 producto inactivo (etiqueta roja) / 7 productos en total | RN04 | OK |
| **CP03** | Combinar filtro `Categoría: Café` + búsqueda en texto | Filtra únicamente presentaciones de café que coincidan (condiciones agrupadas) | RF03 | OK |
| **CP04** | Guardar formulario vacío | Mensajes de error en español bajo cada campo obligatorio | RF03 | OK |
| **CP05** | Registrar producto con código SKU ya existente (`CAF-GEI-250`) | Error «Este código SKU ya está registrado.» | RN02 | OK |
| **CP06** | Ingresar stock negativo (`-5`) | Error «El stock no puede ser negativo (RN03).» | RN03 | OK |
| **CP07** | Manipular `<select>` desde DevTools (F12) con categoría inválida | Rechaza con «Seleccione una categoría válida de la lista.» (`Rule::in`) | RF03 | OK |
| **CP08** | Registrar presentación válida en catálogo | Redirige a la ficha con aviso verde «Producto registrado correctamente en el catálogo.» | RF03 | OK |
| **CP09** | Editar solo el precio de un producto | Actualiza sin falso duplicado de SKU (`Rule::unique()->ignore()`) | RF03 | OK |
| **CP10** | Editar colocando el SKU de otro producto existente | Rechaza con «Este código SKU ya está registrado.» | RN02 | OK |
| **CP11** | Pulsar **Desactivar** en la ficha de un producto activo | Cambia estado a Inactivo (rojo) y muestra aviso de baja lógica (`RN04`) | RN04 | OK |
| **CP12** | Pulsar **Activar** en un producto inactivo | Restaura estado a Activo (verde) con aviso de confirmación | RN04 | OK |
| **CP13** | Ejecutar `php artisan route:list --path=productos` | Muestra 7 rutas sin ninguna ruta `DELETE` (baja lógica obligatoria) | RN04 | OK |