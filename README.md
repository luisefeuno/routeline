# RouteLine Plus - Sistema de Gestión Comercial

Sistema de gestión comercial enfocado al control y seguimiento de llamadas comerciales, desarrollado en PHP con arquitectura MVC.

## 📋 Descripción

RouteLine Plus es un CRM (Customer Relationship Management) especializado en la gestión de llamadas comerciales y control de ventas. Permite a los comerciales gestionar sus contactos, hacer seguimiento de llamadas, adjuntar documentos y generar reportes de actividad.

## 🚀 Características Principales

- **Gestión de Llamadas**: Control completo del historial de llamadas
- **Gestión de Contactos**: Base de datos de clientes y prospectos
- **Adjuntos**: Subida y gestión de documentos por llamada
- **Comerciales**: Gestión de usuarios comerciales y sus vacaciones
- **Estados de Llamada**: Seguimiento del estado de cada llamada
- **Productos**: Catálogo de productos y categorías
- **Dashboard**: Panel de control con estadísticas y gráficos
- **Métodos de Contacto**: Diferentes canales de comunicación

## 🛠️ Tecnologías Utilizadas

- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript, jQuery
- **Framework CSS**: Bootstrap (Bracket Admin Template)
- **Conexión BD**: PDO
- **Arquitectura**: MVC (Model-View-Controller)

## 📁 Estructura del Proyecto

```
├── BD/                     # Scripts de base de datos
├── config/                 # Configuración del sistema
│   ├── conexion.php       # Clase de conexión PDO
│   ├── conexion.json      # Configuración de BD
│   ├── funciones.php      # Funciones auxiliares
│   └── template/          # Plantillas del layout
├── controller/            # Controladores MVC
├── models/               # Modelos de datos
├── view/                 # Vistas del sistema
├── public/               # Archivos públicos (CSS, JS, imágenes)
│   ├── assets/
│   ├── css/
│   ├── js/
│   └── documentos/       # Archivos subidos
└── index.php             # Punto de entrada
```

## 🗄️ Base de Datos

### Configuración
La configuración de la base de datos se encuentra en `config/conexion.json`:

```json
{
    "host": "tu_host",
    "port": "3308",
    "user": "tu_usuario",
    "password": "tu_contraseña",
    "database": "toldos_db",
    "charset": "utf8mb4"
}
```

### Tablas Principales

- **usuarios**: Gestión de usuarios del sistema
- **comerciales**: Información de comerciales
- **contactos**: Base de datos de contactos
- **llamadas**: Registro de llamadas comerciales
- **adjunto_llamada**: Archivos adjuntos por llamada
- **estados_llamada**: Estados posibles de las llamadas
- **productos**: Catálogo de productos
- **categorias**: Categorización de productos
- **metodos_contacto**: Canales de comunicación
- **com_vacaciones**: Gestión de vacaciones de comerciales
- **roles**: Roles y permisos del sistema

## 🔧 Instalación

### Prerrequisitos
- PHP 7.4 o superior
- MySQL/MariaDB 5.7 o superior
- Servidor web (Apache/Nginx)
- Extensiones PHP: PDO, PDO_MySQL, JSON

### Pasos de Instalación

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/luisefeuno/routeline.git
   cd routeline
   ```

2. **Configurar la base de datos**
   ```bash
   # Importar el script SQL más reciente
   mysql -u usuario -p toldos_db < BD/TOLDOS16-07-2025.sql
   ```

3. **Configurar conexión**
   ```bash
   # Editar config/conexion.json con tus datos
   {
     "host": "localhost",
     "port": "3306",
     "user": "tu_usuario",
     "password": "tu_contraseña",
     "database": "toldos_db",
     "charset": "utf8mb4"
   }
   ```

4. **Configurar permisos**
   ```bash
   # Dar permisos de escritura a la carpeta de documentos
   chmod -R 755 public/documentos/
   ```

5. **Probar conexión**
   - Navegar a `config/test/test_conexion.php` para verificar la conexión

## 🚦 Uso

### Acceso al Sistema
1. Acceder a la URL del proyecto
2. El `index.php` redirige automáticamente a `view/Home`
3. Iniciar sesión con credenciales válidas

### Módulos Principales
- **Dashboard**: Resumen de actividad y estadísticas
- **Gestión de Llamadas**: CRUD completo de llamadas
- **Gestión de Contactos**: Administración de la base de contactos
- **Productos**: Catálogo de productos y categorías
- **Comerciales**: Gestión de usuarios comerciales
- **Reportes**: Estadísticas y gráficos de rendimiento

## 🔒 Seguridad

- Conexión PDO con prepared statements
- Validación de permisos por rol
- Sanitización de inputs
- Manejo seguro de archivos adjuntos
- Configuración en archivo JSON separado

## 📊 Funcionalidades Avanzadas

- **Subida de Archivos**: Adjuntos por llamada con validación de tipo
- **Estados de Llamada**: Workflow personalizable
- **Vacaciones**: Gestión de ausencias de comerciales
- **Gráficos**: Dashboard con estadísticas visuales
- **Logs**: Registro de actividades del sistema

## 🤝 Contribución

1. Fork el proyecto
2. Crear una rama feature (`git checkout -b feature/AmazingFeature`)
3. Commit los cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abrir un Pull Request

## 📝 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 👥 Autor

- **Luis Efeuno** - [@luisefeuno](https://github.com/luisefeuno)

## 📞 Soporte

Para soporte técnico o consultas, contactar a través de los issues del repositorio.
