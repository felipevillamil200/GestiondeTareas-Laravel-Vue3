<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'

const tasks = ref([])
const keywords = ref([])
const newTaskTitle = ref('')
const selectedKeywords = ref([])
const newKeywordName = ref('')
const loading = ref(false)
const error = ref('')

const fetchTasks = async () => {
  try {
    const response = await axios.get(`${API_URL}/tasks`)
    tasks.value = response.data
  } catch (err) {
    error.value = 'Error al cargar tareas'
    console.error(err)
  }
}

const fetchKeywords = async () => {
  try {
    const response = await axios.get(`${API_URL}/keywords`)
    keywords.value = response.data
  } catch (err) {
    error.value = 'Error al cargar palabras clave'
    console.error(err)
  }
}

const createTask = async () => {
  if (!newTaskTitle.value.trim()) {
    error.value = 'El título es requerido'
    return
  }

  try {
    loading.value = true
    error.value = ''
    await axios.post(`${API_URL}/tasks`, {
      title: newTaskTitle.value,
      keyword_ids: selectedKeywords.value
    })
    newTaskTitle.value = ''
    selectedKeywords.value = []
    await fetchTasks()
  } catch (err) {
    error.value = 'Error al crear tarea'
    console.error(err)
  } finally {
    loading.value = false
  }
}

const toggleTask = async (taskId) => {
  try {
    await axios.put(`${API_URL}/tasks/${taskId}/toggle`)
    await fetchTasks()
  } catch (err) {
    error.value = 'Error al cambiar estado de tarea'
    console.error(err)
  }
}

const deleteTask = async (taskId) => {
  try {
    if (confirm('¿Seguro que deseas eliminar esta tarea?')) {
      await axios.delete(`${API_URL}/tasks/${taskId}`)
      await fetchTasks()
    }
  } catch (err) {
    error.value = 'Error al eliminar tarea'
    console.error(err)
  }
}

const createKeyword = async () => {
  if (!newKeywordName.value.trim()) {
    error.value = 'El nombre de la palabra clave es requerido'
    return
  }

  try {
    loading.value = true
    error.value = ''
    await axios.post(`${API_URL}/keywords`, {
      name: newKeywordName.value
    })
    newKeywordName.value = ''
    await fetchKeywords()
  } catch (err) {
    if (err.response?.data?.errors?.name) {
      error.value = 'Esta palabra clave ya existe'
    } else {
      error.value = 'Error al crear palabra clave'
    }
    console.error(err)
  } finally {
    loading.value = false
  }
}

const deleteKeyword = async (keywordId) => {
  try {
    if (confirm('¿Seguro que deseas eliminar esta palabra clave?')) {
      await axios.delete(`${API_URL}/keywords/${keywordId}`)
      await fetchKeywords()
    }
  } catch (err) {
    error.value = 'Error al eliminar palabra clave'
    console.error(err)
  }
}

onMounted(() => {
  fetchTasks()
  fetchKeywords()
})
</script>

<template>
  <div class="container mt-5">
    <h1 class="mb-4 text-center">Gestión de Tareas</h1>

    <div v-if="error" class="alert alert-danger alert-dismissible fade show" role="alert">
      {{ error }}
      <button type="button" class="btn-close" @click="error = ''" aria-label="Close"></button>
    </div>

    <div class="row">
      <!-- 📌 Tareas -->
      <div class="col-md-8">
        <div class="card mb-4">
          <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Nueva Tarea</h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label for="taskTitle" class="form-label">Título de la tarea</label>
              <input
                type="text"
                class="form-control"
                id="taskTitle"
                v-model="newTaskTitle"
                placeholder="Ingresa el título de la tarea"
                @keyup.enter="createTask"
              />
            </div>
            <div class="mb-3">
              <label for="taskKeywords" class="form-label">Palabras Clave</label>
              <select
                multiple
                class="form-select"
                id="taskKeywords"
                v-model="selectedKeywords"
                size="4"
              >
                <option v-for="keyword in keywords" :key="keyword.id" :value="keyword.id">
                  {{ keyword.name }}
                </option>
              </select>
              <small class="form-text text-muted">Mantén presionado Ctrl/Cmd para seleccionar múltiples</small>
            </div>
            <button
              class="btn btn-primary"
              @click="createTask"
              :disabled="loading || !newTaskTitle.trim()"
            >
              {{ loading ? 'Creando...' : 'Crear Tarea' }}
            </button>
          </div>
        </div>

        <div class="card">
          <div class="card-header bg-success text-white">
            <h5 class="mb-0">Lista de Tareas</h5>
          </div>
          <div class="card-body">
            <div v-if="tasks.length === 0" class="text-muted text-center py-4">
              No hay tareas aún. ¡Crea tu primera tarea!
            </div>
            <div v-else class="list-group">
              <div
                v-for="task in tasks"
                :key="task.id"
                class="list-group-item"
                :class="{ 'list-group-item-success': task.is_done }"
              >
                <div class="d-flex justify-content-between align-items-start">
                  <div class="flex-grow-1">
                    <h6 :class="{ 'text-decoration-line-through': task.is_done }">
                      {{ task.title }}
                    </h6>
                    <div v-if="task.keywords && task.keywords.length > 0">
                      <span
                        v-for="keyword in task.keywords"
                        :key="keyword.id"
                        class="badge bg-info text-dark me-1"
                      >
                        {{ keyword.name }}
                      </span>
                    </div>
                    <small class="text-muted">
                      Estado: {{ task.is_done ? 'Completada' : 'Pendiente' }}
                    </small>
                  </div>
                  <div>
                    <button
                      class="btn btn-sm"
                      :class="task.is_done ? 'btn-warning' : 'btn-success'"
                      @click="toggleTask(task.id)"
                    >
                      {{ task.is_done ? 'Marcar Pendiente' : 'Completar' }}
                    </button>
                    <button
                      class="btn btn-sm btn-danger ms-2"
                      @click="deleteTask(task.id)"
                    >
                      Eliminar
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 📌 Palabras Clave -->
      <div class="col-md-4">
        <div class="card">
          <div class="card-header bg-info text-white">
            <h5 class="mb-0">Palabras Clave</h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label for="keywordName" class="form-label">Nueva Palabra Clave</label>
              <input
                type="text"
                class="form-control"
                id="keywordName"
                v-model="newKeywordName"
                placeholder="Ingresa nueva keyword"
                @keyup.enter="createKeyword"
              />
            </div>
            <button
              class="btn btn-info btn-sm w-100 mb-3"
              @click="createKeyword"
              :disabled="loading || !newKeywordName.trim()"
            >
              {{ loading ? 'Creando...' : 'Crear Keyword' }}
            </button>

            <div v-if="keywords.length === 0" class="text-muted text-center">
              No hay palabras clave
            </div>
            <ul v-else class="list-group">
              <li
                v-for="keyword in keywords"
                :key="keyword.id"
                class="list-group-item d-flex justify-content-between align-items-center"
              >
                {{ keyword.name }}
                <button
                  class="btn btn-sm btn-danger"
                  @click="deleteKeyword(keyword.id)"
                >
                  Eliminar
                </button>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.list-group-item {
  transition: all 0.3s ease;
}
</style>
