<?php $heading = 'Dashboard'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Selamat Datang</span>
	<h2>Halo, <?= html_escape(explode(' ', $this->session->userdata('nama_lengkap'))[0]) ?></h2>
	<p>Berikut kondisi cuaca terkini dan rekomendasi tanam terbaik untuk lahan Anda hari ini.</p>
</div>

<?php if (!empty($peringatan_aktif)) : ?>
	<?php foreach ($peringatan_aktif as $p) : ?>
		<div class="banner-peringatan banner-peringatan-<?= $p['tingkat_bahaya'] ?>">
			<div class="banner-peringatan-ikon">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
			</div>
			<div class="banner-peringatan-isi">
				<div class="banner-peringatan-header">
					<strong><?= html_escape($p['judul']) ?></strong>
					<?= badge_tingkat_bahaya($p['tingkat_bahaya']) ?>
				</div>
				<p><?= html_escape($p['deskripsi']) ?></p>
			</div>
			<a href="<?= base_url('peringatan/detail/' . $p['id']) ?>" class="banner-peringatan-btn">Lihat Detail</a>
		</div>
	<?php endforeach; ?>
<?php endif; ?>

<?php if ($cuaca_hari_ini) : $badge = badge_kondisi_langit($cuaca_hari_ini['kondisi_langit']); ?>
<div class="weather-hero weather-hero-bg-<?= $cuaca_hari_ini['kondisi_langit'] ?>" id="weatherHeroContainer" data-wilayah-nama="<?= html_escape(isset($wilayah_saya['nama_wilayah']) ? $wilayah_saya['nama_wilayah'] : 'Wilayah belum diatur') ?>">
	<button type="button" id="btnRefreshHero" class="weather-hero-btn-refresh" title="Tarik data cuaca terkini dari OpenWeather (real-time)" aria-label="Muat ulang data cuaca secara real-time">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10"/><path d="M20.49 15a9 9 0 0 1-14.85 3.36L1 14"/></svg>
	</button>
	<div class="weather-hero-grid">
		<div class="weather-hero-utama">
			<div>
				<div class="weather-hero-label-wilayah">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 1 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
					<span id="heroWilayahTanggal"><?= html_escape(isset($wilayah_saya['nama_wilayah']) ? $wilayah_saya['nama_wilayah'] : 'Wilayah belum diatur') ?> &middot; <?= tanggal_indo($cuaca_hari_ini['tanggal']) ?></span>
				</div>

				<div class="weather-hero-suhu-row">
					<div class="weather-hero-suhu" id="heroSuhu"><?= format_angka($cuaca_hari_ini['suhu_rata'], 0) ?><sup>&deg;C</sup></div>
				</div>
				<div class="weather-hero-kondisi-text" id="heroKondisiLabel"><?= $badge['label'] ?></div>
				<div class="weather-hero-deskripsi-singkat" id="heroDeskripsiSingkat">Rentang suhu hari ini <?= format_angka($cuaca_hari_ini['suhu_min'], 1) ?>&deg; &ndash; <?= format_angka($cuaca_hari_ini['suhu_max'], 1) ?>&deg;C</div>
			</div>

			<div class="weather-hero-metrik-row">
				<div class="weather-hero-metrik">
					<div class="weather-hero-metrik-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 16.3c-1.7 0-3-1.3-3-3 0-1.5 1-2.7 2.5-3 0-2.7 2.2-5 5-5 2.2 0 4 1.4 4.7 3.3.4-.2.9-.3 1.3-.3 1.7 0 3 1.3 3 3s-1.3 3-3 3H7Z"/></svg></div>
					<div>
						<div class="weather-hero-metrik-label">Kelembapan</div>
						<div class="weather-hero-metrik-nilai" id="heroKelembapan"><?= format_angka($cuaca_hari_ini['kelembapan'], 0) ?>%</div>
					</div>
				</div>
				<div class="weather-hero-metrik">
					<div class="weather-hero-metrik-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19a4.5 4.5 0 0 0 0-9 6 6 0 0 0-11.4-2A5 5 0 0 0 5.5 19h12z"/></svg></div>
					<div>
						<div class="weather-hero-metrik-label">Curah Hujan</div>
						<div class="weather-hero-metrik-nilai" id="heroCurahHujan"><?= format_angka($cuaca_hari_ini['curah_hujan'], 1) ?> mm</div>
					</div>
				</div>
				<div class="weather-hero-metrik" id="heroMetrikAngin" style="<?= empty($cuaca_hari_ini['kecepatan_angin']) ? 'display:none;' : '' ?>">
					<div class="weather-hero-metrik-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.6 4.6a2 2 0 1 1 2 3.4H2"/><path d="M12.6 19.4a2 2 0 1 0 2-3.4H2"/><path d="M17.6 7.6a2 2 0 1 1 2 3.4H2"/></svg></div>
					<div>
						<div class="weather-hero-metrik-label">Angin</div>
						<div class="weather-hero-metrik-nilai" id="heroAngin"><?= format_angka($cuaca_hari_ini['kecepatan_angin'], 0) ?> km/j</div>
					</div>
				</div>
			</div>
		</div>

		<div class="weather-hero-ilustrasi-wrap" id="heroIlustrasiWrap">
			<?= $this->load->view('templates/ilustrasi_cuaca', array('kondisi' => $cuaca_hari_ini['kondisi_langit']), true) ?>
		</div>
	</div>
