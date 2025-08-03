👨‍💻 Autor
Carlos Gonell – Proyecto de Programación Web (ITLA)

#  La Rubia – Sistema de Facturación Local

Este proyecto es una aplicación web desarrollada en **PHP + MySQL**, diseñada para ayudar a negocios locales a registrar ventas diarias de forma rápida, organizada y con generación de recibos automáticos.

---

##  ¿Qué hace esta aplicación?

- Permite **registrar facturas** fácilmente con fecha, cliente, artículos vendidos y comentario.
- Calcula **automáticamente los totales** por artículo y por factura.
- Imprime recibos con un número único tipo `REC-001`.
- Muestra un **reporte diario** con cantidad de facturas emitidas y total generado.
- Permite ver, editar y eliminar facturas.
- Incluye un **login seguro** con sesión protegida.

---

##  Acceso por defecto

- **Usuario:** `demo`  
- **Contraseña:** `tareafacil25`

> Estos datos están insertados automáticamente en la base de datos.

---

##  Tecnologías usadas

- PHP (puro)
- MySQL (mediante Workbench)
- HTML + CSS
- Servidor local (PHP embebido o XAMPP)

---

##  Estructura principal del sistema

```bash
📁 tarea8
├── index.php               # Login
├── dashboard.php           # Menú principal
├── registrar_factura.php   # Crear nueva factura
├── ver_facturas.php        # Ver todas las facturas
├── editar_factura.php      # Editar comentario de factura
├── eliminar_factura.php    # Eliminar factura
├── reporte_diario.php      # Reporte de facturación por fecha
├── imprimir_recibo.php     # Vista imprimible del recibo
├── logout.php              # Cerrar sesión
│
├── includes/
│   ├── conexion.php        # Conexión MySQL
│   └── auth.php            # Validación de sesión
│
├── css/
│   └── estilos.css         # Estilo visual moderno
│
└── sql/
    └── la_rubia.sql        # Script para crear la base de datos



Cómo ejecutarlo
Ejecuta el script sql/la_rubia.sql en tu MySQL Workbench.

Abre el proyecto con PHP embebido o XAMPP.

Entra a http://localhost:8000 o similar.

Inicia sesión con las credenciales por defecto.

¡Listo para usar!