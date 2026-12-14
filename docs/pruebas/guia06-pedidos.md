# Pruebas del módulo Pedidos y Despachos (Guía 06 · MoBatile)

Fecha: 14/12/2026 · Proyecto: MoBatile (Comercialización de Café y Cacao · Yanatile, Cusco)

## Matriz de verificación funcional y reglas de negocio

| Caso | Acción ejecutada | Resultado esperado | RF / RN | Estado |
| :--- | :--- | :--- | :--- | :--- |
| CP01 | Administrador/Ventas: abrir `/pedidos` y pulsar «Pedidos de hoy» | Listado paginado filtrado por la fecha actual | RF13 | OK |
| CP02 | Filtrar pedidos por canal de venta (`whatsapp`, `web`, etc.) y por estado | Solo coincidencias; filtros combinables con paginación | RF13 | OK |
| CP03 | Buscar por nombre o DNI del cliente en `/pedidos` | Filtra por relación `whereHas('cliente')` correctamente | RF13 | OK |
| CP04 | Repartidor (`reparto@mobatile.com`): abrir `/pedidos` | Ve únicamente los pedidos asignados a su ruta (`scopeVisiblesPara`), sin botón `+ Nuevo pedido` | RF13, RF03 | OK |
| CP05 | Registrar pedido con formulario vacío en `/pedidos/create` | Errores de validación en español por cada campo obligatorio | RF10 | OK |
| CP06 | Registrar pedido con modalidad Cusco Local y fecha pasada | Rechazo en servidor (`fecha_hora_entrega` debe ser futura) | RN03 | OK |
| CP07 | Registrar pedido con modalidad Encomienda Nacional sin agencia o destino | Rechazo condicional (`required_if:modalidad,encomienda_nacional`) | RF10 | OK |
| CP08 | Con F12, enviar ID de un producto inactivo (`activo = false`) | «El producto no existe o está inactivo y no se puede vender» | RN04 | OK |
| CP09 | Solicitar cantidad mayor al stock disponible | «Stock insuficiente: solo hay N unidades disponibles…» (`withValidator`) | RN03 | OK |
| CP10 | Registrar un pedido válido | Ficha `/pedidos/{id}` en estado `Pendiente` y stock descontado atómicamente | RF10 | OK |
| CP11 | Avanzar estado: `Pendiente` → `Confirmado` → `En preparación` → `Enviado` → `Entregado` | Transiciones válidas según tabla `Pedido::TRANSICIONES` | RF12 | OK |
| CP12 | Intentar editar un pedido `Entregado` o `Cancelado` (`/pedidos/{id}/edit`) | Redirige a la ficha con aviso de bloqueo (`esEditable() = false`) | RN06 | OK |
| CP13 | Cancelar un pedido activo | Cambia a `Cancelado`, oculta botones y devuelve automáticamente el stock al producto | RF12, RN06 | OK |
| CP14 | Repartidor: intentar acceder a `/pedidos/{id}` de otro repartidor | Respuesta HTTP `403` mediante `PedidoPolicy` («Este pedido no está asignado a tu ruta de reparto») | RF03 | OK |
| CP15 | Repartidor: intentar abrir `/pedidos/create` | Respuesta HTTP `403` bloqueada por `RolMiddleware` | RF03 | OK |
| CP16 | Abrir `/despachos` como Administrador y filtrar por repartidor y fecha | Muestra las entregas del día con navegación `← Día anterior` / `Día siguiente →` | RF13 | OK |
| CP17 | Abrir `/despachos` como Repartidor | Muestra solo sus entregas del día sin selector de otros repartidores | RF13 | OK |