</div>

<div class="kartu" style="margin-bottom:24px; overflow:hidden;" id="kartuInsightHero">
	<div class="kartu-header">
		<div>
			<h3>Insight Cuaca &amp; Pertanian Hari Ini</h3>
			<p>Dihasilkan otomatis dari kondisi cuaca aktual wilayah Anda</p>
		</div>
		<div id="skorKelayakanWrap">
		<?php if ($skor_kelayakan['skor'] !== null) : ?>
			<div class="skor-kelayakan-mini" style="margin:0;">
				<div class="skor-kelayakan-angka"><?= round($skor_kelayakan['skor']) ?></div>
				<div>
					<div class="skor-kelayakan-label"><?= $skor_kelayakan['label'] ?></div>
					<div class="teks-pudar teks-kecil">Rata-rata skor kelayakan tanam</div>
				</div>
			</div>
		<?php endif; ?>
		</div>
	</div>
	<div class="kartu-padding" style="padding-top:8px; padding-bottom:8px;" id="daftarInsightHero">
		<?php if (!empty($insight_utama)) : ?>
			<?php foreach ($insight_utama as $insight) : ?>
				<div class="insight-item">
					<div class="insight-ikon insight-ikon-<?= $insight['tipe'] ?>">
						<?php if ($insight['ikon'] === 'thermometer') : ?>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4v10.5a4 4 0 1 1-4 0V4a2 2 0 1 1 4 0Z"/></svg>
						<?php elseif ($insight['ikon'] === 'cloud-rain') : ?>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 14.5a4.5 4.5 0 0 0 0-9 6 6 0 0 0-11.4-2A5 5 0 0 0 5.5 14.5h12z"/><line x1="9" y1="18" x2="9" y2="21"/><line x1="14" y1="18" x2="14" y2="21"/></svg>
						<?php elseif ($insight['ikon'] === 'droplets') : ?>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 16.3c-1.7 0-3-1.3-3-3 0-1.5 1-2.7 2.5-3 0-2.7 2.2-5 5-5 2.2 0 4 1.4 4.7 3.3.4-.2.9-.3 1.3-.3 1.7 0 3 1.3 3 3s-1.3 3-3 3H7Z"/></svg>
						<?php elseif ($insight['ikon'] === 'sparkles') : ?>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l1.5 4.5L18 8l-4.5 1.5L12 14l-1.5-4.5L6 8l4.5-1.5L12 2z"/><path d="M5 17l.8 2.2L8 20l-2.2.8L5 23l-.8-2.2L2 20l2.2-.8L5 17z"/></svg>
						<?php elseif ($insight['ikon'] === 'sun') : ?>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/></svg>
						<?php else : ?>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
						<?php endif; ?>
					</div>
					<div class="insight-teks"><?= html_escape($insight['teks']) ?></div>
				</div>
			<?php endforeach; ?>
		<?php else : ?>
			<p class="teks-pudar teks-kecil" style="padding:14px 0;">Insight akan muncul setelah data cuaca wilayah Anda tersedia.</p>
		<?php endif; ?>
	</div>
</div>

<?php if (!empty($prakiraan_5_hari['berhasil']) && !empty($prakiraan_5_hari['data'])) : ?>
<div class="kartu kartu-padding" style="margin-bottom:24px;">
	<div class="flex-antara" style="margin-bottom:14px;">
		<h3 style="font-size:14px; color:var(--warna-primer);">Prakiraan 5 Hari</h3>
		<span class="teks-pudar teks-kecil">Sumber: OpenWeatherMap</span>
	</div>
	<div class="prakiraan-strip">
		<?php foreach ($prakiraan_5_hari['data'] as $idx => $p) : ?>
			<div class="kartu-prakiraan">
				<div class="kartu-prakiraan-hari"><?= $idx === 0 ? 'Hari Ini' : date('D, d/m', strtotime($p['tanggal'])) ?></div>
				<div class="kartu-prakiraan-ikon"><?= $this->load->view('templates/ilustrasi_cuaca', array('kondisi' => $p['kondisi_langit']), true) ?></div>
				<div class="kartu-prakiraan-suhu"><?= round($p['suhu_max']) ?>&deg; <span><?= round($p['suhu_min']) ?>&deg;</span></div>
				<div class="kartu-prakiraan-hujan"><?= format_angka($p['curah_hujan'], 0) ?> mm hujan</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
