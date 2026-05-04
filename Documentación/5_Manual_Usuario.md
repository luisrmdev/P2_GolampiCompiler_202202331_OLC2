# MANUAL DE USUARIO — COMPILADOR GOLAMPI

Este manual describe el funcionamiento del entorno de desarrollo de Golampi, diseñado para facilitar la escritura, compilación y emulación de programas con sintaxis inspirada en Go sobre una arquitectura ARM64.

### 1. Instalación y Configuración del Entorno
Para ejecutar el compilador en un entorno local Linux, es necesario contar con PHP 8.0 o superior y las herramientas de compilación cruzada para ARM64.

1. **Dependencias del Sistema:** Instale el ensamblador y el emulador mediante el gestor de paquetes:
   ```bash
   sudo apt update
   sudo apt install gcc-aarch64-linux-gnu binutils-aarch64-linux-gnu qemu-user
   ```
2. **Servidor Web:** El proyecto utiliza una arquitectura cliente-servidor. Inicie el servidor integrado de PHP desde la raíz del proyecto:
   ```bash
   php -S localhost:8000 -t public
   ```
3. **Acceso:** Abra su navegador y diríjase a `http://localhost:8000`.

### 2. Uso de la Interfaz Gráfica (GUI)
La interfaz ha sido diseñada para centralizar el flujo de trabajo en una sola pantalla:

- **Editor de Código:** Ubicado en la parte superior. Permite escribir código Golampi con resaltado de sintaxis.
- **Botones de Gestión de Archivos:**
    - **Nuevo/Limpiar:** Borra el contenido del editor y las consolas de salida.
    - **Cargar archivo:** Permite importar un archivo `.gol` desde el almacenamiento local.
    - **Guardar código:** Descarga el texto del editor como un archivo físico.
- **Acción Principal:** 
    - **Compilar:** Envía el código al backend. Si el código es válido, genera el archivo `.s` (ensamblador), lo ensambla a `.bin` y lo ejecuta en QEMU.
- **Reportes:**
    - **Tabla de Símbolos:** Abre una ventana emergente con el estado de todas las variables, tipos, ámbitos y offsets de memoria tras la última compilación exitosa.
    - **Reporte de Errores:** Se habilita automáticamente si el código contiene fallos léxicos, sintácticos o semánticos.

### 3. Escritura de Código en Golampi
El código debe seguir las reglas estáticas del lenguaje. Un programa mínimo requiere una función `main`:

```go
func main() {
    var saludo string = "Hola desde ARM64"
    fmt.Println(saludo)
}
```

#### Uso de Funciones Embebidas
El compilador ofrece herramientas integradas para manipulación de datos:
- `fmt.Println(a, b, ...)`: Imprime múltiples valores separados por espacios.
- `len(variable)`: Retorna la longitud de un string o la cantidad de elementos de un arreglo.
- `now()`: Inserta un timestamp con la fecha y hora actual en formato string.
- `substr(s, start, length)`: Extrae una porción de la cadena `s`.
- `typeOf(x)`: Devuelve el nombre del tipo de la variable `x` (ej: "int32").

### 4. Interpretación de Salidas y Errores
- **Consola ARM64:** Muestra el código fuente en ensamblador generado. Es útil para verificar cómo se están traduciendo las estructuras de control a saltos y registros.
- **Consola de Ejecución:** Muestra la salida estándar del programa. Si el programa termina con `--- Fin de Ejecución ---`, el binario corrió exitosamente en el emulador.
- **Manejo de Errores:** Los errores se presentan con el número de línea y columna. Un error **Semántico** (como asignar un string a un int) impedirá la generación del binario, por lo que es imperativo revisar el Reporte de Errores antes de intentar ejecutar nuevamente.
