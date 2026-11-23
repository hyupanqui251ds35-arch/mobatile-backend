1. Título del Proyecto
Sistema Backend de Gestión de Pedidos, Inventario y Logística Dual para la Comercialización Artesanal de Café y Cacao "MoBatile"
2. Problema
El emprendimiento cusqueño MoBatile, dedicado a la producción y venta artesanal de café de especialidad y derivados de cacao provenientes de Yanatile (Cusco), gestiona actualmente su flujo comercial a través de múltiples canales digitales (WhatsApp, TikTok y catálogo web) con un equipo operativo reducido de 2 a 3 personas. Al no contar con un sistema centralizado de gestión interna, el registro de ventas, el control de stock por presentación y la coordinación de entregas dependen de anotaciones manuales y mensajes dispersos.
Esta falta de centralización genera riesgos de sobreventa de presentaciones agotadas, pérdida de trazabilidad sobre clientes recurrentes (dificultando el control de promociones por segunda compra) y desorden operativo al gestionar su logística dual: coordinar entregas presenciales en puntos de encuentro dentro de la ciudad del Cusco frente a despachos nacionales mediante agencias de encomiendas, donde cada envío exige validación de DNI y seguimiento de guía.
3. Objetivos
Objetivo General
Desarrollar el núcleo backend en Laravel y PostgreSQL para centralizar el registro de pedidos multicanal, el control de inventario por presentación y la trazabilidad de despachos locales y nacionales del negocio artesanal MoBatile.
Objetivos Específicos
Diseñar e implementar una base de datos relacional normalizada en PostgreSQL que integre clientes, catálogo de productos, pedidos, detalles de venta y despachos.
Garantizar la integridad de los datos trasladando las reglas críticas del negocio directamente a restricciones del motor de base de datos y modelos Eloquent.
Controlar el inventario y ciclo de vida de cada venta desde su recepción por canales digitales hasta su entrega en Cusco o envío por encomienda.
Implementar un entorno de datos de prueba mediante Factories y Seeders realistas para validar el comportamiento del sistema y las restricciones relacionales.
4. Actores (Roles del Sistema)
Administrador (Gestión General): Tiene control total del sistema; administra el catálogo de productos, precios, stock disponible, usuarios del equipo y supervisa el estado general de ventas y entregas.
Operador de Ventas (Atención al Cliente): Registra y consulta clientes, ingresa los pedidos captados por WhatsApp, TikTok o web, aplica descuentos vigentes y verifica disponibilidad de productos.
Encargado de Despacho / Repartidor (Logística): Consulta los pedidos listos para entrega, actualiza el estado de los despachos presenciales en puntos de encuentro en Cusco o registra la agencia y código de seguimiento en envíos nacionales.
(Nota: Dado que el negocio opera con 2 a 3 integrantes, un mismo usuario puede asumir funciones de ventas y reparto, pero mantener los roles separados en el backend prepara la arquitectura para escalar a proyecto integrador).
5. Requerimientos Funcionales
RF01 – Gestión de usuarios y roles: Registrar a los integrantes del equipo asignándoles un rol operativo (administrador, ventas, repartidor).
RF02 – Gestión de clientes: Registrar y buscar clientes mediante su DNI único, teléfono de contacto (WhatsApp) y ciudad de destino.
RF03 – Gestión de catálogo e inventario: Administrar las presentaciones de café, cacao y packs (código SKU, categoría, presentación, precio unitario, stock y estado activo/inactivo).
RF04 – Registro de pedidos multicanal: Crear pedidos asociando un cliente, el usuario que atiende, el canal de origen (whatsapp, tiktok, web), el descuento aplicado y uno o más productos con sus respectivas cantidades.
RF05 – Control de estados del pedido: Gestionar la transición de estados de cada venta (pendiente, preparado, en_entrega, entregado, cancelado).
RF06 – Gestión de despachos con logística dual: Registrar el despacho vinculado a un pedido diferenciando entre modalidad local (punto_encuentro en Cusco, fecha/hora acordada y repartidor asignado) y modalidad nacional (encomienda, agencia de transporte, departamento/provincia de destino y código de seguimiento).
RF07 – Consulta de historial y trazabilidad: Consultar los pedidos realizados por un cliente específico y el detalle de productos vendidos en cada orden.
6. Reglas de Negocio
Estas reglas están formuladas para aplicarse directamente como restricciones en PostgreSQL y validaciones en Eloquent cuando pasemos a las guías técnicas:
RN01 – Unicidad de identificación del cliente: Todo cliente debe registrarse con un DNI de 8 dígitos único en el sistema (UNIQUE), indispensable para evitar registros duplicados y emitir envíos por encomienda.
RN02 – Unicidad de código de producto (SKU): Cada presentación comercializable debe contar con un código interno único (UNIQUE) que la identifique sin ambigüedades.
RN03 – Integridad de inventario (Stock no negativo): No se permite registrar ventas cuya cantidad supere el stock disponible; el inventario de un producto nunca puede ser menor a cero (stock >= 0).
RN04 – Disponibilidad de catálogo: Un producto marcado como inactivo o agotado (activo = false) no puede incluirse en nuevos pedidos, pero mantiene su registro histórico en ventas anteriores.
RN05 – Despacho único por pedido: Cada pedido admite como máximo un registro de despacho asociado (relación estricta 1:1 garantizada mediante clave única en pedido_id).
RN06 – Consistencia de modalidad de entrega: Si el despacho es de tipo punto_encuentro, debe registrarse el lugar acordado en Cusco y el integrante responsable; si es encomienda, es obligatorio especificar la agencia y ciudad de destino.
RN07 – Protección de historial comercial: No se permite eliminar clientes que tengan pedidos registrados ni productos que ya formen parte de un detalle de venta (restrictOnDelete).
RN08 – Dominio cerrado de estados y canales: El estado del pedido, el canal de venta y la modalidad de despacho solo aceptan valores predefinidos por el sistema (restricciones enum / CHECK).

erDiagram
    USERS ||--o{ PEDIDOS : registra
    USERS ||--o{ DESPACHOS : reparte
    CLIENTES ||--o{ PEDIDOS : realiza
    PEDIDOS ||--|{ DETALLE_PEDIDOS : contiene
    PRODUCTOS ||--o{ DETALLE_PEDIDOS : incluye
    PEDIDOS ||--|| DESPACHOS : tiene

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum rol "administrador, ventas, repartidor"
    }

    CLIENTES {
        bigint id PK
        char dni UK "8 digitos"
        string nombres
        string telefono
        string ciudad
    }

    PRODUCTOS {
        bigint id PK
        string codigo UK "SKU"
        string nombre
        enum categoria "cafe, cacao, pack"
        string presentacion
        decimal precio
        int stock
        boolean activo
    }

    PEDIDOS {
        bigint id PK
        bigint cliente_id FK
        bigint user_id FK
        enum canal_venta "whatsapp, tiktok, web"
        decimal descuento
        decimal total
        enum estado "pendiente, preparado, en_entrega, entregado, cancelado"
    }

    DETALLE_PEDIDOS {
        bigint id PK
        bigint pedido_id FK
        bigint producto_id FK
        int cantidad
        decimal precio_unitario
        decimal subtotal
    }

    DESPACHOS {
        bigint id PK
        bigint pedido_id FK, UK
        bigint repartidor_id FK "nullable"
        enum modalidad "punto_encuentro, encomienda"
        string punto_encuentro "nullable"
        datetime fecha_hora_entrega "nullable"
        string agencia "nullable"
        string destino "nullable"
        string codigo_seguimiento "nullable"
        enum estado_envio "por_despachar, en_ruta, entregado"
    }