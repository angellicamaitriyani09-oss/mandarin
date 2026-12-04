    <section id="page-speaking" class="app-page">
      <!-- Header Banner -->
      <div class="module-header-banner">
        <div>
          <span class="role-badge" style="background: #e6faf7; color: #0d9488;">SPEAKING • 口语</span>
          <h2 class="module-header-title">Latih Kemampuan Berbicara Bahasa Mandarin</h2>
          <p class="module-header-desc">Berlatih berbicara dengan pengucapan nada yang akurat, percaya diri, dan lancar dalam berbagai situasi komunikasi.</p>
        </div>
        <img src="assets/images/panda-speaking.svg" alt="Speaking Banner" style="width: 110px; height: auto;">
      </div>

      <!-- Subtab Switcher: Pemisah Materi, Latihan Ucap & Simulasi Percakapan -->
      <div class="skill-subtab-bar">
        <button class="skill-subtab-btn active" id="btn-subtab-speaking-materi" onclick="switchSkillSubtab('speaking', 'materi')">
          <span>Materi Pembelajaran</span>
        </button>
        <button class="skill-subtab-btn" id="btn-subtab-speaking-latihan" onclick="switchSkillSubtab('speaking', 'latihan')">
          <span>Latihan Ucap &amp; Evaluasi AI</span>
        </button>
        <button class="skill-subtab-btn" id="btn-subtab-speaking-roleplay" onclick="switchSkillSubtab('speaking', 'roleplay')">
          <span>Simulasi Percakapan (Roleplay)</span>
        </button>
      </div>

      <!-- Container Dinamis Speaking -->
      <div id="speaking-content-container"></div>
    </section>
