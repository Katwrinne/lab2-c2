# UNIVERSIDAD GERARDO BARRIOS
# --------------------------
# Integrantes:
# Yoselin Andrea Linares Hernández
# Katerinne Alejandra Mendez Garcia

# Utilizamos de prueba el usario "admin" y contraseña "1234"

# 1. ¿De qué forma manejaste el login de usuarios? Explica con tus palabras por qué en tu página funciona de esa forma.
Respuesta:
El login se maneja con sesiones PHP y una consulta a la base de datos. Cuando el usuario envía su usuario y contraseña, el script index.php busca en la tabla usuarios si existe una fila con esas credenciales. Si la encuentra, guarda el nombre del usuario en $_SESSION['usuario'] y lo redirige a home.php. Si no, muestra un error.

¿Por qué funciona?
Porque las sesiones permiten mantener al usuario identificado mientras navega por las páginas. Sin sesiones, el usuario tendría que autenticarse en cada página. Además, al consultar la BD, los datos persisten aunque el servidor se reinicie.

# 2. ¿Por qué es necesario para las aplicaciones web utilizar bases de datos en lugar de variables?
Respuesta:
Porque las variables en PHP son temporales — se pierden al terminar la ejecución del script. Una base de datos ofrece:

Persistencia – los datos se guardan en disco

Concurrencia – múltiples usuarios pueden acceder a los mismos datos

Seguridad – control de acceso y respaldos

Búsquedas eficientes – mediante índices y consultas SQL

Sin BD, no podríamos tener un sistema donde los usuarios se registran y luego regresan días después y sus datos siguen ahí.

# 3. ¿En qué casos sería mejor utilizar bases de datos para su solución y en cuáles utilizar otro tipo de datos temporales como cookies o sesiones?
Respuesta:

Usar Base de Datos	Usar Sesiones / Cookies
Datos que deben persistir por semanas/meses	Datos solo para la visita actual
Información compartida entre usuarios (ej: productos, comentarios)	Datos privados del usuario en su navegación actual
Reportes, historiales, facturación	Preferencias temporales (ej: tema claro/oscuro)
Múltiples usuarios simultáneos	Carrito de compras antes de login
Ejemplo práctico:
Las credenciales de usuario → Base de datos
El carrito de compras antes de iniciar sesión → Sesión
Recordar el idioma entre visitas → Cookie

# 4. Describa brevemente sus tablas y los tipos de datos utilizados en cada campo; justifique la elección del tipo de dato para cada uno.


### Tabla: usuarios

| Campo    | Tipo                                   | Justificación |
|----------|----------------------------------------|--------------|
| id       | INT (AUTO_INCREMENT, PRIMARY KEY)      | Identificador único, numérico y eficiente |
| usuario  | VARCHAR(50)                            | Longitud suficiente para nombres de usuario comunes |
| password | VARCHAR(50)                            | Para este ejemplo simple (en producción usaría hash y VARCHAR(255)) |

---

### Tabla: datos

| Campo   | Tipo                    | Justificación |
|---------|------------------------|--------------|
| id      | INT (AUTO_INCREMENT)   | Llave primaria, auto-numérica |
| nombre  | VARCHAR(100)           | Texto corto, suficiente para nombres de persona |
| edad    | INT(3)                 | Número entero, la edad no requiere decimales |
| correo  | VARCHAR(100)           | Correos comunes tienen menos de 100 caracteres |