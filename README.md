# ParcialC2

Estudiante:
- Brayan Audiel Chavarría Romero - SMSS020924

## **¿Cómo manejan la conexión a la BD y qué pasa si algunos de los datos son incorrectos? Justifiquen la manera de validación de la conexión.**

En este caso, en el archivo conexion.php se maneja la conexión usando MySQLi de la siguiente manera:

php
$conexion = new mysqli($host, $user, $pass, $base);
if($conexion->connect_error){
    die("Error de conexion: ".$conexion->connect_error);
}

Si algún dato es incorrecto (ejemplo: $pass = "" está mal porque la BD tiene contraseña, o el nombre de la base de datos no existe), la propiedad connect_error detecta el fallo y el script se detiene con die(), mostrando un mensaje de error específico.

Justificación de la validación: Se usa connect_error porque es la forma nativa que ofrece MySQLi para detectar fallos en la conexión. El die() evita que el resto de la página se ejecute sin conexión activa, lo que generaría errores en cascada. En un entorno real, se podría reemplazar die() por un registro de error en un log y mostrar una página amigable al usuario.



## **¿Cuál es la diferencia entre $_GET y $_POST en PHP? ¿Cuándo es más apropiado usar cada uno? Da un ejemplo real de tu proyecto**

Mientras que en $_GET la información es totalmente visible porque viaja directamente en la URL, en $_POST los datos se mantienen ocultos dentro del cuerpo de la petición. Esto hace que el primer método sea menos seguro al dejar los datos expuestos, a diferencia del segundo que ofrece una mayor protección. En cuanto a la cantidad de información, $_GET tiene un espacio limitado a unos pocos caracteres, mientras que $_POST no tiene un límite real para lo que puedes enviar. Además, el navegador suele guardar los datos de $_GET en su memoria caché, pero ignora y no almacena los que se envían por $_POST

- ¿Cuándo usar cada uno?
$_GET: Cuando la acción no modifica datos (es "idempotente"). Ejemplo: filtrar una lista, ver el detalle de un registro, paginación.
$_POST: Cuando la acción modifica datos o envía información sensible. Ejemplo: login, registro, actualización de perfil.

Ejemplo real en mi proyecto:

En login.php uso POST porque envío la contraseña del usuario y no quiero que aparezca en la URL:

html
<form action="login.php" method="post">
    <input name="usuario" type="text">
    <input type="password" name="contrasena">
</form>
Si usara GET, la contraseña quedaría visible en la barra de direcciones: login.php?usuario=admin&contrasena=1234, lo cual es inseguro.



## **Tu app va a usarse en una empresa de la zona oriental. ¿Qué riesgos de seguridad identificas en una app web con BD que maneja datos de los usuarios? ¿Cómo los mitigarían?**

Inyección SQL: Un atacante inserta código SQL malicioso en los campos del formulario. En mi proyecto lo mitigo usando Prepared Statements con prepare() y bind_param() en el archivo registrar.php.

Acceso no autorizado: Personas no registradas intentan ingresar datos al sistema. Lo mitigo verificando la sesión con session_start() y la condición if(!isset($_SESSION['usuario'])) en todas las páginas restringidas como dashboard.php y formulario.php.

XSS (Cross-site scripting): Un atacante inyecta scripts maliciosos que se ejecutan en el navegador de otros usuarios. Aunque en mi proyecto actual no lo implementé, se recomienda usar htmlspecialchars() al mostrar datos provenientes de la base de datos.

Contraseñas en texto plano: Si alguien accede a la base de datos, ve las contraseñas directamente porque las guardamos como texto. Esto es mejorable: se recomienda usar password_hash() y password_verify() en lugar de guardar texto plano.

Session Hijacking (robo de sesión): Consiste en robar la cookie de sesión, especialmente en redes no seguras. En producción se recomienda usar HTTPS para cifrar la comunicación.

Albgunas mitigaciones adicionales serían el hecho de validar todos los datos del lado del servidor (esto ya lo hacemos en registrar.php) y no mostrar errores internos al usuario (el die() que usamos en conexion.php debería cambiarse por un mensaje genérico amigable en producción)



## **Diccionario de datos**
Tabla: usuarios

| Columna    | Tipo de dato | Límite de caracteres | ¿Es nulo? | Descripción                                                 |
| ---------- | ------------ | -------------------- | --------- | ----------------------------------------------------------- |
| id         | INT          | 11                   | NO        | Identificador único del usuario (autoincrementable)         |
| usuario    | VARCHAR      | 50                   | NO        | Nombre de usuario para iniciar sesión                       |
| contrasena | VARCHAR      | 50                   | NO        | Contraseña del usuario (en texto plano para este ejercicio) |


Tabla: pacientes

| Columna      | Tipo de dato | Límite de caracteres | ¿Es nulo? | Descripción                                               |
| ------------ | ------------ | -------------------- | --------- | --------------------------------------------------------- |
| id           | INT          | 11                   | NO        | Identificador único del paciente                          |
| nombre       | VARCHAR      | 100                  | NO        | Nombre completo del paciente                              |
| edad         | INT          | 11                   | NO        | Edad del paciente (valor numérico)                        |
| telefono     | VARCHAR      | 15                   | SÍ        | Número de teléfono (campo opcional, permite nulos)        |
| sintomas     | TEXT         | 65535                | NO        | Descripción de los síntomas del paciente                  |
| departamento | VARCHAR      | 50                   | NO        | Departamento de residencia (ej: San Miguel, San Salvador) |
| seguro       | VARCHAR      | 3                    | NO        | Indica si tiene seguro médico (valores: SI o NO)          |

