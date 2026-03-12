<template>
  <div class="questions-page">
    <div class="page-header">
      <h1>Community Questions</h1>
      <button class="btn-new" @click="showForm = !showForm">
        {{ showForm ? '✕ Cancel' : '+ Ask Question' }}
      </button>
    </div>

    <!-- New Question Form -->
    <div v-if="showForm" class="card new-question-form">
      <h2>Ask a New Question</h2>
      <div v-if="formError" class="error-msg">{{ formError }}</div>
      <form @submit.prevent="submitQuestion">
        <div class="form-group">
          <label>Title</label>
          <input v-model="newQ.title" type="text" placeholder="What's your question?" required />
        </div>
        <div class="form-group">
          <label>Details</label>
          <textarea v-model="newQ.content" rows="4" placeholder="Explain your question in more detail..." required></textarea>
        </div>
        <div class="form-group">
          <label>Location (optional)</label>
          <input v-model="newQ.location" type="text" placeholder="e.g. New York, NY" />
        </div>
        <button class="btn-primary" type="submit" :disabled="submitting">
          {{ submitting ? 'Posting...' : 'Post Question' }}
        </button>
      </form>
    </div>

    <!-- Search -->
    <div class="search-bar">
      <input v-model="search" type="text" placeholder="🔍 Search questions..." @input="fetchQuestions" />
      <input v-model="location" type="text" placeholder="📍 Filter by location..." @input="fetchQuestions" />
    </div>

    <!-- Questions List -->
    <div v-if="loading" class="loading">Loading questions...</div>
    <div v-else-if="questions.length === 0" class="empty-state">
      <p>No questions found. Be the first to ask!</p>
    </div>
    <div v-else class="question-list">
      <div
        v-for="question in questions"
        :key="question.id"
        class="question-card card"
        @click="$router.push(`/questions/${question.id}`)"
      >
        <div class="q-meta">
          <span class="badge">{{ question.user?.name }}</span>
          <span v-if="question.location" class="badge loc-badge">📍 {{ question.location }}</span>
          <span class="badge">💬 {{ question.responses_count }} responses</span>
        </div>
        <h3 class="q-title">{{ question.title }}</h3>
        <p class="q-content">{{ truncate(question.content) }}</p>
        <p class="q-date">{{ formatDate(question.created_at) }}</p>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="pagination" class="pagination">
      <button :disabled="pagination.current_page <= 1" @click="fetchQuestions(pagination.current_page - 1)">← Prev</button>
      <span>Page {{ pagination.current_page }} of {{ pagination.last_page }}</span>
      <button :disabled="pagination.current_page >= pagination.last_page" @click="fetchQuestions(pagination.current_page + 1)">Next →</button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/api'

const questions = ref([])
const pagination = ref(null)
const loading = ref(true)
const search = ref('')
const location = ref('')
const showForm = ref(false)
const formError = ref(null)
const submitting = ref(false)
const newQ = ref({ title: '', content: '', location: '' })

async function fetchQuestions(page = 1) {
  loading.value = true
  try {
    const { data } = await api.get('/questions', {
      params: { search: search.value, location: location.value, page }
    })
    questions.value = data.data
    pagination.value = data
  } catch {
    // handle silently
  } finally {
    loading.value = false
  }
}

async function submitQuestion() {
  formError.value = null
  submitting.value = true
  try {
    await api.post('/questions', newQ.value)
    newQ.value = { title: '', content: '', location: '' }
    showForm.value = false
    await fetchQuestions()
  } catch (e) {
    const errors = e.response?.data?.errors
    formError.value = errors ? Object.values(errors).flat().join(' ') : 'Failed to post question.'
  } finally {
    submitting.value = false
  }
}

function truncate(str, len = 150) {
  return str?.length > len ? str.slice(0, len) + '...' : str
}

function formatDate(d) {
  return new Date(d).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}

onMounted(fetchQuestions)
</script>

<style scoped>
.questions-page {
  max-width: 900px;
  margin: 0 auto;
}

.page-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 2rem;
}

.page-header h1 {
  font-size: 1.75rem;
  font-weight: 700;
  background: linear-gradient(135deg, #fff, var(--purple-400));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.btn-new {
  background: linear-gradient(135deg, #7c3aed, #a855f7);
  color: white;
  border: none;
  padding: 0.6rem 1.25rem;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 600;
  font-size: 0.9rem;
  transition: opacity 0.2s;
}

.btn-new:hover { opacity: 0.85; }

.new-question-form {
  margin-bottom: 2rem;
}

.new-question-form h2 {
  font-size: 1.2rem;
  margin-bottom: 1.5rem;
  color: var(--purple-400);
}

.search-bar {
  display: flex;
  gap: 1rem;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}

.search-bar input {
  flex: 1;
  min-width: 200px;
  background: rgba(255,255,255,0.05);
  border: 1px solid var(--border-color);
  border-radius: 10px;
  padding: 0.7rem 1rem;
  color: var(--text-primary);
  font-size: 0.95rem;
  font-family: inherit;
  transition: border-color 0.2s;
}

.search-bar input:focus {
  outline: none;
  border-color: var(--purple-500);
}

.loading, .empty-state {
  text-align: center;
  padding: 4rem;
  color: var(--text-secondary);
}

.question-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.question-card {
  cursor: pointer;
}

.q-meta {
  display: flex;
  gap: 0.5rem;
  flex-wrap: wrap;
  margin-bottom: 0.75rem;
}

.loc-badge {
  background: rgba(16, 185, 129, 0.15);
  color: #6ee7b7;
}

.q-title {
  font-size: 1.125rem;
  font-weight: 600;
  margin-bottom: 0.5rem;
  color: var(--text-primary);
}

.q-content {
  color: var(--text-secondary);
  font-size: 0.9rem;
  line-height: 1.6;
  margin-bottom: 0.75rem;
}

.q-date {
  font-size: 0.8rem;
  color: var(--text-muted);
}

.pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1.5rem;
  margin-top: 2rem;
}

.pagination button {
  background: rgba(139, 92, 246, 0.15);
  border: 1px solid var(--border-color);
  color: var(--purple-400);
  padding: 0.5rem 1rem;
  border-radius: 8px;
  cursor: pointer;
  transition: background 0.2s;
}

.pagination button:hover:not(:disabled) {
  background: rgba(139, 92, 246, 0.3);
}

.pagination button:disabled {
  opacity: 0.4;
  cursor: not-allowed;
}

.pagination span {
  color: var(--text-secondary);
  font-size: 0.9rem;
}
</style>
