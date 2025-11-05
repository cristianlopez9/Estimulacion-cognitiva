# 🧠 Sistema de Evaluación Cognitiva Integral

## 📋 Descripción General

Este sistema de evaluación cognitiva está diseñado para evaluar diferentes dominios cognitivos a través de juegos interactivos. El sistema genera gráficas y métricas que permiten identificar áreas de fortaleza y debilidad cognitiva.

## 🎯 Dominios Cognitivos Evaluados

### 1. **Memoria Visual** 🎯
- **Juego**: `Memoria de 5 a 13 años.html` (juego de parejas)
- **Métricas**: Tiempo de respuesta, aciertos, errores
- **Dominio**: Memoria de trabajo visual, reconocimiento de patrones

### 2. **Atención Sostenida** 👁️
- **Juego**: `atencionde5a13.html`
- **Métricas**: Aciertos, omisiones, tiempo de reacción
- **Dominio**: Atención sostenida y selectiva

### 3. **Memoria Secuencial** 🔢
- **Juego**: `secuencianumerica.html`
- **Métricas**: Secuencias recordadas, nivel alcanzado, errores
- **Dominio**: Memoria secuencial y memoria de trabajo

### 4. **Percepción Visual** 🔍
- **Juego**: `Diferencias.html`
- **Métricas**: Diferencias encontradas, tiempo total
- **Dominio**: Percepción visual y atención a detalles

### 5. **Funciones Ejecutivas** 🧩
- **Juego**: `sudoku.html`
- **Métricas**: Celdas completadas, tiempo, dificultad
- **Dominio**: Planificación, organización, resolución de problemas

### 6. **Coordinación Visuomotora** 🎮
- **Juego**: `laberintoaladin.html`
- **Métricas**: Tiempo de completado, colisiones
- **Dominio**: Coordinación ojo-mano, planificación motora

### 7. **Lenguaje y Vocabulario** 📝
- **Juego**: `Completar Palabras.html`
- **Métricas**: Palabras completadas, tiempo
- **Dominio**: Comprensión verbal, vocabulario

### 8. **Memoria Auditiva** 🔊
- **Juego**: `auditiva 14 17 años.html`
- **Métricas**: Sonidos identificados, aciertos
- **Dominio**: Memoria auditiva y discriminación auditiva

## 🚀 Cómo Usar el Sistema

### **Paso 1: Acceder al Sistema**
1. Abrir `evaluacion_cognitiva.html` en un navegador web
2. El sistema mostrará 8 tarjetas de juegos diferentes

### **Paso 2: Evaluar Dominios Cognitivos**
1. Hacer clic en "Evaluar [Dominio]" para cada área que se quiera evaluar
2. Completar el juego correspondiente
3. El sistema registrará automáticamente los resultados

### **Paso 3: Revisar Resultados**
1. **Métricas Generales**: Puntuación total, juegos completados, tiempo promedio
2. **Gráfica Radar**: Visualización del perfil cognitivo completo
3. **Barras de Progreso**: Progreso en cada dominio específico

## 📊 Interpretación de Resultados

### **Puntuaciones por Dominio:**
- **90-100%**: Excelente - Funcionamiento cognitivo superior
- **75-89%**: Bueno - Funcionamiento cognitivo normal-alto
- **60-74%**: Normal - Funcionamiento cognitivo promedio
- **40-59%**: Bajo - Posible deterioro cognitivo leve
- **<40%**: Muy bajo - Posible deterioro cognitivo moderado-severo

### **Nivel Cognitivo General:**
- **Alto**: Puntuación total > 85%
- **Normal**: Puntuación total 60-85%
- **Bajo**: Puntuación total < 60%

## 🔧 Integración con Juegos Reales

### **Para Implementar Evaluación Real:**

1. **Modificar los juegos existentes** para enviar datos al sistema de evaluación
2. **Agregar funciones de seguimiento** que capturen:
   - Tiempo de respuesta
   - Número de aciertos/errores
   - Nivel de dificultad alcanzado
   - Tiempo total de juego

3. **Ejemplo de integración** (para `Memoria de 5 a 13 años.html`):
```javascript
// Al finalizar el juego
function finalizarJuego() {
    const puntuacion = (matchedPairs / totalPairs) * 100;
    const tiempo = tiempoTranscurrido;
    
    // Enviar datos al sistema de evaluación
    if (window.parent && window.parent.actualizarResultados) {
        window.parent.actualizarResultados('memoriaVisual', puntuacion, tiempo);
    }
}
```

## 📈 Tipos de Gráficas Generadas

### **1. Gráfica Radar (Principal)**
- Muestra el perfil cognitivo completo
- Permite identificar fortalezas y debilidades
- Compara todos los dominios en una sola vista

### **2. Barras de Progreso**
- Progreso visual en cada dominio
- Fácil identificación de áreas problemáticas
- Comparación rápida entre dominios

### **3. Métricas Numéricas**
- Puntuación total general
- Número de juegos completados
- Tiempo promedio de respuesta
- Nivel cognitivo clasificado

## 🎯 Aplicaciones Clínicas

### **Detección Temprana:**
- Identificar deterioro cognitivo en etapas iniciales
- Monitorear cambios cognitivos a lo largo del tiempo
- Evaluar efectividad de intervenciones

### **Evaluación Educativa:**
- Identificar necesidades de aprendizaje específicas
- Adaptar estrategias educativas al perfil cognitivo
- Monitorear progreso académico

### **Rehabilitación Cognitiva:**
- Evaluar efectividad de programas de rehabilitación
- Personalizar ejercicios según necesidades individuales
- Medir recuperación post-lesión cerebral

## 🔒 Consideraciones Éticas

1. **Consentimiento Informado**: Obtener consentimiento antes de la evaluación
2. **Confidencialidad**: Proteger la información personal del usuario
3. **Uso Responsable**: Utilizar solo para fines educativos y clínicos legítimos
4. **Interpretación Cuidadosa**: Los resultados no son diagnósticos médicos

## 🚀 Próximos Pasos

### **Mejoras Futuras:**
1. **Integración Real**: Conectar con los juegos existentes
2. **Base de Datos**: Almacenar historial de evaluaciones
3. **Reportes PDF**: Generar reportes imprimibles
4. **Comparación Normativa**: Comparar con datos de población general
5. **Alertas**: Notificaciones para deterioro significativo

### **Validación Científica:**
1. **Estudios de Confiabilidad**: Evaluar consistencia de resultados
2. **Estudios de Validez**: Comparar con instrumentos estandarizados
3. **Normas de Población**: Desarrollar estándares por edad y educación

## 📞 Soporte Técnico

Para preguntas técnicas o sugerencias de mejora:
- Revisar la documentación del código
- Verificar compatibilidad del navegador
- Asegurar que Chart.js esté cargado correctamente

---

**Nota**: Este sistema es una herramienta de evaluación y no reemplaza la evaluación profesional por parte de especialistas en neuropsicología o medicina. 