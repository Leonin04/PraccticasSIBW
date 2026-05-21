# SIBW. ETSIIT. UGR.

**Profesora:** Carmen Mtez. Cruz (cmcruz@ugr.es)  
**Asignatura:** Sistemas de Información Basados en Web

## PRÁCTICA 4. PHP II — DESCRIPCIÓN DE LA PRÁCTICA

### 1. Objetivos

- Editar contenido dinámicamente en el sistema web, modificando los contenidos de la BD MySQL.
- Consolidar la separación entre Modelo y Controlador.
- Controlar las sesiones de usuario con roles distintos.

> Uso de IA: Se puede usar la IA, pero el alumno deberá usar o entender lo visto en teoría, y además, demostrar que conoce todo aquello que incluya en su práctica. Por tanto en la defensa se le preguntará y se pedirán modificaciones de cualquier parte del código que use en la práctica sin usar la IA.

### 2. Ponderación de la nota de esta práctica: 30%

### 3. Duración de la práctica: 3 sesiones.

### 4. Fechas máximas de entrega sin penalización hasta las 17:30 a través de PRADO, en la tarea P1:

- G3-18/05
- G2-21/05
- G1:22/05

_NOTA: Aunque la fecha límite de entrega está establecida al viernes, cada alumno deja registrada su última fecha de entrega. No se debe volver a subir la práctica o se quedará registrada la última fecha y la práctica será penalizada._

### 5. Fecha de entrega con penalización del 30% nota hasta las 17:30:

- G3-25/05
- G2-27/05
- G1:88/05

---

### 6. Descripción de la práctica

En esta práctica se pretende dotar a la web de un interfaz que permita editar toda la información del sistema sin tener que acceder en ningún momento a los datos de MySQL a través de la consola u herramientas tipo phpmyadmin.

Para ello habrá que desarrollar un "panel de control" que, dependiendo del tipo de usuario que se haya conectado al sistema, mostrará formularios e información como la que se detalla a continuación:

#### Tipos de usuarios:

- **Anónimo:** Cualquier usuario que NO se haya identificado en el sistema. No podrá acceder a ninguna opción de edición de contenidos. Podrá darse de alta en la plataforma (como usuario registrado).
- **Usuario registrado:** Podrá incluir comentarios en cada noticia del sitio y cambiar sus datos de usuario.
- **Usuario moderador:** Podrá editar / borrar comentarios. Un usuario moderador es un usuario registrado.
- **Usuario gestor sitio:** Podrá editar / borrar / añadir noticias y hashtags a las mismas. Un usuario gestor, es un usuario registrado, pero no es moderador.
- **Superusuario:** Podrá realizar cualquier acción, incluyendo modificar los roles de los usuarios.

---

#### Operaciones

##### Edición de los datos de los usuarios

- Cualquier usuario identificado/registrado debe poder cambiar sus datos personales, email, etc. Para identificar un usuario habrá que crear una nueva tabla en la BD, donde las contraseñas estarán codificadas.
- Asimismo, tendrá que incluirse un mecanismo de logueo y registro en el sistema. El formulario de registro, almacenará los datos que tu veas necesarios, pero siempre la contraseña deberá estar codificada.
- Una vez logueado un usuario se utilizan las variables de SESION en PHP para autenticarse en el lado de servidor, ya así poder acceder a las operaciones a las que se esté autorizado.
- Un usuario también podrá eliminarse a sí mismo.

##### Moderación

El usuario moderador/superusuario debe poder borrar comentarios y/o modificarlos. En caso de que se modifiquen, en el comentario debe aparecer un mensaje del estilo "Mensaje editado por el moderador".

Para acceder al borrado/edición de comentarios se debe hacer de dos formas:

- **A.** En cada comentario debe aparecer un pequeño icono para borrarlo y otro para saltar a un formulario de edición (si un usuario moderador/superusuario está logueado en el sistema).
- **B.** Acceder a un listado de todos los comentarios existentes en todas las noticias mediante un enlace definido en el menú de la izquierda. En esta página de gestión de comentarios, se podrán eliminar y modificar comentarios, y también se podrán buscar comentarios.

##### Gestión del sitio

Los gestores/superusuarios del sitio deben ser capaces de añadir/editar o borrar noticias mediante los formularios apropiados. Para ello se debe hacer de dos maneras:

- **A.** En la página de noticia.php aparecerán unos iconos oportuno para añadir y editar una noticias (si el usuario identificado tiene permisos).
- **B.** Acceder a un listado de todas las noticias existentes mediante un enlace definido en el menu de la izquierda. En esta página de gestión de noticias, se podrán eliminar y modificar las noticias. Esto incluye la gestión de imágenes relacionadas con dichas noticias.
- **C.** Dentro del listado de noticias, tendrá que haber una opción de búsqueda dentro de las descripciones de las noticias, y otra búsqueda por título de las noticias, para localizarlas rápidamente.
- **D.** Además, deberá permitirse la inclusión de hashtags en cada noticia. Para ello tendrás que modificar la BD, y la página de noticia, para mostrar esta información. Recuerda que un mismo hashtag puede asociarse a varias noticias.
  - _OPCIONAL:_ Una vez creados los hashtags, también deberá permitirse la búsqueda por hashtags en el listado de noticias, y la modificación o eliminación de estos hashtags.

##### Gestión de usuarios y permisos de usuario

- El superusuario debe poder acceder a un listado de usuarios, y añadir o quitar permisos de moderación o gestión a cualquier otro usuario.
- Se añadirá la posibilidad de dar o quitar permisos de superusuario a otro usuario pero tienes que tener en cuenta que nunca puede quedarse el sistema sin al menos un superusuario.
- Un superusuario también podrá eliminar usuarios.

---

### 7. Se evalúa:

- [ ] Se ha modificado la BD (hay usuarios y hashtags)
- [ ] Se realizan todas las operaciones que se piden
- [ ] Se definen todos los roles que le piden
- [ ] Uso adecuado de variables de sesión
- [ ] El acceso a los recursos a los que se tiene acceso tanto en el lado del cliente como en el lado del servidor
- [ ] Controlar errores, en registro y logueo de usuarios (ej. usuario ya dado de alta)
- [ ] Uso de codificación de contraseñas
- [ ] Uso de funciones de filtrado y sanitización de datos
