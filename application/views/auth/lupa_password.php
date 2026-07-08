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

		<div class="auth-visual-quote">
			"Setiap akun yang aman adalah langkah pertama menuju data yang terlindungi."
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

			<h2>Lupa Password</h2>
			<p class="subjudul">Masukkan email akun Anda, kami akan membuatkan tautan untuk mengatur ulang password.</p>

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

			<form action="<?= base_url('auth/proses_lupa_password') ?>" method="post">
				<?= csrf_field() ?>

				<div class="grup-form">
					<label for="email">Email</label>
					<div class="input-dengan-ikon">
						<svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
						<input type="email" id="email" name="email" class="kontrol-form kontrol-form-ikon" placeholder="email akun Anda" required autofocus>
					</div>
				</div>

				<button type="submit" class="btn btn-primer btn-blok">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
					Kirim Tautan Reset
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
