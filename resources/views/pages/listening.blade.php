    <section id="page-listening" class="app-page">
      <!-- Header Banner -->
      <div class="module-header-banner">
        <div>
          <span class="role-badge">LISTENING • 听力</span>
          <h2 class="module-header-title">Latih Kemampuan Mendengar Bahasa Mandarin</h2>
          <p class="module-header-desc">Dengarkan audio penutur asli, pahami konteks percakapan, dan jawab evaluasi pendengaran dengan tepat.</p>
        </div>
        <img src="assets/images/panda-listening.svg" alt="Listening Banner" style="width: 110px; height: auto;">
      </div>

      <!-- Subtab Switcher: Pemisah Materi & Contoh Latihan -->
      <div class="skill-subtab-bar">
        <button class="skill-subtab-btn active" id="btn-subtab-listening-materi" onclick="switchSkillSubtab('listening', 'materi')">
          <span>Materi Pembelajaran</span>
        </button>
        <button class="skill-subtab-btn" id="btn-subtab-listening-latihan" onclick="switchSkillSubtab('listening', 'latihan')">
          <span>Contoh Latihan &amp; Soal</span>
        </button>
      </div>

      <!-- Container Dinamis Listening -->
      <div id="listening-content-container"></div>
    </section>
