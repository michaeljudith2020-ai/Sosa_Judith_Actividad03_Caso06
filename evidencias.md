# Evidencias · Caso 06 · Donaciones para una colecta

**Estudiante:** Judith Sosa  
**Entorno:** Windows, Laragon, PHP y MySQL  
**Fecha de ejecución:** [Completar]

Usa resultados observados en tu PC. Guarda las capturas con los nombres indicados o adapta las rutas a tus archivos. Quita las marcas de comentario de cada imagen cuando exista el archivo.

## Prueba válida · 4 Cuadernos

- **Requisitos:** RF2 y RF3.
- **Cuenta:** `ana` (Recepción).
- **Pasos:** Abrir el sistema, iniciar sesión, verificar DO-05 abierta con 8 Cuadernos, seleccionar DO-05 y Cuadernos, ingresar 4 y pulsar **Guardar ingreso**. Ejecutar `sql/03-verificar.sql` en la terminal de MySQL.
- **Resultado esperado:** La web muestra el nuevo ingreso de 4 unidades y el acumulado de 12 Cuadernos. MySQL muestra dos ingresos de Cuadernos, de 8 y 4 unidades.
- **Resultado real:** [Completar con el mensaje, el ID del ingreso y el total observado].
- **Estado posterior:** [Completar con el número de ingresos y el acumulado que muestra MySQL].
- **Commit de la versión probada:** [Pegar hash].
- **Evidencia:** `capturas/01-estado-inicial.png`, `capturas/02-ingreso-valido.png` y `capturas/03-mysql-ingreso.png`.

<!-- ![Estado inicial de DO-05 con 8 Cuadernos](capturas/01-estado-inicial.png) -->
<!-- ![Confirmación del nuevo ingreso y acumulado](capturas/02-ingreso-valido.png) -->
<!-- ![MySQL tras el ingreso válido](capturas/03-mysql-ingreso.png) -->

## Prueba de rechazo · 2 unidades de Ropa

- **Requisitos:** RF2, RF3 y RNF2.
- **Cuenta:** `ana` (Recepción).
- **Pasos:** Tras la prueba válida, seleccionar DO-05 y Ropa, ingresar 2 y pulsar **Guardar ingreso**. Ejecutar de nuevo `sql/03-verificar.sql`.
- **Resultado esperado:** La web indica que el artículo no está admitido. MySQL conserva los dos ingresos de Cuadernos y su acumulado de 12. Ropa queda con 0 ingresos.
- **Resultado real:** [Completar con el mensaje exacto y las filas o totales observados].
- **Estado posterior:** [Completar con la comparación de los datos antes y después del rechazo].
- **Commit de la versión probada:** [Pegar hash].
- **Evidencia:** `capturas/04-rechazo-ropa.png` y `capturas/05-mysql-rechazo.png`.

<!-- ![Rechazo del artículo Ropa](capturas/04-rechazo-ropa.png) -->
<!-- ![MySQL después del rechazo](capturas/05-mysql-rechazo.png) -->

## Dónde se valida la regla

- `public/index.php` verifica la sesión y el token del formulario. Interpreta la cantidad como un entero positivo y deriva la operación según el botón enviado.
- `src/Donaciones.php`, método `registrar()`, verifica el rol de Recepción, los identificadores y la cantidad. Dentro de la transacción bloquea la campaña para comprobar su estado, consulta si el artículo está aceptado y usa parámetros para insertar el ingreso y calcular el acumulado. Ante un rechazo revierte la transacción.
- `sql/01-esquema.sql` vincula el ingreso con el par campaña–artículo admitido y exige una cantidad positiva mediante `CHECK`. `sql/03-verificar.sql` permite comparar el historial y los totales después de cada prueba.

## Uso de IA

- **Sugerencia recibida:** ChatGPT propuso verificar la aceptación del artículo en PHP y comparar las consultas de MySQL después de la prueba válida y del rechazo.
- **Comprobación realizada:** [Describe lo que observaste al probar la sugerencia en tu PC].
- **Ajuste realizado:** [Indica el ajuste que hiciste o, si la revisión no requirió cambios, explica qué decisión mantuviste y qué resultado la respaldó].
