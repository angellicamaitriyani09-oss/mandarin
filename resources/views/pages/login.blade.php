    <section id="page-login" class="app-page">
      <div class="auth-container">
        <div class="auth-split-card">
          <!-- Left Visual Illustration -->
          <div class="auth-left-illustration">
            <img src="assets/images/panda-mascot.svg" alt="Mandarinku" class="auth-mascot-img">
          </div>

          <!-- Right Form Area -->
          <div class="auth-right-form">
            <span class="editorial-kicker" style="margin-bottom: 6px;">PORTAL PEMBELAJARAN MANDARINKU</span>
            <h1 class="auth-title">Masuk ke Akun Anda</h1>
            <p class="auth-subtitle">Akses materi kurikulum HSK 1–6, evaluasi, dan progres belajar Anda.</p>
            <div class="auth-divider-line"></div>

            <form id="login-form">
              <div class="form-group">
                <label for="login-email">Alamat Email</label>
                <div class="input-with-icon">
                  <input type="email" id="login-email" class="form-control" style="padding-left: 14px;" placeholder="Masukkan email Anda" value="learner@mandarinku.com" required>
                </div>
              </div>

              <div class="form-group">
                <label for="login-password">Kata Sandi</label>
                <div class="input-with-icon">
                  <input type="password" id="login-password" class="form-control" style="padding-left: 14px;" placeholder="Masukkan password" value="PandaBelajar2024!" required>
                  <span id="toggle-password-btn" class="toggle-password" style="font-size: 0.75rem; font-weight: 700;">Tampilkan</span>
                </div>
              </div>

              <button type="submit" class="btn-primary-sakura">
                <span>Masuk Sekarang</span>
                <span>→</span>
              </button>
            </form>

            <div class="auth-helper-links">
              <label style="display: flex; align-items: center; gap: 6px; font-size: 0.82rem; color: var(--text-muted); cursor: pointer;">
                <input type="checkbox" checked style="accent-color: var(--primary-pink);"> Tetap masuk
              </label>
              <a href="#" onclick="showToast('Tautan pengaturan ulang kata sandi telah dikirim ke email Anda.')">Lupa kata sandi?</a>
            </div>

            <!-- Quick Role Switcher -->
            <div class="role-quick-selector" style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 12px; padding: 14px; margin-top: 1.2rem;">
              <p style="font-weight: 700; font-size: 0.78rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 8px;">
                Pilih Peran Akses:
              </p>
              <div class="role-btns" style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                <button type="button" class="role-btn-chip selected" data-role="student" style="padding: 10px; display: flex; flex-direction: column; align-items: flex-start; gap: 2px; text-align: left;">
                  <strong style="font-size: 0.86rem;">Siswa (Pelajar)</strong>
                  <span style="font-size: 0.72rem; color: var(--text-muted);">Akses materi &amp; evaluasi</span>
                </button>
                <button type="button" class="role-btn-chip" data-role="admin" style="padding: 10px; display: flex; flex-direction: column; align-items: flex-start; gap: 2px; text-align: left;">
                  <strong style="font-size: 0.86rem;">Administrator</strong>
                  <span style="font-size: 0.72rem; color: var(--text-muted);">Kelola modul, soal &amp; laporan</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
