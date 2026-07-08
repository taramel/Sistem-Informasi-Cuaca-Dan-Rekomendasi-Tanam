<?php $heading = 'Detail Cuaca'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<?php $b = badge_kondisi_langit($cuaca['kondisi_langit']); ?>

<div class="judul-halaman">
	<span class="eyebrow"><?= html_escape($cuaca['nama_wilayah']) ?> &middot; <?= html_escape($cuaca['kabupaten']) ?></span>
	<h2><?= tanggal_indo($cuaca['tanggal'], true) ?></h2>
</div>

<div style="display:grid; grid-template-columns: 320px 1fr; gap:20px; align-items:start;">
	<div class="kartu-cuaca">
		<div class="horizon horizon-<?= $cuaca['kondisi_langit'] ?>">
			<svg class="horizon-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19a4.5 4.5 0 0 0 0-9 6 6 0 0 0-11.4-2A5 5 0 0 0 5.5 19h12z"/></svg>
		</div>
		<div class="cuaca-body">
			<div class="cuaca-wilayah">Suhu Rata-Rata</div>
			<div class="cuaca-suhu"><?= format_angka($cuaca['suhu_rata'], 1) ?><sup>&deg;C</sup></div>
			<div class="cuaca-kondisi"><?= $b['label'] ?></div>

			<div class="cuaca-metrik-grid">
				<div class="metrik-mini">
					<div class="metrik-mini-label">Min</div>
					<div class="metrik-mini-nilai"><?= format_angka($cuaca['suhu_min'], 1) ?>&deg;</div>
				</div>
				<div class="metrik-mini">
					<div class="metrik-mini-label">Max</div>
					<div class="metrik-mini-nilai"><?= format_angka($cuaca['suhu_max'], 1) ?>&deg;</div>
				</div>
				<div class="metrik-mini">
					<div class="metrik-mini-label">Lembap</div>
					<div class="metrik-mini-nilai"><?= format_angka($cuaca['kelembapan'], 0) ?>%</div>
				</div>
			</div>
		</div>
	</div>

	<div class="kartu kartu-padding">
		<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:14px;">Rincian Parameter</h3>
		<div class="baris-form" style="margin-bottom:0;">
			<div>
				<div class="teks-pudar teks-kecil">Curah Hujan</div>
				<div class="tabel-angka" style="font-size:17px; font-weight:700;"><?= format_angka($cuaca['curah_hujan'], 1) ?> mm/hari</div>
			</div>
			<div>
				<div class="teks-pudar teks-kecil">Kecepatan Angin</div>
				<div class="tabel-angka" style="font-size:17px; font-weight:700;"><?= $cuaca['kecepatan_angin'] !== null ? format_angka($cuaca['kecepatan_angin'], 1) . ' km/jam' : '-' ?></div>
			</div>
			<div>
				<div class="teks-pudar teks-kecil">Intensitas UV</div>
				<div class="tabel-angka" style="font-size:17px; font-weight:700;"><?= $cuaca['intensitas_uv'] !== null ? format_angka($cuaca['intensitas_uv'], 1) : '-' ?></div>
			</div>
			<div>
				<div class="teks-pudar teks-kecil">Jenis Tanah Wilayah</div>
				<div style="font-size:14px; font-weight:600; margin-top:4px;"><?= html_escape($cuaca['jenis_tanah_dominan'] ?: '-') ?></div>
			</div>
		</div>

		<div style="margin-top:20px;">
			<a href="<?= base_url('cuaca/edit/' . $cuaca['id']) ?>" class="btn btn-garis btn-kecil">Edit Data Ini</a>
		</div>
	</div>
</div>

<div class="kartu" style="margin-top:20px;">
	<div class="kartu-header">
		<div>
			<h3>Rekomendasi Tanam untuk Tanggal Ini</h3>
			<p>Diurutkan dari skor kesesuaian tertinggi</p>
		</div>
	</div>
	<div class="kartu-padding">
		<?php if (!empty($rekomendasi)) : ?>
			<div class="grid-komoditas">
				<?php foreach ($rekomendasi as $r) : ?>
					<a href="<?= base_url('rekomendasi/detail/' . $r['id']) ?>" class="kartu-komoditas" style="text-decoration:none; color:inherit;">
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
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="teks-pudar teks-kecil">Belum ada rekomendasi tercatat untuk data cuaca ini.</p>
		<?php endif; ?>
	</div>
</div>

<?php $this->load->view('templates/footer'); ?>
