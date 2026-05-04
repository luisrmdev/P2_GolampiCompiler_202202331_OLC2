Proyecto 2 - Golampi Compiler

Este proyecto es un compilador para el lenguaje Golampi, enfocado en la arquitectura ARM64.

## Características

- **Soporte de Tipos**: int32, float32, bool, string y Arreglos.
- **Análisis Semántico**: Validación de ámbitos, tipos y declaraciones.
- **Modelo de Memoria**: variables locales y arreglos dinámicos.
- **Interfaz Web**: IDE con editor de código, visualizador ARM64 y terminal QEMU.
- **Reportes**: Generación automática de tabla de símbolos y reporte de errores.

## Estructura del Proyecto

- `src/`: Código fuente del compilador .
- `index.html`: Interfaz gráfica de usuario.
- `api.php`: Puente entre la web y el compilador.

## Requisitos

- PHP 8.1+
- aarch64-linux-gnu
- QEMU AArch64

## Ejecución

2. Levantar el servidor: `php -S localhost:8000`
3. Abrir `http://localhost:8000` en el navegador.
