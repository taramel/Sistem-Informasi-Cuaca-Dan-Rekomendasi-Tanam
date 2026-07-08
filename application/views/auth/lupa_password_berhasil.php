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

			<h2>Tautan Reset Dibuat</h2>
			<p class="subjudul">Tautan untuk mengatur ulang password akun <strong><?= html_escape($email) ?></strong> berhasil dibuat.</p>

			<div class="alert" style="background:#FCF0DA; color:#8A5A14; border-color:#F0DDB0; align-items:flex-start;">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-top:1px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
				<span>Mode demo: SICUAT belum terhubung ke layanan pengiriman email (SMTP) pada lingkungan ini, sehingga tautan reset ditampilkan langsung di bawah ini alih-alih dikirim ke kotak masuk email Anda. Tautan berlaku selama 1 jam.</span>
			</div>

			<div class="grup-form">
				<label>Tautan Reset Password</label>
				<div class="link-reset-box">
					<input type="text" id="linkReset" class="kontrol-form" value="<?= html_escape($link_reset) ?>" readonly>
					<button type="button" class="btn btn-garis btn-kecil" id="btnSalinLink">Salin</button>
				</div>
			</div>

			<a href="<?= html_escape($link_reset) ?>" class="btn btn-primer btn-blok">
				Buka Tautan Reset Sekarang
			</a>

			<p class="auth-footer-link">
				<a href="<?= base_url('auth') ?>">&larr; Kembali ke halaman masuk</a>
			</p>
		</div>
	</div>
</div>

<script src="<?= base_url('assets/js/auth.js') ?>"></script>
<script>
	document.getElementById('btnSalinLink').addEventListener('click', function () {
		var input = document.getElementById('linkReset');
		input.select();
		input.setSelectionRange(0, 99999);
		navigator.clipboard.writeText(input.value).then(function () {
			var btn = document.getElementById('btnSalinLink');
			var teksAsli = btn.textContent;
			btn.textContent = 'Tersalin!';
			setTimeout(function () { btn.textContent = teksAsli; }, 1800);
		});
	});
</script>
</body>
</html>
