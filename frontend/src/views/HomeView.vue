<template>
  <div class="home-page">
    <div class="hero">
      <div class="hero-badge">
        <span class="badge">🚀 Community Q&amp;A Platform</span>
      </div>
      <h1 class="hero-title">Welcome to <span class="gradient-text">LocalMind</span></h1>
      <p class="hero-subtitle">
        A place to ask questions, share knowledge, and connect with your local community.
      </p>
      <div class="hero-actions">
        <router-link to="/register" class="btn-hero-primary">Get Started</router-link>
        <router-link to="/login" class="btn-hero-secondary">Sign In</router-link>
      </div>
    </div>

    <div class="features">
      <div class="feature-card card">
        <div class="feature-icon">💬</div>
        <h3>Ask Questions</h3>
        <p>Post your questions and get answers from your community.</p>
      </div>
      <div class="feature-card card">
        <div class="feature-icon">🌍</div>
        <h3>Local Focus</h3>
        <p>Filter questions by location to find relevant local knowledge.</p>
      </div>
      <div class="feature-card card">
        <div class="feature-icon">⭐</div>
        <h3>Save Favorites</h3>
        <p>Bookmark questions you want to revisit later.</p>
      </div>
    </div>
  </div>
</template>

<style scoped>
.home-page {
  max-width: 1100px;
  margin: 0 auto;
  padding: 3rem 1rem;
}

.hero {
  text-align: center;
  padding: 4rem 2rem;
}

.hero-badge {
  margin-bottom: 1.5rem;
}

.hero-title {
  font-size: clamp(2.5rem, 6vw, 4rem);
  font-weight: 800;
  line-height: 1.1;
  margin-bottom: 1.25rem;
}

.gradient-text {
  background: linear-gradient(135deg, #a78bfa, #7c3aed);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.hero-subtitle {
  font-size: 1.2rem;
  color: var(--text-secondary);
  max-width: 560px;
  margin: 0 auto 2.5rem;
}

.hero-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
  flex-wrap: wrap;
}

.btn-hero-primary {
  background: linear-gradient(135deg, #7c3aed, #a855f7);
  color: white;
  padding: 0.85rem 2rem;
  border-radius: 12px;
  text-decoration: none;
  font-weight: 600;
  font-size: 1.05rem;
  transition: opacity 0.2s, transform 0.2s;
}

.btn-hero-primary:hover {
  opacity: 0.9;
  transform: translateY(-2px);
}

.btn-hero-secondary {
  background: rgba(139, 92, 246, 0.1);
  color: var(--purple-400);
  padding: 0.85rem 2rem;
  border-radius: 12px;
  text-decoration: none;
  font-weight: 600;
  font-size: 1.05rem;
  border: 1px solid rgba(139, 92, 246, 0.3);
  transition: background 0.2s, transform 0.2s;
}

.btn-hero-secondary:hover {
  background: rgba(139, 92, 246, 0.2);
  transform: translateY(-2px);
}

.features {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
  gap: 1.5rem;
  margin-top: 3rem;
}

.feature-card {
  text-align: center;
  padding: 2.5rem 2rem;
}

.feature-icon {
  font-size: 2.5rem;
  margin-bottom: 1rem;
}

.feature-card h3 {
  font-size: 1.2rem;
  font-weight: 600;
  margin-bottom: 0.5rem;
}

.feature-card p {
  color: var(--text-secondary);
  font-size: 0.95rem;
}
</style>
