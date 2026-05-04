# MANUAL DE USUARIO

### 1. Instalación y Configuración del Entorno

1. **Dependencias del Sistema:** Instalar el ensamblador y el emulador:
   ```bash
   sudo apt install gcc-aarch64-linux-gnu binutils-aarch64-linux-gnu qemu-user
   ```
2. **Servidor Web:** Iniciar el servidor integrado de PHP:
   ```bash
   php -S localhost:8000 -t public
   ```
3. **Acceso:** Abrir: `http://localhost:8000`.

### 2. Interfaz Gráfica

La interfaz trabaja en una sola pantalla:

- **Editor de Código:** Ubicado en la parte superior. Permite escribir código Golampi con resaltado de sintaxis.
- **Botones de Gestión de Archivos:**
  - **Nuevo:** Borra el contenido del editor y las consolas de salida.
  - **Cargar archivo:** Permite importar un archivo `.gol` desde el almacenamiento local.
  - **Guardar código:** Descarga el texto del editor como un archivo físico.
- **Boton principal:**
  - **Compilar:** Envía el código al backend. Si el código es válido, genera el archivo .s, lo ensambla a .bin y lo ejecuta en QEMU.
- **Reportes:**
  - **Tabla de Símbolos:** Abre una ventana emergente con el estado de todas las variables, tipos, ámbitos y offsets de memoria tras la última compilación exitosa.
  - **Reporte de Errores:** Se habilita automáticamente si el código contiene fallos léxicos, sintácticos o semánticos.

#### Uso de Funciones Embebidas

El compilador ofrece herramientas integradas para manipulación de datos:

- fmt.Println: Imprime múltiples valores separados por espacios.
- len: Retorna la longitud de un string o la cantidad de elementos de un arreglo.
- now(): Inserta un timestamp con la fecha y hora actual en formato string.
- substr: Extrae una porción de la cadena s.
- typeOf(x): Devuelve el nombre del tipo de la variable x.

### 4. Interpretación de Salidas y Errores

- **Consola ARM64:** Muestra el código fuente en ensamblador generado. Es útil para verificar cómo se están traduciendo las estructuras de control a saltos y registros.
- **Consola de Ejecución:** Muestra la salida estándar del programa, el binario corrió exitosamente en el emulador.
- **Manejo de Errores:** Los errores se presentan con el número de línea y columna. Un error semántico impedirá la generación del binario, por lo que es importante revisar el Reporte de Errores antes de intentar ejecutar nuevamente.