<?php endif; ?>

<?php else : ?>
	<div class="kartu kartu-padding kosong" style="margin-bottom:24px;">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19a4.5 4.5 0 0 0 0-9 6 6 0 0 0-11.4-2A5 5 0 0 0 5.5 19h12z"/></svg>
		<h4>Belum ada data cuaca</h4>
		<p>Data cuaca untuk wilayah Anda belum tersedia. Minta administrator untuk melakukan sinkronisasi.</p>
	</div>
<?php endif; ?>

<div style="display:grid; grid-template-columns: 320px 1fr; gap:20px; align-items:start;">

	<div>
		<div class="kartu kartu-padding">
			<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:12px;">Lahan Saya</h3>
			<?php if (!empty($lahan_saya)) : ?>
				<?php foreach (array_slice($lahan_saya, 0, 3) as $l) : ?>
					<a href="<?= base_url('lahan/detail/' . $l['id']) ?>" class="flex-antara" style="padding:10px 0; border-bottom:1px solid var(--warna-garis); text-decoration:none; color:inherit;">
						<div>
							<div style="font-size:13px; font-weight:600;"><?= html_escape($l['nama_lahan']) ?></div>
							<div class="teks-pudar teks-kecil"><?= html_escape($l['nama_komoditas'] ?: 'Belum ditanami') ?></div>
						</div>
						<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
					</a>
				<?php endforeach; ?>
				<a href="<?= base_url('lahan') ?>" class="btn btn-garis btn-kecil btn-blok" style="margin-top:12px;">Lihat Semua Lahan</a>
			<?php else : ?>
				<p class="teks-pudar teks-kecil" style="margin-bottom:12px;">Anda belum menambahkan data lahan.</p>
				<a href="<?= base_url('lahan/tambah') ?>" class="btn btn-aksen btn-kecil btn-blok">Tambah Lahan</a>
			<?php endif; ?>
		</div>
	</div>

	<div>
		<div class="kartu">
			<div class="kartu-header">
				<div>
					<h3>Rekomendasi Tanam Terbaik</h3>
					<p>Disesuaikan dengan kondisi cuaca wilayah Anda hari ini</p>
				</div>
				<a href="<?= base_url('rekomendasi') ?>" class="btn btn-garis btn-kecil">Lihat Semua</a>
			</div>
			<div class="kartu-padding">
				<?php if (!empty($rekomendasi_terbaik)) : ?>
					<div class="grid-komoditas">
						<?php foreach ($rekomendasi_terbaik as $r) : ?>
							<div class="kartu-komoditas">
								<div class="gauge-kelopak" data-skor="<?= $r['skor_total'] ?>">
									<svg viewBox="0 0 84 84">
										<circle class="gauge-kelopak-track" cx="42" cy="42" r="34"/>
										<circle class="gauge-kelopak-nilai" cx="42" cy="42" r="34"/>
									</svg>
									<div class="gauge-kelopak-teks">
										<strong><?= round($r['skor_total']) ?></strong>
										<span>skor</span>
									</div>
								</div>
								<div class="komoditas-info">
									<div class="komoditas-nama"><?= html_escape($r['nama_komoditas']) ?></div>
									<?= badge_kesesuaian($r['kategori_kesesuaian']) ?>
									<p class="komoditas-catatan"><?= html_escape(mb_strimwidth($r['catatan_analisis'], 0, 90, '...')) ?></p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<div class="kosong">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z"/></svg>
						<h4>Belum ada rekomendasi</h4>
						<p>Rekomendasi akan muncul setelah data cuaca wilayah Anda tercatat.</p>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="kartu" style="margin-top:18px;">
			<div class="kartu-header">
				<div>
					<h3>Artikel Edukasi Terbaru</h3>
				</div>
				<a href="<?= base_url('artikel') ?>" class="btn btn-garis btn-kecil">Lihat Semua</a>
			</div>
			<div class="kartu-padding">
				<?php if (!empty($artikel_terbaru)) : ?>
					<?php foreach ($artikel_terbaru as $a) : ?>
						<a href="<?= base_url('artikel/baca/' . $a['slug']) ?>" class="flex-antara" style="padding:11px 0; border-bottom:1px solid var(--warna-garis); text-decoration:none; color:inherit;">
							<div>
								<div style="font-size:13.5px; font-weight:600;"><?= html_escape($a['judul']) ?></div>
								<div class="teks-pudar teks-kecil"><?= waktu_lalu($a['created_at']) ?></div>
							</div>
							<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
						</a>
					<?php endforeach; ?>
				<?php else : ?>
					<p class="teks-pudar teks-kecil">Belum ada artikel yang diterbitkan.</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<?php
	$extra_js = '<script src="' . base_url('assets/js/weather-hero.js') . '"></script>';
	$this->load->view('templates/footer', array('extra_js' => $extra_js));
?>
