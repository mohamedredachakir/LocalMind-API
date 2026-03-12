<template>
  <div class="detail-page">
    <button class="btn-back" @click="$router.back()">← Back</button>

    <div v-if="loading" class="loading">Loading...</div>
    <div v-else-if="question">
      <div class="card question-detail">
        <div class="q-meta">
          <span class="badge">{{ question.user?.name }}</span>
          <span v-if="question.location" class="badge loc-badge">📍 {{ question.location }}</span>
          <span class="badge">{{ formatDate(question.created_at) }}</span>
        </div>
        <h1 class="q-title">{{ question.title }}</h1>
        <p class="q-content">{{ question.content }}</p>

        <div class="q-actions">
          <button class="btn-fav" @click="toggleFavorite">
            ⭐ {{ favoriteMsg }}
          </button>
          <button v-if="canEdit" class="btn-delete" @click="deleteQuestion">
            🗑 Delete
          </button>
        </div>
      </div>

      <!-- Responses -->
      <div class="responses-section">
        <h2 class="section-title">{{ question.responses?.length || 0 }} Responses</h2>

        <div v-if="question.responses?.length === 0" class="empty-state">
          No responses yet. Be the first to answer!
        </div>

        <div v-for="response in question.responses" :key="response.id" class="card response-card">
          <div class="r-meta">
            <span class="badge">{{ response.user?.name }}</span>
            <span class="r-date">{{ formatDate(response.created_at) }}</span>
          </div>
          <p class="r-content">{{ response.content }}</p>
        </div>

        <!-- Add Response -->
        <div class="card add-response">
          <h3>Your Answer</h3>
          <div v-if="respError" class="error-msg">{{ respError }}</div>
          <form @submit.prevent="submitResponse">
            <div class="form-group">
              <textarea v-model="respContent" rows="4" placeholder="Write your response..." required></textarea>
            </div>
            <button class="btn-primary" type="submit" :disabled="submitting">
              {{ submitting ? 'Posting...' : 'Post Response' }}
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import api from '../services/api'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()

const question = ref(null)
const loading = ref(true)
const respContent = ref('')
const respError = ref(null)
const submitting = ref(false)
const favoriteMsg = ref('Add to Favorites')

const canEdit = computed(() =>
  auth.user?.id === question.value?.user_id || auth.user?.role === 'admin'
)

async function fetchQuestion() {
  loading.value = true
  try {
    const { data } = await api.get(`/questions/${route.params.id}`)
    question.value = data
  } finally {
    loading.value = false
  }
}

async function submitResponse() {
  respError.value = null
  submitting.value = true
  try {
    const { data } = await api.post(`/questions/${route.params.id}/responses`, { content: respContent.value })
    question.value.responses.push(data)
    respContent.value = ''
  } catch (e) {
    respError.value = e.response?.data?.message || 'Failed to post response.'
  } finally {
    submitting.value = false
  }
}

async function toggleFavorite() {
  try {
    const { data } = await api.post(`/questions/${route.params.id}/favorite`)
    favoriteMsg.value = data.message
  } catch {
    favoriteMsg.value = 'Error toggling favorite'
  }
}

async function deleteQuestion() {
  if (!confirm('Delete this question?')) return
  await api.delete(`/questions/${route.params.id}`)
  router.push('/questions')
}

function formatDate(d) {
  return new Date(d).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}

onMounted(fetchQuestion)
</script>

<style scoped>
.detail-page {
  max-width: 860px;
  margin: 0 auto;
}

.btn-back {
  background: transparent;
  border: 1px solid var(--border-color);
  color: var(--text-secondary);
  padding: 0.5rem 1rem;
  border-radius: 8px;
  cursor: pointer;
  margin-bottom: 1.5rem;
  transition: border-color 0.2s;
}

.btn-back:hover {
  border-color: var(--purple-400);
  color: var(--purple-400);
}

.question-detail .q-meta {
  display: flex;
  gap: 0.5rem;
  margin-bottom: 1rem;
  flex-wrap: wrap;
}

.loc-badge {
  background: rgba(16, 185, 129, 0.15);
  color: #6ee7b7;
}

.q-title {
  font-size: 1.6rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

.q-content {
  color: var(--text-secondary);
  line-height: 1.8;
  white-space: pre-wrap;
}

.q-actions {
  display: flex;
  gap: 1rem;
  margin-top: 1.5rem;
}

.btn-fav {
  background: rgba(234, 179, 8, 0.1);
  border: 1px solid rgba(234, 179, 8, 0.3);
  color: #fbbf24;
  padding: 0.5rem 1rem;
  border-radius: 8px;
  cursor: pointer;
  transition: background 0.2s;
  font-size: 0.875rem;
}

.btn-fav:hover { background: rgba(234, 179, 8, 0.2); }

.btn-delete {
  background: rgba(239, 68, 68, 0.1);
  border: 1px solid rgba(239, 68, 68, 0.3);
  color: #f87171;
  padding: 0.5rem 1rem;
  border-radius: 8px;
  cursor: pointer;
  transition: background 0.2s;
  font-size: 0.875rem;
}

.btn-delete:hover { background: rgba(239, 68, 68, 0.2); }

.responses-section {
  margin-top: 2rem;
}

.section-title {
  font-size: 1.2rem;
  font-weight: 600;
  margin-bottom: 1.25rem;
  color: var(--purple-400);
}

.response-card {
  margin-bottom: 1rem;
}

.r-meta {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-bottom: 0.75rem;
}

.r-date {
  font-size: 0.8rem;
  color: var(--text-muted);
}

.r-content {
  color: var(--text-secondary);
  line-height: 1.7;
  white-space: pre-wrap;
}

.add-response {
  margin-top: 1.5rem;
}

.add-response h3 {
  font-size: 1.1rem;
  font-weight: 600;
  margin-bottom: 1.25rem;
}

.loading, .empty-state {
  text-align: center;
  padding: 3rem;
  color: var(--text-secondary);
}
</style>
