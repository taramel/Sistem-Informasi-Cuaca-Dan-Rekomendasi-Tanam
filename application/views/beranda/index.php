<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= html_escape($title) ?></title>
	<meta name="description" content="SICUAT - Sistem Informasi Cuaca dan Rekomendasi Tanam. Pantau cuaca aktual dan dapatkan rekomendasi tanam berbasis data untuk pertanian yang lebih presisi.">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700;9..144,800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/beranda.css') ?>">
</head>
<body class="beranda-body">

<nav class="beranda-nav" id="berandaNav">
	<div class="beranda-nav-inner">
		<div class="beranda-nav-brand">
			<div class="brand-mark brand-mark-logo">
				<img src="<?= base_url('assets/img/logo.jpeg') ?>" alt="Logo SICUAT">
			</div>
			<span>SICUAT</span>
		</div>
		<div class="beranda-nav-links">
			<a href="#statistik">Statistik</a>
			<a href="#fitur">Fitur</a>
			<a href="#grafik">Tren Cuaca</a>
			<a href="#peta">Peta Cuaca</a>
		</div>
		<div class="beranda-nav-aksi">
			<a href="<?= base_url('auth/register') ?>" class="beranda-btn-teks">Daftar Petani</a>
			<a href="<?= base_url('auth') ?>" class="btn btn-primer">Masuk ke Sistem</a>
		</div>
	</div>
</nav>

<header class="beranda-hero">
	<div class="beranda-hero-bg">
		<!--
			Placeholder gradient. Ganti dengan foto pertanian/sawah asli:
			tambahkan <img src="..." class="beranda-hero-img"> di sini,
			atau ubah background-image pada .beranda-hero-bg di beranda.css
		-->
		<div class="beranda-hero-overlay"></div>
	</div>
	<div class="beranda-hero-konten">
		<span class="beranda-eyebrow">Sistem Informasi Cuaca dan Rekomendasi Tanam</span>
		<h1 class="beranda-hero-judul">"Data cuaca yang tepat hari ini menentukan hasil panen esok hari."</h1>
		<div class="beranda-hero-aksi">
			<a href="<?= base_url('auth/register') ?>" class="btn btn-aksen beranda-btn-besar">
				Mulai Pantau
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
			</a>
			<a href="#fitur" class="beranda-btn-garis-terang beranda-btn-besar">Pelajari Fitur</a>
		</div>
	</div>
</header>

<section class="beranda-statistik" id="statistik">
	<div class="beranda-container">
		<div class="beranda-statistik-grid">
			<div class="beranda-statistik-item reveal">
				<div class="beranda-statistik-angka"><?= $total_komoditas ?></div>
				<div class="beranda-statistik-label">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c4-1 7-5 7-10V5l-7-3-7 3v7c0 5 3 9 7 10z"/></svg>
					Komoditas Terpantau
				</div>
				<p>Mencakup padi, jagung, kedelai, cabai, dan komoditas unggulan lainnya dengan profil syarat tumbuh masing-masing.</p>
			</div>
			<div class="beranda-statistik-item reveal">
				<div class="beranda-statistik-angka"><?= $total_wilayah ?></div>
				<div class="beranda-statistik-label">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/></svg>
					Wilayah Cakupan
				</div>
				<p>Terhubung dengan data cuaca aktual berbasis koordinat untuk tiap wilayah yang terdaftar di sistem.</p>
			</div>
			<div class="beranda-statistik-item reveal">
				<div class="beranda-statistik-angka">24/7</div>
				<div class="beranda-statistik-label">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
					Pemantauan Cuaca
				</div>
				<p>Data cuaca dapat ditarik kapan saja secara real-time dari OpenWeather, tanpa batas waktu akses.</p>
			</div>
		</div>
	</div>
</section>

