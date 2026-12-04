# WordPress · jsersan

Instalación de **WordPress** con el tema **Kadence** y un **tema hijo personalizado** (`kadence-teknei`), pensada para replicar la apariencia de [teknei.com](https://teknei.com/) y desplegarse en un hosting con acceso FTP.

> **Estado del proyecto:** en desarrollo.
> **Autor:** Txema ([@jsersan](https://github.com/jsersan)) · [txemaserrano.com](https://txemaserrano.com)

---

## Tabla de contenidos

1. [Descripción](#descripción)
2. [Características](#características)
3. [Tecnologías](#tecnologías)
4. [Estructura del repositorio](#estructura-del-repositorio)
5. [Requisitos previos](#requisitos-previos)
6. [Instalación en local](#instalación-en-local)
7. [Configuración](#configuración)
8. [Tema hijo `kadence-teknei`](#tema-hijo-kadence-teknei)
9. [Despliegue](#despliegue)
10. [Seguridad y buenas prácticas](#seguridad-y-buenas-prácticas)
11. [Flujo de trabajo con Git](#flujo-de-trabajo-con-git)
12. [Resolución de problemas](#resolución-de-problemas)
13. [Roadmap](#roadmap)
14. [Licencia](#licencia)
15. [Créditos](#créditos)

---

## Descripción

Este repositorio contiene una instalación completa de WordPress (núcleo, `wp-content` y tema) que sirve como base para un sitio web corporativo. El diseño parte del tema **Kadence** y se personaliza mediante un **tema hijo** para que la apariencia coincida con la web de referencia [teknei.com](https://teknei.com/).

## Características

- Instalación completa de WordPress lista para clonar.
- Tema padre **Kadence** (ligero y compatible con el editor de bloques).
- Tema hijo **`kadence-teknei`** con la personalización visual, de modo que las actualizaciones de Kadence no sobrescriban los cambios.
- Envío de correo mediante API externa ([Resend](https://resend.com)) configurada desde `functions.php`. <!-- COMPLETAR: confirmar el uso exacto (formularios, notificaciones, etc.) -->
- Despliegue manual por FTP.

## Tecnologías

| Componente | Detalle |
|---|---|
| CMS | WordPress <!-- COMPLETAR: versión --> |
| Lenguaje | PHP <!-- COMPLETAR: versión --> |
| Base de datos | MySQL / MariaDB <!-- COMPLETAR: versión --> |
| Tema padre | Kadence |
| Tema hijo | `kadence-teknei` |
| Correo | Resend (API) |
| Control de versiones | Git + GitHub |

## Estructura del repositorio

```
wordpress/
├── wp-admin/                 # Núcleo de WordPress
├── wp-includes/              # Núcleo de WordPress
├── wp-content/
│   ├── themes/
│   │   ├── kadence/          # Tema padre
│   │   └── kadence-teknei/   # Tema hijo con la personalización
│   ├── plugins/              # Plugins instalados
│   └── uploads/              # Archivos multimedia (conviene excluirlo del repo)
├── wp-config.php             # Configuración (NO debe subirse a GitHub)
├── .gitignore
└── README.md
```

<!-- COMPLETAR: ajustar el árbol a la estructura real del repositorio -->

## Requisitos previos

- **PHP** compatible con la versión de WordPress instalada (consulta los [requisitos oficiales](https://wordpress.org/about/requirements/)).
- **MySQL** o **MariaDB**.
- Servidor web **Apache** o **Nginx**.
- Entorno local recomendado: [Local](https://localwp.com/), XAMPP, MAMP o Docker.
- **Git** instalado.
- Cliente **FTP** (FileZilla, Cyberduck, etc.) para el despliegue.

## Instalación en local

### 1. Clonar el repositorio

```bash
git clone https://github.com/jsersan/wordpress.git
cd wordpress
```

### 2. Crear la base de datos

```sql
CREATE DATABASE wordpress CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Configurar `wp-config.php`

Copia el archivo de ejemplo y edita tus credenciales locales:

```bash
cp wp-config-sample.php wp-config.php
```

```php
define('DB_NAME', 'wordpress');
define('DB_USER', 'tu_usuario');
define('DB_PASSWORD', 'tu_contraseña');
define('DB_HOST', 'localhost');
```

Genera claves de seguridad nuevas en <https://api.wordpress.org/secret-key/1.1/salt/> y pégalas en `wp-config.php`.

### 4. Importar la base de datos (opcional)

Si dispones de un volcado SQL propio, impórtalo **desde tu equipo**, sin incluirlo en el repositorio:

```bash
mysql -u tu_usuario -p wordpress < ruta/al/volcado.sql
```

Tras importar, actualiza las URLs si el dominio cambia (por ejemplo con [WP-CLI](https://wp-cli.org/)):

```bash
wp search-replace 'https://dominio-antiguo.com' 'http://localhost' --all-tables
```

### 5. Arrancar el sitio

Abre `http://localhost/` (o la URL de tu entorno local) y completa el asistente de instalación si es una instalación nueva. Después, entra en **Apariencia → Temas** y activa **Kadence Teknei**.

## Configuración

### Clave de API de Resend

La clave **nunca debe escribirse directamente en `functions.php`** ni en ningún archivo versionado. Defínela en `wp-config.php` (que no se sube al repositorio):

```php
// wp-config.php
define('RESEND_API_KEY', 'tu_clave_aqui');
```

Y úsala en el código del tema mediante la constante:

```php
// functions.php
$api_key = defined('RESEND_API_KEY') ? RESEND_API_KEY : '';
```

### Otras constantes recomendadas en `wp-config.php`

```php
define('WP_DEBUG', false);           // true solo en desarrollo
define('DISALLOW_FILE_EDIT', true);  // desactiva el editor de archivos del panel
define('WP_POST_REVISIONS', 5);      // limita las revisiones guardadas
```

## Tema hijo `kadence-teknei`

El tema hijo hereda de **Kadence** y contiene solo las modificaciones propias.

```
wp-content/themes/kadence-teknei/
├── style.css        # Cabecera del tema hijo + estilos personalizados
├── functions.php    # Carga de estilos del padre y funciones propias
└── ...              # Plantillas y recursos adicionales
```

Reglas de trabajo:

- **No modificar** el tema `kadence` directamente: los cambios se perderían al actualizarlo.
- Todo cambio visual o de código va en `kadence-teknei`.
- Si una plantilla del padre debe alterarse, cópiala al tema hijo conservando su ruta relativa.

## Despliegue

El sitio se publica por **FTP** subiendo los archivos al hosting.

1. Conecta con el servidor FTP con tus credenciales.
2. Sube la carpeta del tema hijo a:

   ```
   /html/wordpress/wp-content/themes/kadence-teknei
   ```

   <!-- COMPLETAR: confirmar que la raíz /html/wordpress es la definitiva -->
3. En el panel de WordPress, ve a **Apariencia → Temas** y activa **Kadence Teknei**.
4. Limpia cachés (plugin de caché, navegador y CDN, si los hay).

**Comprobaciones tras el despliegue:**

- [ ] La portada carga correctamente y con los estilos esperados.
- [ ] Los menús, enlaces permanentes y formularios funcionan.
- [ ] El envío de correo (Resend) responde sin errores.
- [ ] Sin errores en el registro de PHP ni en la consola del navegador.

## Seguridad y buenas prácticas

- **Nunca** subas secretos al repositorio: claves de API, contraseñas, credenciales FTP o de base de datos. GitHub bloquea los pushes que contienen secretos conocidos (*push protection*).
- **No subas volcados SQL** (`*.sql`): contienen usuarios, correos y hashes de contraseñas. Además, GitHub avisa de archivos de más de 50 MB y rechaza los de más de 100 MB.
- Si una clave llega a un commit, **rótala** en el panel del proveedor y limpia el historial (por ejemplo con `git filter-repo`).
- Mantén WordPress, Kadence y los plugins actualizados.
- Usa contraseñas fuertes y, si es posible, autenticación en dos pasos para el panel de administración.
- Haz copias de seguridad periódicas de archivos y base de datos.

### `.gitignore` recomendado

```gitignore
# Configuración y secretos
wp-config.php
.env
*.env

# Bases de datos y copias
*.sql
*.sql.gz
*.zip
*.tar.gz

# Archivos subidos y cachés
wp-content/uploads/
wp-content/cache/
wp-content/upgrade/
wp-content/backups/
wp-content/debug.log

# Sistema y editores
.DS_Store
Thumbs.db
.idea/
.vscode/
node_modules/
```

## Flujo de trabajo con Git

```bash
# Crear una rama para el cambio
git checkout -b feature/nombre-del-cambio

# Guardar los cambios
git add .
git commit -m "feat: descripción breve del cambio"

# Subir la rama
git push -u origin feature/nombre-del-cambio
```

Convención de mensajes de commit sugerida: `feat:`, `fix:`, `style:`, `docs:`, `chore:`.

## Resolución de problemas

### `GH013: Repository rule violations` al hacer push

GitHub detectó un secreto (por ejemplo, una API key) en un commit. Soluciones:

1. Mueve la clave a `wp-config.php` y usa una constante.
2. Elimina la clave del historial con `git filter-repo --replace-text`.
3. Rota la clave en el panel del proveedor.
4. Vuelve a hacer push.

### `File ... is larger than GitHub's recommended maximum file size`

Hay archivos grandes en el repositorio (típicamente un volcado `.sql`). Quítalos del historial, añádelos al `.gitignore` y, si es imprescindible versionarlos, usa [Git LFS](https://git-lfs.com/).

### Pantalla en blanco o error 500

Activa temporalmente `WP_DEBUG` y `WP_DEBUG_LOG` en `wp-config.php` y revisa `wp-content/debug.log`.

### Los estilos del tema hijo no se aplican

Comprueba que `functions.php` del tema hijo encola correctamente el estilo del padre y el propio, y vacía las cachés.

## Roadmap

- [ ] Ajustar el diseño del tema hijo a [teknei.com](https://teknei.com/) en todas las plantillas.
- [ ] Mover todas las credenciales a `wp-config.php` / variables de entorno.
- [ ] Limpiar del historial el volcado SQL y la clave de API.
- [ ] Automatizar el despliegue (GitHub Actions + FTP/SFTP).
- [ ] Añadir copia de seguridad automática.

<!-- COMPLETAR: ajustar el roadmap a tus prioridades reales -->

## Licencia

WordPress se distribuye bajo licencia [GPL v2 o posterior](https://wordpress.org/about/license/). El tema Kadence y los demás plugins conservan sus propias licencias; consúltalas en sus respectivos directorios.

<!-- COMPLETAR: indicar la licencia del tema hijo y del código propio -->

## Créditos

- [WordPress](https://wordpress.org/)
- [Kadence WP](https://www.kadencewp.com/)
- [Resend](https://resend.com/)
- Diseño de referencia: [teknei.com](https://teknei.com/)

---

Desarrollado por **Txema** · [txemaserrano.com](https://txemaserrano.com)
