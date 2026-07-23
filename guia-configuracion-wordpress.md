# Guía de Instalación en WordPress: B&S Training

Esta guía explica detalladamente cómo instalar y activar la nueva plantilla comercial de **Capacitación para Visitadores Médicos y Consultoría en Ventas Farmacéuticas** en tu sitio web de WordPress (`www.estrategiandina.com` o cualquier servidor de WordPress).

---

## 📁 Archivos Creados y Listos para Subir

Todos los archivos se encuentran en la carpeta local:
`C:\Users\Reivaj\.gemini\antigravity\scratch\pharma-training-web\`

1. **`page-capacitacion.php`** → Plantilla personalizada de página para WordPress.
2. **`wp-pharma-style.css`** → Hoja de estilos con el diseño azul/teal farmacéutico.
3. **`wp-pharma-script.js`** → Script con la lógica del banner rotativo, conexión REST API de noticias y modales.

---

## 🚀 Pasos para la Instalación (en 5 minutos)

### Paso 1: Subir los Archivos a WordPress
Accede a tu servidor vía **FTP** (o mediante el plugin **File Manager** de WordPress / CPanel):
1. Navega a la carpeta de tu tema activo:
   `/wp-content/themes/TU-TEMA-ACTIVO/` (por ejemplo `espero` o el tema que tengas activo en Estrategia Andina).
2. Sube los 3 archivos (`page-capacitacion.php`, `wp-pharma-style.css` y `wp-pharma-script.js`) dentro de esa carpeta de tu tema.

---

### Paso 2: Crear la Página en el Panel de WordPress
1. Entra a tu Panel de Administración de WordPress (`/wp-admin`).
2. Ve a **Páginas > Añadir nueva**.
3. Ponle un título a la página, por ejemplo: **Capacitación de Visitadores Médicos**.
4. En la barra lateral derecha, busca la sección **Atributos de página** > **Plantilla** (*Page Template*).
5. Selecciona la plantilla: **Capacitacion Visitadores Medicos B&S Training**.
6. Haz clic en **Publicar**.

---

### Paso 3: Configuración de la Sección de Noticias Automáticas
La sección de noticias se conecta automáticamente con tus publicaciones nativas de WordPress (`/wp-json/wp/v2/posts`).
- Cada vez que publiques una entrada en **Entradas > Añadir nueva** en tu panel de WordPress, aparecerá **automáticamente** en el feed de noticias de la web sin necesidad de editar código.
- Si una noticia tiene una "Imagen destacada", el diseño la mostrará con un aspecto limpio y profesional.

---

### Paso 4: Ajustar Menú de Navegación (Opcional)
Si deseas que este sea tu menú principal:
1. En WordPress ve a **Apariencia > Menús**.
2. Agrega la página que acabas de publicar como menú de **Inicio** o crea enlaces personalizados apuntando a los anclajes:
   - `https://tusitio.com/#quienes-somos`
   - `https://tusitio.com/#servicios`
   - `https://tusitio.com/#noticias`
   - `https://tusitio.com/#contacto`

---

## 💡 Soporte y Datos Integrados
- **Razón Social:** Business & Sales Training E.I.R.L.
- **Slogan:** EXPERTOS EN GESTIÓN COMERCIAL Y DE MARKETING
- **Correo Directo:** `gerencia@bystraining.com`
- **Dirección:** Calle Juan Bielovusic N° 176 - Urb. Jorge Chávez, Surquillo, Lima - Perú.
- **Líder / Fundador:** MBA Luis Enrique Zevallos Hidalgo.