<section class="beranda-fitur" id="fitur">
	<div class="beranda-container">
		<div class="beranda-fitur-intro">
			<h2>Teknologi untuk Keputusan Tanam yang Lebih Tepat</h2>
			<p>Kami menggabungkan data cuaca aktual dengan profil syarat tumbuh setiap komoditas untuk memberi wawasan yang dapat langsung ditindaklanjuti.</p>
		</div>

		<div class="beranda-bento">
			<div class="beranda-bento-besar reveal">
				<svg class="beranda-bento-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/></svg>
				<h3>Cuaca Real-Time &amp; Prakiraan 5 Hari</h3>
				<p>Suhu, kelembapan, curah hujan, dan kecepatan angin ditarik langsung dari OpenWeather berdasarkan koordinat wilayah Anda, lengkap dengan prakiraan untuk 5 hari ke depan setelah Anda masuk ke sistem.</p>
				<a href="#grafik" class="beranda-link-aksen">Lihat contoh data tren cuaca <span>&darr;</span></a>
			</div>

			<div class="beranda-bento-sisi beranda-bento-aksen reveal">
				<svg class="beranda-bento-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z"/></svg>
				<h3>Rekomendasi Tanam Otomatis</h3>
				<p>Mesin rekomendasi membandingkan kondisi cuaca aktual dengan syarat tumbuh ideal setiap komoditas, menghasilkan skor kesesuaian yang diperbarui setiap kali data cuaca berubah.</p>
				<a href="<?= base_url('auth/register') ?>" class="beranda-link-aksen">Coba sekarang <span>&rarr;</span></a>
			</div>

			<div class="beranda-bento-sisi reveal">
				<svg class="beranda-bento-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 1 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
				<h3>Profil Wilayah &amp; Jenis Tanah</h3>
				<p>Setiap wilayah memiliki profil jenis tanah dominan yang turut dipertimbangkan saat menyusun rekomendasi komoditas yang paling sesuai untuk lahan Anda.</p>
			</div>

			<div class="beranda-bento-besar reveal">
				<div class="beranda-bento-peringatan-isi">
					<div>
						<svg class="beranda-bento-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
						<h3>Peringatan Cuaca Ekstrem</h3>
						<p>Notifikasi otomatis saat terdeteksi potensi banjir, kekeringan, angin kencang, atau suhu ekstrem yang berisiko mengancam fase pertumbuhan tanaman di wilayah Anda.</p>
					</div>
					<div class="beranda-bento-peringatan-badge">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="beranda-grafik" id="grafik">
	<div class="beranda-container">
		<div class="beranda-grafik-intro reveal">
			<span class="beranda-eyebrow">Data Nyata dari Sistem</span>
			<h2>Tren Cuaca 14 Hari Terakhir</h2>
			<p id="grafikPublikSubjudul">Memuat data cuaca aktual dari sistem&hellip;</p>
		</div>
		<div class="beranda-grafik-kartu reveal">
			<div id="grafikPublikLoading" class="beranda-grafik-loading">
				<div class="beranda-grafik-spinner"></div>
			</div>
			<canvas id="grafikPublikCanvas" height="100" style="display:none;"></canvas>
			<p id="grafikPublikKosong" class="beranda-grafik-kosong" style="display:none;">Belum ada data cuaca tercatat di sistem untuk ditampilkan.</p>
		</div>
	</div>
</section>

<section class="beranda-peta-preview" id="peta">
	<div class="beranda-container">
		<div class="beranda-peta-intro reveal">
			<span class="beranda-eyebrow beranda-eyebrow-gelap">Weather Intelligence Map</span>
			<h2>Lihat Kondisi Cuaca Seluruh Wilayah dalam Satu Peta</h2>
			<p>Marker cuaca aktual seluruh wilayah cakupan SICUAT. Masuk ke sistem untuk membuka peta lengkap dengan skor kelayakan tanam, heatmap, dan rekomendasi komoditas per wilayah.</p>
		</div>
		<div class="beranda-peta-shell reveal">
			<div id="petaPublikKanvas" class="beranda-peta-kanvas"></div>
			<div id="petaPublikLoading" class="beranda-peta-loading">
				<div class="beranda-grafik-spinner"></div>
			</div>
		</div>
		<div class="beranda-peta-cta">
			<a href="<?= base_url('auth') ?>" class="btn btn-aksen">Masuk untuk Peta Intelijen Lengkap</a>
		</div>
	</div>
</section>

<section class="beranda-cta">
	<div class="beranda-container">
		<div class="beranda-cta-card">
			<div class="beranda-cta-deco beranda-cta-deco-1"></div>
			<div class="beranda-cta-deco beranda-cta-deco-2"></div>
			<div class="beranda-cta-isi">
				<h2>Siap Menuju Pertanian yang Lebih Presisi?</h2>
				<p>Daftar sebagai petani untuk memantau cuaca wilayah Anda dan menerima rekomendasi tanam berbasis data, kapan saja.</p>
				<div class="beranda-cta-aksi">
					<a href="<?= base_url('auth/register') ?>" class="btn btn-aksen beranda-btn-besar">Daftar Sebagai Petani</a>
					<a href="<?= base_url('auth') ?>" class="beranda-btn-garis-terang beranda-btn-besar">Sudah Punya Akun? Masuk</a>
				</div>
			</div>
		</div>
	</div>
</section>

<footer class="beranda-footer">
	<div class="beranda-container beranda-footer-inner">
		<div class="beranda-nav-brand">
			<div class="brand-mark brand-mark-logo">
				<img src="<?= base_url('assets/img/logo.jpeg') ?>" alt="Logo SICUAT">
			</div>
			<span>SICUAT</span>
		</div>
		<p>&copy; <?= date('Y') ?> SICUAT. Presisi Cuaca, Harapan Panen.</p>
	</div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script>
	window.SICUAT_BASE_URL = '<?= base_url() ?>';
</script>
<script src="<?= base_url('assets/js/beranda.js') ?>"></script>
</body>
</html>
