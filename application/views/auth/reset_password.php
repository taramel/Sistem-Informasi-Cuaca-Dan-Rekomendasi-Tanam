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
	<div class="auth-visual auth-visual-foto">
		<div class="auth-visual-overlay"></div>
		<div class="brand">
			<div class="brand-mark brand-mark-logo">
				<img src="<?= base_url('assets/img/logo.jpeg') ?>" alt="Logo SICUAT">
			</div>
			<div class="brand-text">
				<strong style="color:#fff;">SICUAT</strong>
				<span>Cuaca &amp; Rekomendasi Tanam</span>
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

			<h2>Atur Ulang Password</h2>
			<p class="subjudul">Buat password baru untuk akun Anda.</p>

			<?php if ($this->session->flashdata('error')) : ?>
				<div class="alert alert-error">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
					<span><?= $this->session->flashdata('error') ?></span>
				</div>
			<?php endif; ?>

			<form action="<?= base_url('auth/proses_reset_password') ?>" method="post">
				<?= csrf_field() ?>
				<input type="hidden" name="token" value="<?= html_escape($token) ?>">

				<div class="grup-form">
					<label for="password_baru">Password Baru</label>
					<div class="input-dengan-ikon">
						<svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
						<input type="password" id="password_baru" name="password_baru" class="kontrol-form kontrol-form-ikon kontrol-form-ikon-kanan" placeholder="minimal 6 karakter" required autofocus autocomplete="new-password">
						<button type="button" class="toggle-password" data-target="password_baru" aria-label="Tampilkan atau sembunyikan password">
							<svg class="ikon-mata-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
							<svg class="ikon-mata-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
						</button>
					</div>
				</div>

				<div class="grup-form">
					<label for="konfirmasi_password">Konfirmasi Password Baru</label>
					<div class="input-dengan-ikon">
						<svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
						<input type="password" id="konfirmasi_password" name="konfirmasi_password" class="kontrol-form kontrol-form-ikon kontrol-form-ikon-kanan" placeholder="ulangi password baru" required autocomplete="new-password">
						<button type="button" class="toggle-password" data-target="konfirmasi_password" aria-label="Tampilkan atau sembunyikan password">
							<svg class="ikon-mata-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
							<svg class="ikon-mata-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
						</button>
					</div>
				</div>

				<button type="submit" class="btn btn-primer btn-blok">
					Simpan Password Baru
				</button>
			</form>

			<p class="auth-footer-link">
				<a href="<?= base_url('auth') ?>">&larr; Kembali ke halaman masuk</a>
			</p>
		</div>
	</div>
</div>

<script src="<?= base_url('assets/js/auth.js') ?>"></script>
</body>
</html>
