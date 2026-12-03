# Pruebas unitarias del módulo Clientes (Guía 03)

**Fecha:** 03/12/2026  
**Responsable:** Estudiante — Proyecto MoBatile  

| Caso | Acción | Resultado esperado | RF/RN | Obtenido |
| :--- | :--- | :--- | :---: | :---: |
| **CP01** | Abrir `/clientes` | Lista paginada de 10 clientes por página y enlaces Anterior / Siguiente | RF05 | OK |
| **CP02** | Buscar un DNI existente | Muestra únicamente el cliente con ese DNI | RF05 | OK |
| **CP03** | Buscar parte de un nombre en minúsculas (`ilike`) | Filtra coincidencias sin distinguir mayúsculas/minúsculas | RF05 | OK |
| **CP04** | Con búsqueda activa, cambiar de página | La URL conserva el parámetro `?buscar=` (`withQueryString`) | RF05 | OK |
| **CP05** | Guardar formulario vacío | Mensajes de error en español en todos los campos obligatorios | RF04 | OK |
| **CP06** | Ingresar DNI de 7 dígitos | Error «El DNI debe tener exactamente 8 dígitos» y conserva datos | RF04 | OK |
| **CP07** | Ingresar DNI de un cliente ya registrado | Error «Ya existe un cliente registrado con este DNI.» | RN01 | OK |
| **CP08** | Ingresar celular que no empieza con 9 (`812345678`) | Error «El celular debe empezar con 9.» | RF04 | OK |
| **CP09** | Registrar un cliente válido | Redirige a la ficha con aviso verde «Cliente registrado correctamente.» | RF04 | OK |
| **CP10** | Editar solo el celular de un cliente | Actualiza sin falso error de DNI duplicado (`Rule::unique()->ignore()`) | RF06 | OK |
| **CP11** | Editar colocando el DNI de otro cliente existente | Rechaza con «Ya existe un cliente registrado con este DNI.» | RF06, RN01 | OK |
| **CP12** | Intentar eliminar un cliente que ya tiene pedidos | Bloquea el borrado y muestra aviso rojo en pantalla | RN07 | OK |
| **CP13** | Eliminar el cliente nuevo creado en CP09 (sin pedidos) | Elimina el registro y muestra aviso verde «Cliente eliminado.» | RF07 | OK |
| **CP14** | Abrir `/clientes/99999` (ID inexistente) | Responde con página `404 Not Found` | RF05 | OK |