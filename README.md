# Golampi Compiler - ARM64 (Proyecto 2)

Este proyecto es un compilador nativo para el lenguaje Golampi, enfocado en la arquitectura ARM64 (AArch64).

## Características principales
- **Soporte de Tipos**: `int32`, `float32`, `rune`, `bool`, `string` y Arreglos.
- **Análisis Semántico**: Validación de ámbitos, tipos y re-declaraciones.
- **Modelo de Memoria**: Manejo de Stack (variables locales) y Heap (arreglos dinámicos).
- **Interfaz Web**: IDE profesional con editor de código, visualizador ARM64 y terminal QEMU.
- **Reportes**: Generación automática de Tabla de Símbolos y Reporte de Errores en HTML.

## Estructura del Proyecto
- `src/`: Código fuente del compilador (Visitor, Environment, Lexer/Parser).
- `index.html`: Interfaz gráfica de usuario.
- `api.php`: Puente entre la web y el compilador.
- `compile.php`: Script de compilación por línea de comandos.

## Requisitos
- PHP 8.1+
- Composer
- Toolchain `aarch64-linux-gnu` (as, ld)
- QEMU AArch64

## Ejecución
1. Instalar dependencias: `composer install`
2. Levantar el servidor: `php -S localhost:8000`
3. Abrir `http://localhost:8000` en el navegador.

---
Proyecto desarrollado para el curso de Compiladores 2.