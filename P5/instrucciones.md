# SIBW. ETSIIT. UGR.

**Profesora:** Carmen Mtez. Cruz

## PRÁCTICA 5. AJAX

### DESCRIPCIÓN DE LA PRÁCTICA

---

### 1. Objetivo

Obtener contenido dinámicamente en el sistema Web a partir de datos almacenados en una base de datos MySQL de forma asíncrona.

> ⚠️ **Uso de IA:**
> Se puede usar la IA, pero el alumno deberá usar o entender lo visto en teoría, y además, demostrar que conoce todo aquello que incluya en su práctica.
>
> Por tanto, en la defense se le preguntará y se pedirán modificaciones de cualquier parte del código que use en la práctica sin usar la IA.

---

- **Ponderación de la nota de esta práctica:** 10%
- **Duración de la práctica:** 2 sesiones.
- **Fechas máximas de entrega sin penalización:** Hasta el 1 de junio a las 9:00 a través de PRADO, en la tarea P5.
- **Fecha de entrega con penalización del 30% de la nota:** El resto de las entregas posteriores a este momento.

---

### 2. Descripción de la práctica

Se nos ha solicitado dos nuevas funcionalidades:

#### 1. Búsqueda dinámica

- **A. Portada:** Cualquier persona podrá buscar noticias publicadas en el sitio, es decir, directamente en la página de portada. Conforme vaya tecleando en un campo de búsqueda (único, al "estilo Google"), se irán mostrando los nombres de las noticias para las cuales concuerde dicha cadena de búsqueda (desplegable). En caso de interesarle una de esas noticias, podrá acceder a la misma pulsando en el título mostrado en el desplegable generado dinámicamente con AJAX.
- **B. Gestión de noticias:** En la página de gestión de noticias del sitio se podrá buscar de la misma manera entre todas las noticias. Habrá que modificar las búsquedas que tienes ya implementadas en la P4 para que se resuelvan con AJAX. En este caso no hace falta realizar el desplegable.

#### 2. Añadir el estado de publicado / no publicado a las noticias

- **A. Modificación del modelo:** Hasta este momento no se había contemplado la posibilidad de que las noticias pudieran tener un estado "publicado" o "sin publicar", que significa que sólo las noticias publicadas puedan verse en la página de portada.html. Para ello habrá que realizar algunos cambios en el modelo de datos, así como en las consultas que se realicen sobre el mismo. Existen al menos dos posibilidades para hacer estos cambios en la BD que deberás analizar y/o adoptar:
  - **Opción 1:** Añadir un campo booleano en la tabla de noticias denominado `publicado`. En este caso habrá que revisar nuestras consultas para devolver o no ese campo cuando sea necesario, así como revisar nuestras consultas (por ejemplo, cuando se listan las noticias) para mostrar solo los que tengan el estado publicado.
  - **Opción 2:** Crear una tabla nueva en la que se añaden o eliminen los identificadores de las noticias que SÍ están publicadas. En este caso habrá que repasar las consultas que se hacen utilizando `JOIN`s de las tablas (o varias consultas encadenadas).
- **B. Cambio de estado dinámico:** En la página de gestión de noticias del sitio se podrá modificar el estado de las noticias con un checkbox, que cuando se active o desactive, de forma dinámica (AJAX) cambie su estado en la base de datos.

---

### 3. Se evalúa:

- Se ha modificado la BD
- Se realizan las operaciones de búsqueda con AJAX
- Se cambia el estado de visibilidad de las noticias con AJAX
- Se visualizan solamente las noticias publicadas en la página de portada.
