# Evidencias · Caso 06 · Donaciones para una colecta

**Estudiante:** Judith Sosa  
**Entorno:** Windows, Laragon, PHP y MySQL  
**Fecha de ejecución:** 9 de diciembre de 2026

Pruebas ejecutadas desde el navegador y verificadas en MySQL con `sql/03-verificar.sql`.

## Prueba válida · 4 Cuadernos

- **Requisitos:** RF2 y RF3.
- **Cuenta:** `ana` (Recepción).
- **Pasos:** Abrir el sistema, iniciar sesión, verificar DO-05 abierta con 8 Cuadernos, seleccionar DO-05 y Cuadernos, ingresar 4 y pulsar **Guardar ingreso**. Ejecutar `sql/03-verificar.sql` en la terminal de MySQL.
- **Resultado esperado:** La web muestra el nuevo ingreso de 4 unidades y el acumulado de 12 Cuadernos. MySQL muestra dos ingresos de Cuadernos, de 8 y 4 unidades.
- **Resultado real:** La aplicación mostró «Ingreso guardado.» para el ingreso **#2** de **4 cuadernos** en DO-05. El acumulado pasó de **8 a 12 cuadernos**..
- **Estado posterior:** MySQL mostró dos ingresos de Cuadernos, de 8 y 4 unidades, con un acumulado de 12..
- **Commit de la versión probada:** `d1cb90b`..
- **Evidencia:** `capturas/01-estado-inicial.png`, `capturas/02-ingreso-valido.png` y `capturas/04-mysql-comparacion.png`.

![Estado inicial de DO-05 con 8 Cuadernos](capturas/01-estado-inicial.png)
![Confirmación del nuevo ingreso y acumulado](capturas/02-ingreso-valido.png)
La primera consulta de la [captura comparativa de MySQL](capturas/04-mysql-comparacion.png) muestra la inserción del ingreso de 4 cuadernos.

## Prueba de rechazo · 2 unidades de Ropa

- **Requisitos:** RF2, RF3 y RNF2.
- **Cuenta:** `ana` (Recepción).
- **Pasos:** Tras la prueba válida, seleccionar DO-05 y Ropa, ingresar 2 y pulsar **Guardar ingreso**. Ejecutar de nuevo `sql/03-verificar.sql`.
- **Resultado esperado:** La web indica que el artículo no está admitido. MySQL conserva los dos ingresos de Cuadernos y su acumulado de 12. Ropa queda con 0 ingresos.
- **Resultado real:** Al intentar guardar 2 unidades de Ropa en DO-05, la aplicación mostró «Ese tipo de artículo no está admitido en esta campaña.».
- **Estado posterior:** Las dos consultas mostraron las mismas filas de Cuadernos (IDs 1 y 2, de 8 y 4 unidades respectivamente). El acumulado se mantuvo en 12 y Ropa quedó con 0 ingresos y 0 unidades..
- **Commit de la versión probada:** `d1cb90b`..
- **Evidencia:** `capturas/03-rechazo-ropa.png` y `capturas/04-mysql-comparacion.png`.

![Rechazo del artículo Ropa](capturas/03-rechazo-ropa.png)
![Comparación de MySQL después del ingreso válido y del rechazo](capturas/04-mysql-comparacion.png)

## Dónde se valida la regla

- `public/index.php` verifica la sesión y el token del formulario. Interpreta la cantidad como un entero positivo y deriva la operación según el botón enviado.
- `src/Donaciones.php`, método `registrar()`, verifica el rol de Recepción, los identificadores y la cantidad. Dentro de la transacción bloquea la campaña para comprobar su estado, consulta si el artículo está aceptado y usa parámetros para insertar el ingreso y calcular el acumulado. Ante un rechazo revierte la transacción.
- `sql/01-esquema.sql` vincula el ingreso con el par campaña–artículo admitido y exige una cantidad positiva mediante `CHECK`. `sql/03-verificar.sql` permite comparar el historial y los totales después de cada prueba.

## Uso de IA

- **Sugerencia recibida:** ChatGPT propuso verificar la aceptación del artículo en PHP y comparar las consultas de MySQL después de la prueba válida y del rechazo.
- **Comprobación realizada:** El registro de Cuadernos se guardó y aumentó el acumulado a 12. El intento con Ropa fue rechazado y la comparación en MySQL mostró que los registros se conservaron..
- **Ajuste realizado:** Se mantuvo la validación de artículos por campaña en PHP. El rechazo en el navegador y las dos consultas de MySQL respaldan esa decisión. Para la entrega se organizaron y enlazaron las capturas en la bitácora..
