<div align="center">
  <h1>Simulación de Concienciación sobre Phishing</h1>
  <p><b>Laboratorio educativo de ingeniería social con GoPhish e InfinityFree</b></p>
</div>

---

> **Aviso legal / Disclaimer:**  
> Este proyecto ha sido desarrollado estrictamente con **fines educativos y de concienciación en ciberseguridad** dentro de un entorno controlado y con consentimiento previo. El código aquí publicado no debe utilizarse con fines maliciosos ni contra objetivos sin autorización explícita.

---

##  Descripción del Proyecto
Este repositorio documenta una simulación controlada de *phishing* diseñada para comprender cómo operan las campañas de ingeniería social y concienciar a los usuarios sobre cómo detectarlas.

El escenario recrea una **alerta de seguridad de Google** ("Nuevo inicio de sesión en Linux") que dirige al usuario a una página de aterrizaje alojada en InfinityFree. En dicha página se simula un flujo realista de verificación de identidad y se demuestra cómo se capturan métricas y credenciales de prueba mediante **GoPhish** y un script en **PHP**.

Si bien el html a simple vista parece oficial, se han añadido imperfecciones o diferencias para poder diferenciarlo de un cambio de contraseña legítimo.

## Herramientas y Tecnologías
* **GoPhish:** Framework *open-source* para la gestión de la campaña, envío de correos y seguimiento de métricas (aperturas y clics).
* **InfinityFree:** Servicio de alojamiento web gratuito utilizado para desplegar la *landing page* y ejecutar el script PHP.
* **HTML5 / CSS3 / JavaScript (`index.html`):** Maquetación de las vistas de alerta y verificación, validación de formulario, simulación de intentos fallidos y redirección final.
* **PHP (`save.php`):** Script del lado del servidor encargado de recibir los datos enviados por `POST` desde la interfaz y almacenarlos de forma temporal en `datos.txt`.

## Funcionamiento de la Simulación
1. **Envío del correo:** Desde GoPhish se lanza un correo de alerta de seguridad simulado con un enlace hacia la página hospedada en InfinityFree.
2. **Vista de Alerta (`index.html`):** El usuario visualiza una supuesta notificación de inicio de sesión sospechoso. Al pulsar cualquiera de los botones, se muestra una advertencia indicando que su cuenta podría estar en peligro y se le invita a cambiar la contraseña.
3. **Verificación de Credenciales (`index.html` + `save.php`):**
   * El usuario introduce su contraseña en un formulario visualmente similar al de Google.
   * JavaScript envía el valor mediante `fetch` (`POST`) hacia `save.php`.
   * La interfaz simula **2 intentos fallidos** ("La contraseña no es correcta") para ilustrar una técnica común de confirmación de credenciales en ataques reales.
   * Finalmente, muestra un modal de error y redirige a la página oficial de Google (`https://www.google.com`).
4. **Registro:** `save.php` escribe el texto recibido en un archivo local (`datos.txt`) en el servidor de pruebas. *(Por motivos de seguridad, `datos.txt` está excluido de este repositorio mediante `.gitignore`.)*

## Limitaciones y Alcance
Al tratarse de una prueba de concepto con fines puramente educativos, el proyecto presenta varias limitaciones técnicas y de diseño intencionadas:

* **Restricciones en proveedores de correo gratuitos:** La mayoría de servicios de correo gratuitos cuentan con estrictas medidas de seguridad y confianza, o directamente no ofrecen un servidor SMTP utilizable en GoPhish sin autenticación verificada. Estas restricciones existen precisamente para evitar el envío de *spam* anónimo y la suplantación de identidad (*spoofing*).
* **Enfoque dirigido (*Spear Phishing*):** Este escenario en concreto está más orientado a la simulación de un ataque dirigido a una víctima específica (personalizando los datos de la alerta) que a una campaña masiva o multitudinaria.
* **Simplicidad técnica deliberada:** Tanto el método de recolección de credenciales como las técnicas de ocultación son relativamente sencillos. En un entorno real podrían implementarse vectores más avanzados —como un *keylogger* en el cliente o técnicas **BITB (*Browser in the Browser*)** para ocultar la URL fraudulenta tras una ventana emergente simulada—, pero aplicar ese nivel de evasión no formaba parte del objetivo de concienciación de este proyecto.
