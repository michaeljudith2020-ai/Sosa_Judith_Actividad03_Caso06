# Caso 06 · Donaciones para una colecta

**Judith Sosa · Actividad 03 · Taller de Programación Web**

Aplicación local en PHP y MySQL. Recepción registra donaciones y consulta los ingresos y sus acumulados. Coordinación puede abrir o cerrar una campaña existente y consultar su historial.

## Instalación

1. Extrae la carpeta `Sosa_Judith_Actividad03_Caso06` en `C:\laragon\www`.
2. Inicia Apache y MySQL en Laragon. El proyecto requiere PHP 8.1 o superior, PDO con `pdo_mysql` y MySQL 8.
3. En la Terminal de Laragon ejecuta `mysql --default-character-set=utf8mb4 -h 127.0.0.1 -P 3306 -u root -p`. Si tu MySQL tiene contraseña, introdúcela cuando se solicite. Si está vacía, pulsa Enter. Cambia el puerto si tu instalación usa otro.
4. En `mysql>` ejecuta, en orden, ambos scripts. Usa los datos ficticios una sola vez en una base nueva.

   ```text
   SOURCE C:/laragon/www/Sosa_Judith_Actividad03_Caso06/sql/01-esquema.sql
   SOURCE C:/laragon/www/Sosa_Judith_Actividad03_Caso06/sql/02-datos-ficticios.sql
   SOURCE C:/laragon/www/Sosa_Judith_Actividad03_Caso06/sql/03-verificar.sql
   ```

5. En `mysql>`, escribe `exit` para regresar a CMD. En la carpeta del proyecto ejecuta `copy config\ejemplo.php config\database.php`. Si ya existe `database.php`, conserva tu copia y revisa sus datos. Adapta el usuario, puerto y contraseña a tu MySQL. El archivo local está en `.gitignore`.
6. Abre [el proyecto local](http://localhost/Sosa_Judith_Actividad03_Caso06/public/index.php). El proyecto utiliza PHP y PDO y funciona sin instalar paquetes de Composer. Se incluyen los archivos de Composer que pide la entrega.

## Cuentas ficticias

| Rol | Usuario | Contraseña de demostración |
|---|---|---|
| Recepción | `ana` | `Ana2026*` |
| Coordinación | `coordinacion` | `Coord2026*` |

## Flujo de las pruebas

- Antes de registrar, DO-05 debe estar abierta y su acumulado de Cuadernos debe ser 8.
- Como Ana, guarda 4 Cuadernos en DO-05. La confirmación muestra el nuevo ingreso y 12 Cuadernos acumulados. En la terminal, `03-verificar.sql` debe listar dos ingresos de Cuadernos, uno de 8 y otro de 4.
- Como Ana, intenta guardar 2 unidades de Ropa en DO-05. La aplicación debe rechazar la operación. El script de verificación debe mostrar los mismos ingresos, 12 Cuadernos y 0 ingresos de Ropa.
- Esta aplicación muestra todo el catálogo en el formulario de registro. RF1 indica los artículos aceptados y PHP verifica la pertenencia del artículo a la campaña al guardar.
- Después de las dos pruebas, si deseas verificar RF4, ingresa como Coordinación y cierra DO-05. El historial y los acumulados siguen visibles. Puedes volver a abrirla para habilitar otro registro.

## Estructura

- `public/` contiene el controlador y los estilos.
- `src/` contiene la conexión PDO, la autenticación y las operaciones de donación.
- `vistas/` contiene la vista de la aplicación.
- `sql/` contiene el esquema, los datos ficticios y la consulta de verificación.
- `config/ejemplo.php` sirve como plantilla local.
- `evidencias.md` contiene la bitácora para registrar los resultados de tu ejecución.

Conserva `evidencias.md` y la carpeta `capturas/` en el mismo nivel. La guía PDF describe la toma de evidencias, la creación de los commits y la entrega del ZIP y del enlace Git.
