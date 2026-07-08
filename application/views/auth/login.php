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
			"Data cuaca yang tepat hari ini menentukan hasil panen esok hari."
		</div>

		<div class="auth-visual-stats">
			<div>
				<strong>8</strong>
				<span>Komoditas Terpantau</span>
			</div>
			<div>
				<strong>5</strong>
				<span>Wilayah Cakupan</span>
			</div>
			<div>
				<strong>24/7</strong>
				<span>Pemantauan Cuaca</span>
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

			<h2>Selamat Datang Kembali</h2>
			<p class="subjudul">Masuk untuk memantau cuaca dan rekomendasi tanam wilayah Anda.</p>

			<?php if ($this->session->flashdata('success')) : ?>
				<div class="alert alert-sukses">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
					<span><?= $this->session->flashdata('success') ?></span>
				</div>
			<?php endif; ?>

			<?php if ($this->session->flashdata('error')) : ?>
				<div class="alert alert-error">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
					<span><?= $this->session->flashdata('error') ?></span>
				</div>
			<?php endif; ?>

			<form action="<?= base_url('auth/login') ?>" method="post" id="formLogin">
				<?= csrf_field() ?>

				<div class="grup-form">
					<label for="identifier">Username atau Email</label>
					<div class="input-dengan-ikon">
						<svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
						<input type="text" id="identifier" name="identifier" class="kontrol-form kontrol-form-ikon" placeholder="masukkan username atau email" required autofocus autocomplete="username">
					</div>
				</div>

				<div class="grup-form">
					<label for="password">Password</label>
					<div class="input-dengan-ikon">
						<svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
						<input type="password" id="password" name="password" class="kontrol-form kontrol-form-ikon kontrol-form-ikon-kanan" placeholder="masukkan password" required autocomplete="current-password">
						<button type="button" class="toggle-password" data-target="password" aria-label="Tampilkan atau sembunyikan password">
							<svg class="ikon-mata-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
							<svg class="ikon-mata-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
						</button>
					</div>
				</div>

				<button type="submit" class="btn btn-primer btn-blok">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
					Masuk ke Sistem
				</button>
			</form>

			<p class="auth-footer-link">
				Belum punya akun petani? <a href="<?= base_url('auth/register') ?>">Daftar di sini</a>
			</p>
		</div>
	</div>
</div>

<script src="<?= base_url('assets/js/auth.js') ?>"></script>
</body>
</html>
