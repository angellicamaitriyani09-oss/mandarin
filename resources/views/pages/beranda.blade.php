    <section id="page-beranda" class="app-page active-page">
      <div class="beranda-full-container">
        <div>
          <!-- Open Hero Section (Langsung di atas kanvas hangat tanpa kotak kartu) -->
          <div class="hero-welcome-card hero-open-canvas">
            <div class="hero-content">
              <div class="kicker-inline">
                <span class="kicker-dot"></span>
                <span>KURIKULUM STANDAR HSK 1 – 6</span>
              </div>
              <h2>Kuasai Bahasa Mandarin Secara Terstruktur</h2>
              <p>Pelajari kosakata, tata bahasa, pelafalan audio penutur asli, dan urutan goresan karakter Hanzi dalam ruang belajar yang tenang dan ramah.</p>
              <div class="hero-cta-group">
                <button class="btn-hero-action" onclick="navigateTo('hsk')">
                  <svg class="btn-icon-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                  </svg>
                  <span>Jelajahi Kurikulum</span>
                  <span>→</span>
                </button>
                <button class="btn-learn-outline" onclick="navigateTo('quiz')">
                  <svg class="btn-icon-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <circle cx="12" cy="12" r="6"></circle>
                    <circle cx="12" cy="12" r="2"></circle>
                  </svg>
                  <span>Uji Kemampuan</span>
                </button>
              </div>
            </div>
            <div class="hero-mascot-wrapper">
              <img src="assets/images/panda-mascot.svg" alt="Mandarinku" class="hero-mascot-img">
            </div>
          </div>

          <!-- Warm Neutral Session Strip -->
          <div id="beranda-role-notice" class="editorial-status-bar">
            <div style="display: flex; align-items: center; gap: 12px;">
              <span class="status-icon-box" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line>
                  <line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line>
                  <line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line>
                  <line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line>
                </svg>
              </span>
              <div>
                <strong class="editorial-status-title">Sesi Pelajar Aktif</strong>
                <span class="editorial-status-desc">Seluruh progres latihan, skor kuis, dan capaian EXP tersinkronisasi ke akun Anda.</span>
              </div>
            </div>
            <div>
              <button onclick="switchUserRole('admin')" class="btn-status-dark">
                Buka Panel Pengelola →
              </button>
            </div>
          </div>

          <!-- Empat Keterampilan Bahasa (Rata kiri, stempel pastel lembut, ikon garis 18px kanan atas) -->
          <div class="section-heading-with-icon">
            <span>Empat Keterampilan Bahasa</span>
          </div>

          <div class="skill-cards-grid">
            <!-- Listening Card -->
            <div class="skill-card skill-card-listening" onclick="navigateTo('listening')">
              <div class="skill-card-top-row">
                <div class="skill-stamp skill-stamp-listening">听力</div>
                <span class="skill-corner-icon skill-icon-listening" aria-hidden="true">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                    <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                  </svg>
                </span>
              </div>
              <h3 class="skill-card-title">Listening</h3>
              <p class="skill-card-desc">Pemahaman audio percakapan penutur asli dan identifikasi intonasi empat nada.</p>
              <div class="skill-card-link">Mulai latihan →</div>
            </div>

            <!-- Speaking Card -->
            <div class="skill-card skill-card-speaking" onclick="navigateTo('speaking')">
              <div class="skill-card-top-row">
                <div class="skill-stamp skill-stamp-speaking">口语</div>
                <span class="skill-corner-icon skill-icon-speaking" aria-hidden="true">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"></path>
                    <path d="M19 10v2a7 7 0 0 1-14 0v-2"></path>
                    <line x1="12" y1="19" x2="12" y2="23"></line>
                    <line x1="8" y1="23" x2="16" y2="23"></line>
                  </svg>
                </span>
              </div>
              <h3 class="skill-card-title">Speaking</h3>
              <p class="skill-card-desc">Evaluasi pelafalan suara secara langsung dengan pengenalan ucapan berbasis AI.</p>
              <div class="skill-card-link">Mulai latihan →</div>
            </div>

            <!-- Reading Card -->
            <div class="skill-card skill-card-reading" onclick="navigateTo('reading')">
              <div class="skill-card-top-row">
                <div class="skill-stamp skill-stamp-reading">阅读</div>
                <span class="skill-corner-icon skill-icon-reading" aria-hidden="true">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                  </svg>
                </span>
              </div>
              <h3 class="skill-card-title">Reading</h3>
              <p class="skill-card-desc">Analisis teks bacaan, dialog kontekstual, dan anotasi kosakata Pinyin.</p>
              <div class="skill-card-link">Mulai latihan →</div>
            </div>

            <!-- Writing Card -->
            <div class="skill-card skill-card-writing" onclick="navigateTo('writing')">
              <div class="skill-card-top-row">
                <div class="skill-stamp skill-stamp-writing">书写</div>
                <span class="skill-corner-icon skill-icon-writing" aria-hidden="true">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 19l7-7 3 3-7 7-3-3z"></path>
                    <path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path>
                    <path d="M2 2l7.586 7.586"></path>
                    <circle cx="11" cy="11" r="2"></circle>
                  </svg>
                </span>
              </div>
              <h3 class="skill-card-title">Writing</h3>
              <p class="skill-card-desc">Latihan urutan goresan karakter Tian Zi Ge dan koreksi tata bahasa otomatis.</p>
              <div class="skill-card-link">Mulai latihan →</div>
            </div>
          </div>

          <!-- Bagian Literasi, Latihan & Referensi -->
          <div class="editorial-feature-grid">
            <div class="modern-feature-card editorial-surface-card" onclick="navigateTo('cerita')">
              <div>
                <div class="editorial-card-header">
                  <div class="kicker-inline">
                    <svg class="kicker-icon-svg" style="color: #2F855A;" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                    <span>LITERASI &amp; WACANA</span>
                  </div>
                  <span class="editorial-hanzi-mark">故事</span>
                </div>
                <h4 class="editorial-card-title">Wacana &amp; Cerita HSK 1 – 6</h4>
                <p class="editorial-card-desc">24 bacaan bertingkat lengkap dengan anotasi Pinyin, audio kalimat, dan kuis pemahaman.</p>
              </div>
              <span class="editorial-card-link">Baca Wacana →</span>
            </div>

            <div class="modern-feature-card editorial-surface-card" onclick="navigateTo('game-arena')">
              <div>
                <div class="editorial-card-header">
                  <div class="kicker-inline">
                    <svg class="kicker-icon-svg" style="color: #D9534F;" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                    <span>LATIHAN KOGNITIF</span>
                  </div>
                  <span class="editorial-hanzi-mark">练习</span>
                </div>
                <h4 class="editorial-card-title">Arena Latihan Interaktif</h4>
                <p class="editorial-card-desc">Pelatih 4 nada, penggabungan kosakata, kartu memori, dan pemetaan Pinyin–Hanzi.</p>
              </div>
              <span class="editorial-card-link">Mulai Latihan →</span>
            </div>

            <div class="modern-feature-card editorial-surface-card" onclick="navigateTo('fitur-pintar')">
              <div>
                <div class="editorial-card-header">
                  <div class="kicker-inline">
                    <svg class="kicker-icon-svg" style="color: #2B6CB0;" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                    <span>REFERENSI &amp; ANALISIS</span>
                  </div>
                  <span class="editorial-hanzi-mark">字解</span>
                </div>
                <h4 class="editorial-card-title">Anatomi Karakter &amp; Alat Studi</h4>
                <p class="editorial-card-desc">Bedah radikal Hanzi, pewarna nada otomatis, cetak lembar tulis PDF, dan kamus cepat.</p>
              </div>
              <span class="editorial-card-link">Buka Perangkat →</span>
            </div>
          </div>

          <!-- Silabus Kurikulum HSK 1 - 6 -->
          <div class="section-heading-with-icon" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <span>Silabus Kurikulum HSK 1 – 6</span>
            <button class="btn-learn-outline" style="padding: 6px 14px; font-size: 0.8rem; margin: 0;" onclick="navigateTo('hsk')">Lihat Silabus Lengkap →</button>
          </div>

          <div class="editorial-hsk-grid">
            <div class="modern-course-card editorial-hsk-card">
              <div class="hsk-level-monogram hsk-lv-1">H1</div>
              <div style="flex: 1;">
                <span class="hsk-level-meta">HSK 1 · 150 Kata</span>
                <h4 class="hsk-card-heading">Fondasi Mandarin Dasar</h4>
                <p class="hsk-card-sub">Pinyin 4 Nada · Pola 是 · Pertanyaan dasar</p>
              </div>
              <div class="hsk-card-actions">
                <button class="btn-primary-sakura" onclick="openModuleDetailPage('mod-hsk-1', 'materi')">Materi</button>
                <button class="btn-learn-outline" onclick="openModuleDetailPage('mod-hsk-1', 'contoh')">Latihan</button>
              </div>
            </div>

            <div class="modern-course-card editorial-hsk-card">
              <div class="hsk-level-monogram hsk-lv-2">H2</div>
              <div style="flex: 1;">
                <span class="hsk-level-meta">HSK 2 · 300 Kata</span>
                <h4 class="hsk-card-heading">Komunikasi Sehari-hari</h4>
                <p class="hsk-card-sub">Komparasi 比 · Progresif 在…呢 · Aspek 过</p>
              </div>
              <div class="hsk-card-actions">
                <button class="btn-primary-sakura" onclick="openModuleDetailPage('mod-hsk-2', 'materi')">Materi</button>
                <button class="btn-learn-outline" onclick="openModuleDetailPage('mod-hsk-2', 'contoh')">Latihan</button>
              </div>
            </div>

            <div class="modern-course-card editorial-hsk-card">
              <div class="hsk-level-monogram hsk-lv-3">H3</div>
              <div style="flex: 1;">
                <span class="hsk-level-meta">HSK 3 · 600 Kata</span>
                <h4 class="hsk-card-heading">Struktur Kalimat &amp; Dialog</h4>
                <p class="hsk-card-sub">Kalimat 把 · Konjungsi 虽然…但是…</p>
              </div>
              <div class="hsk-card-actions">
                <button class="btn-primary-sakura" onclick="openModuleDetailPage('mod-hsk-3', 'materi')">Materi</button>
                <button class="btn-learn-outline" onclick="openModuleDetailPage('mod-hsk-3', 'contoh')">Latihan</button>
              </div>
            </div>

            <div class="modern-course-card editorial-hsk-card">
              <div class="hsk-level-monogram hsk-lv-4">H4</div>
              <div style="flex: 1;">
                <span class="hsk-level-meta">HSK 4 · 1.200 Kata</span>
                <h4 class="hsk-card-heading">Diskusi &amp; Kalimat Pasif</h4>
                <p class="hsk-card-sub">Bentuk 被 · Pola 无论…都… · Esai pendek</p>
              </div>
              <div class="hsk-card-actions">
                <button class="btn-primary-sakura" onclick="openModuleDetailPage('mod-hsk-4', 'materi')">Materi</button>
                <button class="btn-learn-outline" onclick="openModuleDetailPage('mod-hsk-4', 'contoh')">Latihan</button>
              </div>
            </div>

            <div class="modern-course-card editorial-hsk-card">
              <div class="hsk-level-monogram hsk-lv-5">H5</div>
              <div style="flex: 1;">
                <span class="hsk-level-meta">HSK 5 · 2.500 Kata</span>
                <h4 class="hsk-card-heading">Opini &amp; Wacana Formal</h4>
                <p class="hsk-card-sub">Bahasa tulis resmi · Artikel berita &amp; bisnis</p>
              </div>
              <div class="hsk-card-actions">
                <button class="btn-primary-sakura" onclick="openModuleDetailPage('mod-hsk-5', 'materi')">Materi</button>
                <button class="btn-learn-outline" onclick="openModuleDetailPage('mod-hsk-5', 'contoh')">Latihan</button>
              </div>
            </div>

            <div class="modern-course-card editorial-hsk-card">
              <div class="hsk-level-monogram hsk-lv-6">H6</div>
              <div style="flex: 1;">
                <span class="hsk-level-meta">HSK 6 · 5.000+ Kata</span>
                <h4 class="hsk-card-heading">Kesusastraan &amp; Idiom Klasik</h4>
                <p class="hsk-card-sub">Chengyu klasik · Wacana akademik &amp; sastra</p>
              </div>
              <div class="hsk-card-actions">
                <button class="btn-primary-sakura" onclick="openModuleDetailPage('mod-hsk-6', 'materi')">Materi</button>
                <button class="btn-learn-outline" onclick="openModuleDetailPage('mod-hsk-6', 'contoh')">Latihan</button>
              </div>
            </div>
          </div>

          <!-- Progress Belajarmu, Streak, Poin & Quote Section -->
          <div class="section-heading-with-icon">
            <span>Ringkasan Capaian &amp; Target Harian</span>
          </div>

          <div class="home-stats-row" id="home-stats-dynamic-row">
            <!-- Dynamic Content injected via updateHomeDashboard() -->
          </div>

          <!-- Daily Missions & Gamification Panel -->
          <div id="beranda-daily-missions-panel" style="margin-top: 1.25rem; margin-bottom: 1.25rem;"></div>

          <!-- Adaptive Recommendation Card -->
          <div id="home-adaptive-recommendation" style="margin-top: 1rem;"></div>

          <!-- Modul Tambahan & Komentar Section -->
          <div style="margin-top: 2.5rem;" id="custom-modules-list-container"></div>
        </div>
      </div>
    </section>
