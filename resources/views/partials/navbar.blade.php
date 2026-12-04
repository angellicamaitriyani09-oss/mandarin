  <!-- ==========================================================================
       TOP NAVIGATION BAR (Flat, Warm Stationery & Uncluttered Header)
       ========================================================================== -->
  <header class="main-navbar">
    <div class="nav-brand" onclick="navigateTo('beranda')">
      <img src="assets/images/sakura-logo.svg" alt="Mandarinku" class="brand-icon">
      <div>
        <div class="brand-title">Mandarinku</div>
        <div class="brand-subtitle">Belajar Bahasa Mandarin</div>
      </div>
    </div>

    <!-- Center Navigation Links (Flat, tanpa floating pill) -->
    <nav class="nav-menu" id="main-nav-menu">
      <button type="button" class="nav-item active" data-page="beranda" onclick="navigateTo('beranda')">
        <span>Beranda</span>
      </button>

      <!-- Dropdown: Materi Pembelajaran -->
      <div class="nav-dropdown-wrapper">
        <button type="button" class="nav-dropdown-btn" id="nav-btn-materi" onclick="navigateTo('hsk')">
          <span>Materi HSK</span>
          <span class="dropdown-arrow">▾</span>
        </button>
        <div class="nav-dropdown-menu">
          <div class="nav-dropdown-group-title">KURIKULUM &amp; 4 KETERAMPILAN</div>
          <button type="button" class="nav-dropdown-item" data-page="hsk" onclick="navigateTo('hsk')">
            <div class="item-text">
              <span class="item-main-title">Modul Inti HSK 1 – 6</span>
              <span class="item-desc">Silabus ringkas, tata bahasa &amp; contoh soal</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="listening" onclick="navigateTo('listening')">
            <div class="item-text">
              <span class="item-main-title">Listening (听力)</span>
              <span class="item-desc">Audio percakapan penutur asli &amp; latihan dengar</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="speaking" onclick="navigateTo('speaking')">
            <div class="item-text">
              <span class="item-main-title">Speaking (口语)</span>
              <span class="item-desc">Latihan pelafalan dengan AI Voice Recognition</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="reading" onclick="navigateTo('reading')">
            <div class="item-text">
              <span class="item-main-title">Reading (阅读)</span>
              <span class="item-desc">Teks bacaan, dialog kontekstual &amp; kosakata</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="writing" onclick="navigateTo('writing')">
            <div class="item-text">
              <span class="item-main-title">Writing (书写)</span>
              <span class="item-desc">Urutan goresan karakter &amp; koreksi kalimat</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="cerita" onclick="navigateTo('cerita')">
            <div class="item-text">
              <span class="item-main-title">Wacana &amp; Cerita HSK</span>
              <span class="item-desc">24 bacaan bertingkat, idiom &amp; uji pemahaman</span>
            </div>
          </button>
        </div>
      </div>

      <!-- Dropdown: Evaluasi -->
      <div class="nav-dropdown-wrapper">
        <button type="button" class="nav-dropdown-btn" id="nav-btn-latihan" onclick="navigateTo('quiz')">
          <span>Evaluasi</span>
          <span class="dropdown-arrow">▾</span>
        </button>
        <div class="nav-dropdown-menu">
          <div class="nav-dropdown-group-title">LATIHAN &amp; UJIAN</div>
          <button type="button" class="nav-dropdown-item" data-page="quiz" onclick="navigateTo('quiz')">
            <div class="item-text">
              <span class="item-main-title">Quiz Interaktif HSK</span>
              <span class="item-desc">Simulasi ujian berwaktu dengan pembahasan</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="bank-soal" onclick="navigateTo('bank-soal')">
            <div class="item-text">
              <span class="item-main-title">Bank Soal Terintegrasi</span>
              <span class="item-desc">Koleksi butir soal HSK 1–6 komprehensif</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="flashcard" onclick="navigateTo('flashcard')">
            <div class="item-text">
              <span class="item-main-title">Flashcard Kosakata (SRS)</span>
              <span class="item-desc">Kartu hafalan dua arah dengan Spaced Repetition</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="latihan-ekstra" onclick="if(window.MandarinkuExtras) MandarinkuExtras.openLatihanTab('scramble'); else navigateTo('latihan-ekstra');">
            <div class="item-text">
              <span class="item-main-title">Susun Kalimat &amp; Dikte Audio</span>
              <span class="item-desc">Latihan struktur kalimat &amp; dikte audio HSK 1–6</span>
            </div>
          </button>
        </div>
      </div>

      <!-- Dropdown: Game Arena -->
      <div class="nav-dropdown-wrapper">
        <button type="button" class="nav-dropdown-btn" id="nav-btn-game" onclick="navigateTo('game-arena')">
          <span>Game Arena</span>
          <span class="dropdown-arrow">▾</span>
        </button>
        <div class="nav-dropdown-menu">
          <div class="nav-dropdown-group-title">LATIHAN INTERAKTIF</div>
          <button type="button" class="nav-dropdown-item" data-page="game-arena" onclick="navigateTo('game-arena'); if(window.MandarinkuExtras) MandarinkuExtras.switchGameTab('tone');">
            <div class="item-text">
              <span class="item-main-title">Pelatih 4 Nada (四声)</span>
              <span class="item-desc">Latihan kepekaan nada 1 hingga 4</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="game-arena" onclick="navigateTo('game-arena'); if(window.MandarinkuExtras) MandarinkuExtras.switchGameTab('link');">
            <div class="item-text">
              <span class="item-main-title">Pasang Kata (组词连线)</span>
              <span class="item-desc">Gabungkan karakter menjadi kosakata utuh</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="game-arena" onclick="navigateTo('game-arena'); if(window.MandarinkuExtras) MandarinkuExtras.switchGameTab('memory');">
            <div class="item-text">
              <span class="item-main-title">Kartu Memori (4x4 – 6x6)</span>
              <span class="item-desc">Pencocokan pasangan karakter dan arti</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="game-arena" onclick="navigateTo('game-arena'); if(window.MandarinkuExtras) MandarinkuExtras.switchGameTab('pinyin_hanzi');">
            <div class="item-text">
              <span class="item-main-title">Pencocokan Pinyin – Hanzi</span>
              <span class="item-desc">Pemetaan transkripsi fonetik ke Hanzi</span>
            </div>
          </button>
        </div>
      </div>

      <!-- Dropdown: Fitur Cerdas -->
      <div class="nav-dropdown-wrapper">
        <button type="button" class="nav-dropdown-btn" id="nav-btn-fitur" onclick="navigateTo('fitur-pintar')">
          <span>Fitur Cerdas</span>
          <span class="dropdown-arrow">▾</span>
        </button>
        <div class="nav-dropdown-menu">
          <div class="nav-dropdown-group-title">PERANGKAT STUDI</div>
          <button type="button" class="nav-dropdown-item" data-page="fitur-pintar" onclick="navigateTo('fitur-pintar'); if(window.MandarinkuExtras) MandarinkuExtras.switchFiturPintarTab('anatomy');">
            <div class="item-text">
              <span class="item-main-title">Anatomi Hanzi &amp; Mnemonik</span>
              <span class="item-desc">Bedah komponen radikal dan cerita visual</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="fitur-pintar" onclick="navigateTo('fitur-pintar'); if(window.MandarinkuExtras) MandarinkuExtras.switchFiturPintarTab('colorizer');">
            <div class="item-text">
              <span class="item-main-title">Pewarna Nada Karakter</span>
              <span class="item-desc">Highlight warna otomatis per nada pinyin</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="cetak-hanzi" onclick="navigateTo('cetak-hanzi')">
            <div class="item-text">
              <span class="item-main-title">Lembar Tulis Tian Zi Ge</span>
              <span class="item-desc">Cetak PDF lembar latihan menulis karakter</span>
            </div>
          </button>
          <button type="button" class="nav-dropdown-item" data-page="fitur-pintar" onclick="navigateTo('fitur-pintar'); if(window.MandarinkuExtras) MandarinkuExtras.switchFiturPintarTab('leaderboard');">
            <div class="item-text">
              <span class="item-main-title">Papan Peringkat</span>
              <span class="item-desc">Klasemen capaian EXP dan streak belajar</span>
            </div>
          </button>
        </div>
      </div>
    </nav>

    <!-- Right Area: Kamus Ringkas + 1 CTA Unggah Modul + 1 Menu Profil Terpadu -->
    <div class="nav-profile-area" style="position: relative; display: flex; align-items: center; gap: 10px;">
      <!-- Tombol Pencarian Kamus HSK Ringkas (16px thin icon) -->
      <button type="button" class="nav-search-btn" onclick="if(window.MandarinkuExtras) MandarinkuExtras.openQuickDictModal()" title="Buka Kamus Cepat HSK 1-6 (Ctrl+K)">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <span>Kamus HSK</span>
      </button>

      <!-- Satu Tombol Aksi Utama (16px thin upload icon) -->
      <button type="button" id="btn-open-upload-modal" class="btn-primary-sakura nav-primary-cta" onclick="openUploadModal()">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
          <polyline points="17 8 12 3 7 8"></polyline>
          <line x1="12" y1="3" x2="12" y2="15"></line>
        </svg>
        <span>Unggah Modul</span>
      </button>

      <!-- Satu Tombol Menu Profil Terpadu (Menggabungkan Profil, Mode Admin, & Tema) -->
      <button type="button" class="profile-pill-btn profile-menu-trigger" onclick="toggleRoleSwitchDropdown()" title="Menu Akun, Mode &amp; Tampilan">
        <span class="profile-avatar-mini">
          <img src="assets/images/panda-mascot.svg" alt="Profil" style="width: 22px; height: 22px;">
        </span>
        <span id="nav-user-name" class="profile-trigger-name">Learner Panda</span>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
      </button>

      <!-- Unified Profile Dropdown Menu -->
      <div id="role-switch-dropdown" class="role-switch-dropdown-panel" style="display: none;">
        <div class="role-dropdown-header-meta">
          <span id="nav-user-role" class="role-status-text">SISWA</span>
          <span id="nav-role-text" class="role-sub-text">Mode Siswa</span>
          <span id="nav-role-icon" style="display:none;"></span>
          <span id="nav-role-badge-pill" style="display:none;"></span>
        </div>

        <div class="role-dropdown-heading">Peran Pengguna</div>
        <div style="display: flex; flex-direction: column; gap: 6px; margin-bottom: 10px;">
          <button type="button" onclick="switchUserRole('student'); toggleRoleSwitchDropdown();" class="role-switch-option">
            <div class="role-option-title">Mode Siswa</div>
            <div class="role-option-desc">Akses materi, wacana cerita &amp; latihan</div>
          </button>
          <button type="button" onclick="switchUserRole('admin'); toggleRoleSwitchDropdown();" class="role-switch-option">
            <div class="role-option-title">Mode Administrator</div>
            <div class="role-option-desc">Kelola modul, soal, flashcard &amp; laporan</div>
          </button>
        </div>

        <div class="role-dropdown-heading">Tampilan &amp; Navigasi</div>
        <div style="display: flex; flex-direction: column; gap: 4px;">
          <button type="button" id="theme-toggle-btn" class="dropdown-menu-action-row" onclick="toggleThemeMode()">
            <span style="display: inline-flex; align-items: center; gap: 8px;">
              <span class="theme-toggle-icon theme-icon-slot" id="theme-toggle-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
              </span>
              <span>Tampilan Layar</span>
            </span>
            <span class="theme-toggle-text dropdown-action-value" id="theme-toggle-text">Tema Gelap</span>
          </button>
          <button type="button" class="dropdown-menu-action-row" onclick="navigateTo('admin'); toggleRoleSwitchDropdown();">
            <span>Buka Panel Admin</span>
            <span class="dropdown-action-value">→</span>
          </button>
          <button type="button" class="dropdown-menu-action-row" onclick="navigateTo('profil'); toggleRoleSwitchDropdown();">
            <span>Profil &amp; Progres Saya</span>
            <span class="dropdown-action-value">→</span>
          </button>
        </div>

        <div class="role-dropdown-footer">
          <a href="javascript:void(0)" onclick="navigateTo('profil'); toggleRoleSwitchDropdown();">Pengaturan Akun</a>
          <a href="javascript:void(0)" onclick="handleLogout()" class="text-danger-link">Keluar</a>
        </div>
      </div>

      <!-- Mobile Hamburger Toggle Button -->
      <button type="button" class="mobile-menu-toggle" id="mobile-menu-toggle-btn" onclick="toggleMobileNavMenu()" aria-label="Menu Navigasi">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <div class="mobile-nav-drawer" id="mobile-nav-drawer">
    <div class="mobile-nav-header">
      <div style="display: flex; align-items: center; gap: 8px;">
        <img src="assets/images/sakura-logo.svg" alt="Mandarinku" style="width: 24px; height: 24px;">
        <span style="font-weight: 800; font-size: 1rem; color: var(--dark-text);">Mandarinku</span>
      </div>
      <button type="button" onclick="toggleMobileNavMenu()" style="background: none; border: none; font-size: 1.25rem; color: var(--text-muted); cursor: pointer;">✕</button>
    </div>

    <!-- Mobile Theme Switcher Bar -->
    <div style="padding: 12px 18px; border-bottom: 1px solid var(--card-border); display: flex; justify-content: space-between; align-items: center;">
      <span style="font-size: 0.82rem; font-weight: 700; color: var(--dark-text);">Mode Tampilan</span>
      <button type="button" onclick="toggleThemeMode()" class="theme-toggle-btn" style="margin: 0; display: inline-flex; align-items: center; gap: 6px;">
        <span class="mobile-theme-icon theme-icon-slot">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
        </span>
        <span class="mobile-theme-text">Tema Gelap</span>
      </button>
    </div>

    <div class="mobile-nav-content">
      <div class="mobile-nav-section-title">MENU UTAMA</div>
      <button type="button" class="mobile-nav-link active" data-page="beranda" onclick="navigateTo('beranda'); toggleMobileNavMenu();">
        <span>Beranda</span>
      </button>

      <div class="mobile-nav-section-title">MATERI PEMBELAJARAN</div>
      <button type="button" class="mobile-nav-link" data-page="hsk" onclick="navigateTo('hsk'); toggleMobileNavMenu();">
        <span>Modul Inti HSK 1 – 6</span>
      </button>
      <button type="button" class="mobile-nav-link" data-page="listening" onclick="navigateTo('listening'); toggleMobileNavMenu();">
        <span>Listening (Mendengar)</span>
      </button>
      <button type="button" class="mobile-nav-link" data-page="speaking" onclick="navigateTo('speaking'); toggleMobileNavMenu();">
        <span>Speaking (Berbicara AI)</span>
      </button>
      <button type="button" class="mobile-nav-link" data-page="reading" onclick="navigateTo('reading'); toggleMobileNavMenu();">
        <span>Reading (Membaca Teks)</span>
      </button>
      <button type="button" class="mobile-nav-link" data-page="writing" onclick="navigateTo('writing'); toggleMobileNavMenu();">
        <span>Writing (Menulis Hanzi)</span>
      </button>
      <button type="button" class="mobile-nav-link" data-page="cerita" onclick="navigateTo('cerita'); toggleMobileNavMenu();">
        <span>Wacana &amp; Cerita HSK</span>
      </button>

      <div class="mobile-nav-section-title">EVALUASI &amp; LATIHAN</div>
      <button type="button" class="mobile-nav-link" data-page="quiz" onclick="navigateTo('quiz'); toggleMobileNavMenu();">
        <span>Quiz HSK Interaktif</span>
      </button>
      <button type="button" class="mobile-nav-link" data-page="bank-soal" onclick="navigateTo('bank-soal'); toggleMobileNavMenu();">
        <span>Bank Soal HSK</span>
      </button>
      <button type="button" class="mobile-nav-link" data-page="flashcard" onclick="navigateTo('flashcard'); toggleMobileNavMenu();">
        <span>Flashcard Kosakata</span>
      </button>
      <button type="button" class="mobile-nav-link" data-page="latihan-ekstra" onclick="navigateTo('latihan-ekstra'); toggleMobileNavMenu();">
        <span>Susun Kalimat &amp; Dikte</span>
      </button>

      <div class="mobile-nav-section-title">GAME &amp; PERANGKAT STUDI</div>
      <button type="button" class="mobile-nav-link" data-page="game-arena" onclick="navigateTo('game-arena'); toggleMobileNavMenu();">
        <span>Arena Game Mandarin</span>
      </button>
      <button type="button" class="mobile-nav-link" data-page="fitur-pintar" onclick="navigateTo('fitur-pintar'); toggleMobileNavMenu();">
        <span>Fitur Cerdas (Anatomi &amp; Nada)</span>
      </button>
      <button type="button" class="mobile-nav-link" data-page="cetak-hanzi" onclick="navigateTo('cetak-hanzi'); toggleMobileNavMenu();">
        <span>Cetak Lembar Tian Zi Ge</span>
      </button>
      <button type="button" class="mobile-nav-link" onclick="if(window.MandarinkuExtras) MandarinkuExtras.openQuickDictModal(); toggleMobileNavMenu();">
        <span>Kamus Cepat HSK (Ctrl+K)</span>
      </button>

      <div class="mobile-nav-section-title">AKUN &amp; PENGELOLA</div>
      <button type="button" class="mobile-nav-link" data-page="profil" onclick="navigateTo('profil'); toggleMobileNavMenu();">
        <span>Profil Akun Saya</span>
      </button>
      <button type="button" class="mobile-nav-link" data-page="admin" onclick="navigateTo('admin'); toggleMobileNavMenu();">
        <span>Pusat Manajemen Admin</span>
      </button>
      <a href="admin/index.php" target="_blank" class="mobile-nav-link" style="text-decoration: none;">
        <span>Dashboard Backend Lengkap ↗</span>
      </a>
    </div>
  </div>
