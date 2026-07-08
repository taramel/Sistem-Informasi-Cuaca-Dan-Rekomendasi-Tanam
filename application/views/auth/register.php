<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= html_escape($title) ?></title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<div class="auth-shell">
	<div class="auth-visual">
		<div class="brand">
			<div class="brand-mark brand-mark-logo">
				<img src="<?= base_url('assets/img/logo.jpeg') ?>" alt="Logo SICUAT">
			</div>
			<div class="brand-text">
				<strong style="color:#fff;">SICUAT</strong>
				<span>Cuaca &amp; Rekomendasi Tanam</span>
			</div>
		</div>

		<div class="auth-visual-quote">
			"Setiap musim punya tanaman terbaiknya. Temukan yang cocok untuk lahan Anda."
		</div>

		<div class="auth-visual-stats">
			<div>
				<strong>100%</strong>
				<span>Gratis untuk Petani</span>
			</div>
			<div>
				<strong>3</strong>
				<span>Langkah Pendaftaran</span>
			</div>
		</div>
	</div>

	<div class="auth-form-area">
		<div class="auth-form-card">
			<div class="brand">
				<div class="brand-mark brand-mark-logo">
					<img src="<?= base_url('assets/img/logo.jpeg') ?>" alt="Logo SICUAT">
				</div>
				<div class="brand-text">
					<strong>SICUAT</strong>
					<span>Cuaca &amp; Rekomendasi Tanam</span>
				</div>
			</div>

			<h2>Daftar Akun Petani</h2>
			<p class="subjudul">Buat akun untuk mulai memantau cuaca dan menerima rekomendasi tanam.</p>

			<?php if ($this->session->flashdata('error')) : ?>
				<div class="alert alert-error">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
					<span><?= $this->session->flashdata('error') ?></span>
				</div>
			<?php endif; ?>

			<form action="<?= base_url('auth/proses_register') ?>" method="post">
				<?= csrf_field() ?>

				<div class="grup-form">
					<label for="nama_lengkap">Nama Lengkap</label>
					<div class="input-dengan-ikon">
						<svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
						<input type="text" id="nama_lengkap" name="nama_lengkap" class="kontrol-form kontrol-form-ikon" placeholder="nama lengkap Anda" required value="<?= set_value('nama_lengkap') ?>">
					</div>
				</div>

				<div class="baris-form">
					<div class="grup-form">
						<label for="username">Username</label>
						<div class="input-dengan-ikon">
							<svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>
							<input type="text" id="username" name="username" class="kontrol-form kontrol-form-ikon" placeholder="username unik" required value="<?= set_value('username') ?>" autocomplete="username">
						</div>
					</div>
					<div class="grup-form">
						<label for="email">Email</label>
						<div class="input-dengan-ikon">
							<svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
							<input type="email" id="email" name="email" class="kontrol-form kontrol-form-ikon" placeholder="email aktif" required value="<?= set_value('email') ?>" autocomplete="email">
						</div>
					</div>
				</div>

				<div class="baris-form">
					<div class="grup-form">
						<label for="password">Password</label>
						<div class="input-dengan-ikon">
							<svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
							<input type="password" id="password" name="password" class="kontrol-form kontrol-form-ikon kontrol-form-ikon-kanan" placeholder="minimal 6 karakter" required autocomplete="new-password">
							<button type="button" class="toggle-password" data-target="password" aria-label="Tampilkan atau sembunyikan password">
								<svg class="ikon-mata-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
								<svg class="ikon-mata-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
							</button>
						</div>
					</div>
					<div class="grup-form">
						<label for="konfirmasi_password">Konfirmasi Password</label>
						<div class="input-dengan-ikon">
							<svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
							<input type="password" id="konfirmasi_password" name="konfirmasi_password" class="kontrol-form kontrol-form-ikon kontrol-form-ikon-kanan" placeholder="ulangi password" required autocomplete="new-password">
							<button type="button" class="toggle-password" data-target="konfirmasi_password" aria-label="Tampilkan atau sembunyikan password">
								<svg class="ikon-mata-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
								<svg class="ikon-mata-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
							</button>
						</div>
					</div>
				</div>

				<div class="grup-form">
					<label for="wilayah_id">Wilayah Lahan</label>
					<select id="wilayah_id" name="wilayah_id" class="kontrol-form" required>
						<option value="">Pilih wilayah</option>
						<?php foreach ($daftar_wilayah as $id => $nama) : ?>
							<option value="<?= $id ?>"><?= html_escape($nama) ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="grup-form">
					<label for="no_telepon">No. Telepon <span class="opsional">(opsional)</span></label>
					<div class="input-dengan-ikon">
						<svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
						<input type="text" id="no_telepon" name="no_telepon" class="kontrol-form kontrol-form-ikon" placeholder="08xxxxxxxxxx" value="<?= set_value('no_telepon') ?>">
					</div>
				</div>

				<button type="submit" class="btn btn-primer btn-blok">
					Daftar Sekarang
				</button>
			</form>

			<p class="auth-footer-link">
				Sudah punya akun? <a href="<?= base_url('auth') ?>">Masuk di sini</a>
			</p>
		</div>
	</div>
</div>

<script src="<?= base_url('assets/js/auth.js') ?>"></script>
</body>
</html>
