# Guía de Uso - API REST Laravel

## ✅ Pasos Completados

1. ✅ Migraciones ejecutadas
2. ✅ Base de datos poblada con datos de ejemplo
3. ✅ Autoloader regenerado

## 🚀 Cómo Iniciar la API

### 1. Iniciar el servidor de desarrollo

```bash
php artisan serve
```

El servidor estará disponible en: `http://localhost:8000`

---

## 🧪 Probar los Endpoints

Puedes usar **Postman**, **Thunder Client** (extensión de VS Code), **curl**, o cualquier cliente HTTP.

### Endpoint Base
```
http://localhost:8000/api
```

---

## 📋 Endpoints Disponibles

### 1. Obtener Provincias
```http
GET http://localhost:8000/api/provincias
```

**Respuesta esperada:**
```json
{
  "success": true,
  "data": [
    {"id": 1, "name": "Lima"},
    {"id": 2, "name": "Arequipa"},
    {"id": 3, "name": "Cusco"}
  ],
  "message": "Provincias obtenidas exitosamente"
}
```

---

### 2. Obtener Distritos por Provincia
```http
GET http://localhost:8000/api/distritos/1
```

**Respuesta esperada:**
```json
{
  "success": true,
  "data": [
    {"id": 1, "name": "Miraflores", "provincia_id": 1},
    {"id": 2, "name": "San Isidro", "provincia_id": 1},
    {"id": 3, "name": "Surco", "provincia_id": 1}
  ],
  "message": "Distritos obtenidos exitosamente"
}
```

---

### 3. Obtener Regiones por Distrito
```http
GET http://localhost:8000/api/regiones/1
```

**Respuesta esperada:**
```json
{
  "success": true,
  "data": [
    {"id": 1, "name": "Miraflores - Zona A", "distrito_id": 1},
    {"id": 2, "name": "Miraflores - Zona B", "distrito_id": 1}
  ],
  "message": "Regiones obtenidas exitosamente"
}
```

---

### 4. Crear un Registro
```http
POST http://localhost:8000/api/registros
Content-Type: application/json

{
  "input1": "Mi primer registro",
  "input2": "Datos de prueba",
  "provincia_id": 1,
  "distrito_id": 1,
  "region_id": 1
}
```

**Respuesta esperada:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "input1": "Mi primer registro",
    "input2": "Datos de prueba",
    "provincia": {
      "id": 1,
      "name": "Lima"
    },
    "distrito": {
      "id": 1,
      "name": "Miraflores"
    },
    "region": {
      "id": 1,
      "name": "Miraflores - Zona A"
    },
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  },
  "message": "Registro creado exitosamente"
}
```

---

### 5. Listar Todos los Registros
```http
GET http://localhost:8000/api/registros
```

---

### 6. Obtener un Registro Específico
```http
GET http://localhost:8000/api/registros/1
```

---

### 7. Actualizar un Registro
```http
PUT http://localhost:8000/api/registros/1
Content-Type: application/json

{
  "input1": "Registro actualizado",
  "input2": "Nuevos datos",
  "provincia_id": 2,
  "distrito_id": 4,
  "region_id": 7
}
```

---

### 8. Eliminar un Registro (Soft Delete)
```http
DELETE http://localhost:8000/api/registros/1
```

**Respuesta esperada:**
```json
{
  "success": true,
  "data": null,
  "message": "Registro eliminado exitosamente"
}
```

---

## 🧪 Pruebas con cURL (Línea de Comandos)

### Obtener provincias:
```bash
curl http://localhost:8000/api/provincias
```

### Crear un registro:
```bash
curl -X POST http://localhost:8000/api/registros \
  -H "Content-Type: application/json" \
  -d "{\"input1\":\"Test\",\"input2\":\"Data\",\"provincia_id\":1,\"distrito_id\":1,\"region_id\":1}"
```

---

## ⚠️ Validaciones Implementadas

La API validará automáticamente:

1. **Campos requeridos**: `input1`, `input2`, `provincia_id`, `distrito_id`, `region_id`
2. **Máximo de caracteres**: `input1` y `input2` máximo 255 caracteres
3. **Existencia**: Valida que los IDs existan en sus respectivas tablas
4. **Relaciones jerárquicas**:
   - El `distrito_id` debe pertenecer al `provincia_id` seleccionado
   - El `region_id` debe pertenecer al `distrito_id` seleccionado

### Ejemplo de Error de Validación:
```json
{
  "success": false,
  "message": "Error de validación",
  "errors": {
    "input1": ["El campo input1 es obligatorio."],
    "distrito_id": ["El distrito seleccionado no pertenece a la provincia seleccionada."]
  }
}
```

---

## 📊 Datos de Ejemplo en la Base de Datos

### Provincias (3):
- ID 1: Lima
- ID 2: Arequipa
- ID 3: Cusco

### Distritos (9 - 3 por provincia):

**Lima (provincia_id: 1):**
- ID 1: Miraflores
- ID 2: San Isidro
- ID 3: Surco

**Arequipa (provincia_id: 2):**
- ID 4: Cayma
- ID 5: Cerro Colorado
- ID 6: Yanahuara

**Cusco (provincia_id: 3):**
- ID 7: Wanchaq
- ID 8: Santiago
- ID 9: San Sebastián

### Regiones (18 - 2 por distrito):
Cada distrito tiene Zona A y Zona B

---

## 💡 Comandos Útiles

### Ver todas las rutas:
```bash
php artisan route:list --path=api
```

### Refrescar base de datos:
```bash
php artisan migrate:fresh --seed --seeder=UbicacionSeeder
```

### Limpiar cachés:
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

---

## 🎯 Siguiente Paso

**¡Inicia el servidor ahora!**

```bash
php artisan serve
```

Luego prueba el primer endpoint en tu navegador:
```
http://localhost:8000/api/provincias
```

¡Tu API REST está lista para usar! 🚀
