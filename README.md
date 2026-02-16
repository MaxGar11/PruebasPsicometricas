# 🧠 Sistema Web de Evaluación Psicométrica

Sistema web desarrollado para la aplicación, calificación, visualización y generación de reportes psicométricos de las pruebas **Cleaver** y **16PF**, orientado a procesos de reclutamiento, evaluación psicológica y análisis de perfiles laborales.

El sistema permite administrar usuarios, gestionar reactivos, capturar respuestas, procesar resultados automáticamente, visualizar gráficas interactivas y generar reportes PDF profesionales.

---

## 🚀 Características principales

### 🔐 Autenticación y roles
- Sistema de inicio de sesión seguro
- Panel administrativo
- Control de sesiones con expiración automática

### 👥 Gestión de usuarios
- Alta, edición y eliminación de usuarios
- Asignación de pruebas
- Seguimiento de resultados individuales

### 📝 Administración de reactivos
- CRUD completo de preguntas
- Manejo dinámico de opciones
- Control de estructura de las pruebas

### 📊 Procesamiento automático de resultados
Cálculo automático de:
- Factores primarios (16PF)
- Factores de segundo orden
- Perfiles Cleaver (Humano, Diario, Motivación, Presión)
- Normalización mediante estenes
- Interpretación automática

### 📈 Visualización gráfica
- Gráficas interactivas con Chart.js
- Visualización clara de resultados
- Representación de perfiles conductuales y psicológicos

### 📄 Generación de reportes PDF
- Reportes profesionales automatizados
- Inclusión de:
  - Datos del usuario
  - Resultados numéricos
  - Interpretaciones
  - Gráficas
- Generación estable incluso en dispositivos móviles mediante canvas ocultos dedicados al PDF

### 🗄️ Base de datos relacional
- Modelo ER normalizado
- Relaciones claras entre usuarios, respuestas, preguntas y resultados

---

## 🧱 Tecnologías utilizadas

**Frontend:**
- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- Chart.js

**Backend:**
- PHP 8
- MySQL / MariaDB

**PDF:**
- jsPDF
- html2canvas

**Servidor local:**
- XAMPP / Apache

---

## 🗃️ Estructura del sistema

```
/
├── css/
├── js/
│   ├── generar_pdf.js
│   └── graficas.js
├── includes/
│   ├── conexion.php
│   └── funciones.php
├── admin/
│   ├── usuarios.php
│   ├── preguntas.php
│   └── resultados.php
├── pruebas/
│   ├── cleaver.php
│   └── 16pf.php
├── graficas_resultados.php
└── index.php
```

---

## 🧠 Flujo del sistema

1. **Administrador** registra usuarios
2. El **usuario** realiza las pruebas psicométricas
3. El **sistema**:
   - Guarda respuestas
   - Calcula puntajes
   - Normaliza estenes
   - Determina niveles bajo / medio / alto
4. Se **muestran**:
   - Tablas de resultados
   - Gráficas interactivas
5. Se **genera**:
   - Reporte PDF automático con interpretación

---

## 🗂️ Modelo Entidad–Relación (ER)

**Entidades principales:**
- `usuarios`
- `preguntas`
- `opciones`
- `respuestas`
- `resultados`
- `estenes`
- `descripciones_16pf`

**Relaciones:**
- Un usuario → muchas respuestas
- Una pregunta → muchas opciones
- Una respuesta → un esten
- Un esten → una descripción

---

## ⚙️ Instalación

### 1️⃣ Clonar repositorio
```bash
git clone https://github.com/tu_usuario/tu_repositorio.git
```

### 2️⃣ Configurar base de datos
1. Crear una base de datos MySQL
2. Importar el archivo `.sql` incluido
3. Configurar conexión en `includes/conexion.php`:

```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "nombre_bd";
```

### 3️⃣ Ejecutar proyecto
1. Copiar carpeta en `htdocs`
2. Iniciar Apache y MySQL
3. Abrir en navegador:
```
http://localhost/tu_proyecto
```

---

## 🧪 Pruebas implementadas

### ✔ Cleaver
Evalúa el comportamiento bajo cuatro dimensiones:
- **D** - Dominancia
- **I** - Influencia
- **S** - Estabilidad
- **C** - Cumplimiento

Genera cuatro perfiles:
- Humano
- Diario
- Motivación
- Presión

### ✔ 16PF
Evalúa **16 factores primarios** y **4 factores de segundo orden**, normalizados mediante estenes, con interpretación automática.

---

## 📄 Reportes PDF

Los reportes incluyen:
- ✅ Datos del evaluado
- ✅ Resultados por factor
- ✅ Interpretación psicológica
- ✅ Gráficas
- ✅ Diseño profesional listo para impresión

---

## 🛡️ Seguridad

- Control de sesiones con expiración
- Protección de rutas internas
- Validación backend de datos

---

## 📌 Posibles mejoras futuras

- [ ] Exportación a Excel
- [ ] Panel estadístico general
- [ ] Dashboard global de resultados
- [ ] Historial comparativo por usuario
- [ ] Implementación de más pruebas psicométricas

---

## 👨‍💻 Autor

**Maximiliano García**  
Proyecto académico de desarrollo web y procesamiento psicométrico.

---

## 📝 Licencia

Este proyecto es de uso académico.

---

## 🤝 Contribuciones

Las contribuciones son bienvenidas. Por favor:
1. Haz fork del proyecto
2. Crea una rama para tu feature (`git checkout -b feature/NuevaCaracteristica`)
3. Commit tus cambios (`git commit -m 'Añadir nueva característica'`)
4. Push a la rama (`git push origin feature/NuevaCaracteristica`)
5. Abre un Pull Request

---

⭐ Si te fue útil este proyecto, ¡no olvides darle una estrella!
