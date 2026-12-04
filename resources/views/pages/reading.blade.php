    <section id="page-reading" class="app-page">
      <div class="module-header-banner">
        <div>
          <span class="role-badge" style="background: #eff6ff; color: #2563eb;">READING • 阅读</span>
          <h2 class="module-header-title">Latih Kemampuan Membaca Teks &amp; Wacana Mandarin</h2>
          <p class="module-header-desc">Pahami struktur kalimat, perluas penguasaan kosakata, dan uji pemahaman bacaan melalui wacana interaktif.</p>
        </div>
        <img src="assets/images/panda-reading.svg" alt="Reading Banner" style="width: 110px; height: auto;">
      </div>

      <!-- Subtab Switcher: Pemisah Materi & Contoh Latihan -->
      <div class="skill-subtab-bar">
        <button class="skill-subtab-btn active" id="btn-subtab-reading-materi" onclick="switchSkillSubtab('reading', 'materi')">
          <span>Materi Pembelajaran</span>
        </button>
        <button class="skill-subtab-btn" id="btn-subtab-reading-latihan" onclick="switchSkillSubtab('reading', 'latihan')">
          <span>Contoh Latihan &amp; Soal</span>
        </button>
      </div>

      <!-- Dynamic Reading Module Container -->
      <div id="reading-content-container"></div>
    </section>
