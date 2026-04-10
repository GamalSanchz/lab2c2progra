 ¿De qué forma manejaste el login de usuarios?
El login se maneja con sesiones PHP y credenciales definidas directamente en el código. Cuando el usuario envía el formulario, se compara lo ingresado con los valores fijos definidos con se guarda el usuario en $_SESSION y se redirige al sistema. En contactos.php se verifica que la sesión exista al inicio; si no hay sesión activa, se redirige automáticamente al login. Es así porque profe así pidió que no se guardara en la BD.
¿Por qué es necesario para las aplicaciones web utilizar bases de datos en lugar de
variables?
Las variables solo existen en memoria durante la ejecución del script; cuando termina la petición HTTP, se pierden, porque una base de datos persiste la información en disco gracias a que se forma y guarda de manera local por medio del servidor, esto nos permite hacer consultas rápidas y claramente conservar los datos entre sesiones.
¿En qué casos sería mejor utilizar bases de datos para su solución y en cuáles utilizar
otro tipo de datos temporales como cookies o sesiones?
Base de datos: cuando los datos deben persistir permanentemente, como los contactos de este proyecto que deben seguir disponibles en la próxima sesión; también cuando se necesita buscar, filtrar u ordenar información, o cuando los datos tienen relaciones entre sí como facturas con clientes.
Sesiones: cuando el dato solo importa mientras el usuario navega, como mantener activo el login en este proyecto.
Cookies: cuando se quiere recordar al usuario en visitas futuras o guardar preferencias simples y poco sensibles como el idioma o el tema visual.



Describa brevemente sus tablas y los tipos de datos utilizados en cada campo;
justifique la elección del tipo de dato para cada uno
usamos una tabla con los siguientes datos:
id es INT AUTO_INCREMENT porque necesitamos un identificador único por registro que se genere solo sin intervención manual. 
  nombre es VARCHAR(100) porque es texto de longitud variable y 100 caracteres cubre cualquier nombre completo sin desperdiciar espacio. 
 telefono es VARCHAR(20) y no INT porque un número de teléfono puede incluir guiones o el prefijo +503, lo cual un entero no soporta. 
email es VARCHAR(100) porque es texto variable y esa longitud es el estándar para cualquier dirección de correo electrónico. 
creado_en es TIMESTAMP con DEFAULT NOW() porque la fecha se registra automáticamente al insertar, sin necesidad de enviarla desde el formulario.

Francisco Javier Hernandez Aguirre
Brandom Gamaliel Sanchez Guevara


