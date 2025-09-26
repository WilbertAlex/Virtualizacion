# Formulario de Contacto PHP

Sistema de formulario de contacto desarrollado en PHP con estructura modular y organizada.

## 📁 Estructura del Proyecto

\`\`\`
proyecto/
├── assets/
│   └── css/
│       └── styles.css          # Estilos CSS principales
├── config/
│   └── database.php            # Configuración general
├── data/
│   ├── .gitkeep               # Mantiene la carpeta en git
│   └── messages.txt           # Archivo de datos (se crea automáticamente)
├── includes/
│   ├── functions.php          # Funciones principales
│   ├── header.php             # Header HTML
│   └── footer.php             # Footer HTML
├── views/
│   ├── contact-form.php       # Vista del formulario
│   └── messages-list.php      # Vista de la lista de mensajes
├── index.php                  # Archivo principal
└── README.md                  # Este archivo
\`\`\`

## 🚀 Instalación y Configuración

### Requisitos
- Servidor web con PHP 7.4 o superior
- Permisos de escritura en el directorio del proyecto

### Pasos de instalación

1. **Descargar el proyecto**
   \`\`\`bash
   # Descomprimir el archivo ZIP en tu servidor web
   # O clonar si está en un repositorio
   \`\`\`

2. **Configurar permisos**
   \`\`\`bash
   # Dar permisos de escritura a la carpeta data
   chmod 755 data/
   chmod 666 data/messages.txt  # Si ya existe
   \`\`\`

3. **Configurar servidor web**
   
   **Para Apache (XAMPP, WAMP, LAMP):**
   - Copiar la carpeta del proyecto a `htdocs/` o `www/`
   - Acceder a `http://localhost/nombre-proyecto/`

   **Para servidor PHP integrado:**
   \`\`\`bash
   # Navegar a la carpeta del proyecto
   cd /ruta/al/proyecto
   
   # Iniciar servidor PHP
   php -S localhost:8000
   
   # Acceder a http://localhost:8000
   \`\`\`

4. **Verificar funcionamiento**
   - Abrir el navegador y acceder a la URL
   - Probar enviar un mensaje
   - Verificar que aparezca en la lista

## 🔧 Configuración Avanzada

### Cambiar configuración
Editar `config/database.php` para modificar:
- Nombre del archivo de datos
- Directorio de almacenamiento
- Configuración del sitio

### Personalizar estilos
Modificar `assets/css/styles.css` para cambiar:
- Colores del tema
- Tipografía
- Diseño responsive

## 📝 Características

- ✅ Formulario de contacto completo
- ✅ Validación de datos
- ✅ Almacenamiento en archivo de texto
- ✅ Lista de mensajes en tiempo real
- ✅ Diseño responsive
- ✅ Estructura modular y organizada
- ✅ Protección contra XSS
- ✅ Mensajes de éxito y error

## 🛠️ Desarrollo

### Estructura modular
- **config/**: Configuración general
- **includes/**: Funciones y componentes reutilizables
- **views/**: Vistas separadas por funcionalidad
- **assets/**: Recursos estáticos (CSS, JS, imágenes)
- **data/**: Almacenamiento de datos

### Funciones principales
- `processContactForm()`: Procesa y valida el formulario
- `saveMessage()`: Guarda mensajes en archivo
- `getMessages()`: Recupera todos los mensajes
- `sanitizeInput()`: Limpia datos de entrada

## 🔒 Seguridad

- Sanitización de datos de entrada
- Protección contra XSS
- Validación de email
- Bloqueo de archivos durante escritura

## 📱 Responsive Design

El diseño se adapta automáticamente a:
- Dispositivos móviles (< 480px)
- Tablets (< 768px)
- Escritorio (> 768px)

## 🐛 Solución de Problemas

### Error de permisos
\`\`\`bash
chmod 755 data/
chown www-data:www-data data/  # En Linux
\`\`\`

### Mensajes no se guardan
- Verificar permisos de escritura
- Comprobar que existe la carpeta `data/`
- Revisar logs de error de PHP

### Estilos no cargan
- Verificar ruta de `assets/css/styles.css`
- Comprobar permisos de lectura
- Revisar configuración del servidor web
