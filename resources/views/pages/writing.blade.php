    <section id="page-writing" class="app-page">
      <div class="module-header-banner">
        <div>
          <span class="role-badge" style="background: #fff8eb; color: #d97706;">WRITING • 书写</span>
          <h2 class="module-header-title">Latih Penulisan Karakter &amp; Tata Bahasa Mandarin</h2>
          <p class="module-header-desc">Panduan animasi urutan goresan Tian Zi Ge dan pemeriksaan tata bahasa otomatis.</p>
          <div style="margin-top: 12px; display: flex; gap: 8px; flex-wrap: wrap;">
            <button type="button" class="btn-learn-outline" style="padding: 6px 14px; font-size: 0.8rem; margin: 0;" onclick="navigateTo('cetak-hanzi')">
              Cetak Lembar Latihan Tian Zi Ge (PDF)
            </button>
            <button type="button" class="btn-learn-outline" style="padding: 6px 14px; font-size: 0.8rem; margin: 0;" onclick="if(window.MandarinkuExtras) MandarinkuExtras.openLatihanTab('dictation')">
              Latihan Dikte Audio (听写)
            </button>
          </div>
        </div>
        <img src="assets/images/panda-writing.svg" alt="Writing Banner" style="width: 110px; height: auto;">
      </div>

      <!-- Subtab Switcher: Pemisah Materi & Contoh Latihan -->
      <div class="skill-subtab-bar">
        <button class="skill-subtab-btn active" id="btn-subtab-writing-materi" onclick="switchSkillSubtab('writing', 'materi')">
          <span>Materi Pembelajaran</span>
        </button>
        <button class="skill-subtab-btn" id="btn-subtab-writing-latihan" onclick="switchSkillSubtab('writing', 'latihan')">
          <span>Contoh Latihan &amp; Soal</span>
        </button>
      </div>

      <div class="writing-container-grid" id="writing-content-container"></div>
    </section>
