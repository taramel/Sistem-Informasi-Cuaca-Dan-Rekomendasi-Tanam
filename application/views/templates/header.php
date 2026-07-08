<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= isset($title) ? html_escape($title) : 'SICUAT' ?></title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="app-shell">

	<aside class="sidebar">
		<div class="brand">
			<div class="brand-mark brand-mark-logo">
				<img src="<?= base_url('assets/img/logo.jpeg') ?>" alt="Logo SICUAT">
			</div>
			<div class="brand-text">
				<strong>SICUAT</strong>
				<span>Cuaca &amp; Rekomendasi Tanam</span>
			</div>
		</div>

		<nav>
			<div class="nav-group">
				<div class="nav-label">Utama</div>
				<a href="<?= base_url('dashboard') ?>" class="nav-item <?= (uri_string() === 'dashboard' || uri_string() === '') ? 'aktif' : '' ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
					Dashboard
				</a>
				<a href="<?= base_url('peta') ?>" class="nav-item <?= strpos(uri_string(), 'peta') === 0 ? 'aktif' : '' ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
					Peta Intelijen Cuaca
				</a>
				<a href="<?= base_url('siku') ?>" class="nav-item <?= strpos(uri_string(), 'siku') === 0 ? 'aktif' : '' ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
					Asisten AI (SIKU)
				</a>
			</div>

			<div class="nav-group">
				<div class="nav-label">Cuaca &amp; Rekomendasi</div>

				<a href="<?= base_url('cuaca') ?>" class="nav-item <?= strpos(uri_string(), 'cuaca') === 0 ? 'aktif' : '' ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19a4.5 4.5 0 0 0 0-9 6 6 0 0 0-11.4-2A5 5 0 0 0 5.5 19h12z"/></svg>
					Data Cuaca
				</a>

				<a href="<?= base_url('rekomendasi') ?>" class="nav-item <?= strpos(uri_string(), 'rekomendasi') === 0 ? 'aktif' : '' ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z"/></svg>
					Rekomendasi Tanam
				</a>

				<a href="<?= base_url('komoditas') ?>" class="nav-item <?= strpos(uri_string(), 'komoditas') === 0 ? 'aktif' : '' ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c4-1 7-5 7-10V5l-7-3-7 3v7c0 5 3 9 7 10z"/></svg>
					Komoditas Tanaman
				</a>

				<a href="<?= base_url('peringatan') ?>" class="nav-item <?= strpos(uri_string(), 'peringatan') === 0 ? 'aktif' : '' ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
					Peringatan Cuaca
					<?php if ($this->jumlah_peringatan_aktif_global > 0) : ?>
						<span class="nav-badge"><?= $this->jumlah_peringatan_aktif_global ?></span>
					<?php endif; ?>
				</a>
			</div>

			<div class="nav-group">
				<div class="nav-label">Lahan &amp; Edukasi</div>

				<a href="<?= base_url('lahan') ?>" class="nav-item <?= strpos(uri_string(), 'lahan') === 0 ? 'aktif' : '' ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 22h20"/><path d="M4 22V12l8-8 8 8v10"/><path d="M9 22v-6h6v6"/></svg>
					<?= ($this->session->userdata('role') === 'petani') ? 'Lahan Saya' : 'Data Lahan' ?>
				</a>

				<a href="<?= base_url('artikel') ?>" class="nav-item <?= strpos(uri_string(), 'artikel') === 0 ? 'aktif' : '' ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
					Artikel Edukasi
				</a>
			</div>

			<?php if ($this->session->userdata('role') === 'admin') : ?>
			<div class="nav-group">
				<div class="nav-label">Administrasi</div>

				<a href="<?= base_url('wilayah') ?>" class="nav-item <?= strpos(uri_string(), 'wilayah') === 0 ? 'aktif' : '' ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 1 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
					Data Wilayah
				</a>

				<a href="<?= base_url('pengguna') ?>" class="nav-item <?= strpos(uri_string(), 'pengguna') === 0 ? 'aktif' : '' ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
					Manajemen Pengguna
				</a>

				<a href="<?= base_url('log_aktivitas') ?>" class="nav-item <?= strpos(uri_string(), 'log_aktivitas') === 0 ? 'aktif' : '' ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/></svg>
					Log Aktivitas
				</a>
			</div>
			<?php endif; ?>

			<?php if ($this->session->userdata('role') === 'admin') : ?>
			<div class="nav-group">
				<div class="nav-label">Perangkat Analisis</div>
				<a href="<?= base_url('cuaca/grafik') ?>" class="nav-item <?= strpos(uri_string(), 'cuaca/grafik') === 0 ? 'aktif' : '' ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"/></svg>
					Grafik Tren Cuaca
				</a>
			</div>
			<?php endif; ?>
		</nav>

		<div class="sidebar-footer">
			<a href="<?= base_url('logout') ?>" class="nav-item" data-confirm="Apakah Anda yakin ingin keluar?">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
				Keluar
			</a>
		</div>
	</aside>

	<div class="main-area">
		<header class="topbar">
			<div class="topbar-judul">
				<button class="btn-menu-mobile" data-toggle-sidebar aria-label="Buka menu">
					<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
				</button>
				<h1><?= isset($heading) ? html_escape($heading) : '' ?></h1>
			</div>

			<div class="user-chip" data-toggle-dropdown>
				<div class="avatar">
					<?php if (!empty($this->session->userdata('foto'))) : ?>
						<img src="<?= base_url($this->session->userdata('foto')) ?>" alt="Foto profil">
					<?php else : ?>
						<?= strtoupper(substr($this->session->userdata('nama_lengkap'), 0, 1)) ?>
					<?php endif; ?>
				</div>
				<div class="user-chip-info">
					<strong><?= html_escape($this->session->userdata('nama_lengkap')) ?></strong>
					<span><?= ucfirst($this->session->userdata('role')) ?></span>
				</div>

				<div class="dropdown-menu">
					<a href="<?= base_url('profil') ?>">
						<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
						Profil Saya
					</a>
					<div class="pemisah"></div>
					<a href="<?= base_url('logout') ?>" data-confirm="Apakah Anda yakin ingin keluar?">
						<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
						Keluar
					</a>
				</div>
			</div>
		</header>

		<main class="content">
			<?php if ($this->session->flashdata('success')) : ?>
				<div class="alert alert-sukses" data-auto-hide>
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
