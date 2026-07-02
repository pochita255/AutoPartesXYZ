# AutoPartes XYZ

## Configuración de HTTPS (TLS)

Durante el desarrollo se utiliza XAMPP en un entorno local, por lo que la aplicación funciona mediante HTTP.

En un entorno de producción se implementaría HTTPS para proteger la comunicación entre el cliente y el servidor mediante TLS.

Las acciones necesarias serían:

1. Obtener un certificado SSL/TLS válido (por ejemplo, Let's Encrypt).
2. Configurar el servidor web (Apache o Nginx) para escuchar en el puerto 443.
3. Redirigir automáticamente todas las peticiones HTTP hacia HTTPS.
4. Configurar las cookies de sesión con los atributos:
   - Secure
   - HttpOnly
   - SameSite
5. Verificar que toda la información del formulario de registro e inicio de sesión viaje cifrada mediante HTTPS.

Con esta configuración se evita que un atacante pueda interceptar contraseñas o información personal durante la comunicación entre el navegador y el servidor.