# Aplicación Multipod en Kubernetes — Analizador de Texto (PHP)

Este proyecto implementa una aplicación simple desarrollada en PHP que cumple con los requisitos del examen de despliegue en Kubernetes. La aplicación está dividida en **frontend y backend**, se ejecuta dentro de un contenedor Docker y se despliega en un clúster Kubernetes usando un Deployment, un Service tipo NodePort y un ConfigMap.

---

# 1. Descripción de la Aplicación

La aplicación consiste en:

### ✔ Frontend (index.php)
- Muestra un formulario donde el usuario ingresa un texto.
- Envía el texto al backend mediante `fetch` (POST en formato JSON).
- Muestra el resultado procesado por el backend.
- Imprime las variables de entorno obtenidas por Kubernetes:
  - `POD_NAME` → nombre del Pod actual.
  - `NODE_NAME` → nodo donde corre el Pod.
  - `BANNER` → mensaje recibido desde un ConfigMap.

### ✔ Backend (backend.php)
- Recibe un texto JSON desde el frontend.
- Procesa y devuelve:
  - Texto original
  - Mayúsculas
  - Minúsculas
  - Número de caracteres
  - Número de palabras

---

# 2. Contenerización con Docker

La aplicación se conteneriza mediante un Dockerfile basado en `php:8.2-apache`.

### Comandos utilizados:

```bash
docker build -t rychssj/app-k8s:v1 .
docker push rychssj/app-k8s:v1
```

La imagen se encuentra disponible públicamente en Docker Hub bajo el nombre:

```
rychssj/app-k8s:v1
```

---

# 3. Arquitectura en Kubernetes

El directorio `k8s/` contiene tres manifiestos YAML requeridos por el examen:

### ✔ 3.1 ConfigMap
Se define un ConfigMap llamado `webapp-config` que contiene la variable:

```
BANNER="Bienvenido al ITM"
```

Esta variable se inyecta en los Pods y se muestra en el frontend.

---

### ✔ 3.2 Deployment

El Deployment se llama **`webapp-deploy`** y cumple con:

- **2 réplicas** (aplicación multipod)
- **Estrategia RollingUpdate**
- **Downward API** para inyectar variables:
  - `POD_NAME = metadata.name`
  - `NODE_NAME = spec.nodeName`
- Imagen utilizada:
  ```
  rychssj/app-k8s:v1
  ```

Los Pods muestran esta información en el endpoint principal `/`.

---

### ✔ 3.3 Service tipo NodePort

El Service se llama **`webapp-service`** y expone la aplicación al exterior mediante:

```
NodePort: 30080
```

Permite acceder al frontend desde:

```
http://localhost:30080/
```

---

# 4. Despliegue de la Aplicación

Desde el directorio `k8s/` se aplican los manifiestos:

```bash
kubectl apply -f configmap.yaml
kubectl apply -f deployment.yaml
kubectl apply -f service.yaml
```

---

# 5. Verificación del Funcionamiento

### ✔ Ver Pods en ejecución
```bash
kubectl get pods
```

El resultado debe mostrar dos Pods activos del Deployment.

---

### ✔ Acceso a la aplicación vía Service
```bash
kubectl port-forward svc/webapp-service 30080:80
```

Acceder a:

```
http://localhost:30080/
```

---

### ✔ Ver cada Pod por separado (para demostrar multipod)
```bash
kubectl port-forward pod/<POD1> 8081:80
kubectl port-forward pod/<POD2> 8082:80
```

Cada Pod imprime un `POD_NAME` distinto.

---

# 6. Estructura del Proyecto

```
/app
 ├── src
 │   ├── index.php
 │   └── backend.php
 ├── Dockerfile
 └── README.md

/k8s
 ├── configmap.yaml
 ├── deployment.yaml
 └── service.yaml
```

---

# 7. Tecnologías Utilizadas

- PHP 8.2 + Apache
- Docker
- Kubernetes (Kind)
- Deployments (RollingUpdate)
- Downward API
- ConfigMaps
- NodePort
- Aplicación multipod

---

# 8.
**INTEGRANTES:

LUCELY CITUK
RICARDO HERNÁNDEZ
MATIAS CAAMAL
JOAN MENA


**Docker Hub:** `rychssj`  
**Ruta del proyecto:** `C:\Kind\examen`
