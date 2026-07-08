<?php $heading = 'Detail Komoditas'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow"><?= html_escape($komoditas['nama_kategori'] ?: 'Umum') ?></span>
	<h2><?= html_escape($komoditas['nama_komoditas']) ?></h2>
	<?php if ($komoditas['nama_latin']) : ?>
		<p style="font-style:italic;"><?= html_escape($komoditas['nama_latin']) ?></p>
	<?php endif; ?>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
	<div class="kartu kartu-padding">
		<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:14px;">Syarat Tumbuh Ideal</h3>

		<div style="margin-bottom:16px;">
			<div class="flex-antara teks-kecil teks-pudar" style="margin-bottom:4px;"><span>Suhu</span><span class="tabel-angka"><?= format_angka($komoditas['suhu_min_ideal'], 1) ?>&deg;C - <?= format_angka($komoditas['suhu_max_ideal'], 1) ?>&deg;C</span></div>
			<div style="height:6px; background:var(--warna-bg); border-radius:999px;"><div style="height:100%; width:70%; background:var(--warna-aksen); border-radius:999px;"></div></div>
		</div>

		<div style="margin-bottom:16px;">
			<div class="flex-antara teks-kecil teks-pudar" style="margin-bottom:4px;"><span>Curah Hujan (per bulan)</span><span class="tabel-angka"><?= format_angka($komoditas['curah_hujan_min_ideal'], 0) ?> - <?= format_angka($komoditas['curah_hujan_max_ideal'], 0) ?> mm</span></div>
			<div style="height:6px; background:var(--warna-bg); border-radius:999px;"><div style="height:100%; width:70%; background:#8AB7C4; border-radius:999px;"></div></div>
		</div>

		<div style="margin-bottom:6px;">
			<div class="flex-antara teks-kecil teks-pudar" style="margin-bottom:4px;"><span>Kelembapan</span><span class="tabel-angka"><?= format_angka($komoditas['kelembapan_min_ideal'], 0) ?>% - <?= format_angka($komoditas['kelembapan_max_ideal'], 0) ?>%</span></div>
			<div style="height:6px; background:var(--warna-bg); border-radius:999px;"><div style="height:100%; width:70%; background:var(--warna-primer-terang); border-radius:999px;"></div></div>
		</div>

		<div class="baris-form" style="margin-top:20px;">
			<div>
				<div class="teks-pudar teks-kecil">pH Tanah</div>
				<div style="font-weight:700;"><?= ($komoditas['ph_tanah_min'] && $komoditas['ph_tanah_max']) ? format_angka($komoditas['ph_tanah_min'], 1) . ' - ' . format_angka($komoditas['ph_tanah_max'], 1) : '-' ?></div>
			</div>
			<div>
				<div class="teks-pudar teks-kecil">Masa Tanam</div>
				<div style="font-weight:700;"><?= $komoditas['lama_masa_tanam_hari'] ? $komoditas['lama_masa_tanam_hari'] . ' hari' : '-' ?></div>
			</div>
			<div>
				<div class="teks-pudar teks-kecil">Musim Ideal</div>
				<div style="font-weight:700;"><?= str_replace('_', ' ', ucfirst($komoditas['musim_tanam_ideal'])) ?></div>
			</div>
			<div>
				<div class="teks-pudar teks-kecil">Sinar Matahari</div>
				<div style="font-weight:700;"><?= ucfirst($komoditas['kebutuhan_sinar_matahari']) ?></div>
			</div>
		</div>

		<?php if ($komoditas['jenis_tanah_cocok']) : ?>
			<div style="margin-top:16px;">
				<div class="teks-pudar teks-kecil">Jenis Tanah Cocok</div>
				<div style="font-weight:600;"><?= html_escape($komoditas['jenis_tanah_cocok']) ?></div>
			</div>
		<?php endif; ?>
	</div>

	<div>
		<?php if ($komoditas['deskripsi']) : ?>
			<div class="kartu kartu-padding" style="margin-bottom:16px;">
				<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:10px;">Deskripsi</h3>
				<p class="teks-pudar" style="font-size:13.5px; line-height:1.7;"><?= nl2br(html_escape($komoditas['deskripsi'])) ?></p>
			</div>
		<?php endif; ?>

		<?php if ($komoditas['tips_perawatan']) : ?>
			<div class="kartu kartu-padding">
				<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:10px;">Tips Perawatan</h3>
				<p class="teks-pudar" style="font-size:13.5px; line-height:1.7;"><?= nl2br(html_escape($komoditas['tips_perawatan'])) ?></p>
			</div>
		<?php endif; ?>
	</div>
</div>

<div class="flex-gap-8" style="margin-top:20px;">
	<a href="<?= base_url('komoditas') ?>" class="btn btn-garis">Kembali</a>
	<?php if ($this->session->userdata('role') === 'admin') : ?>
		<a href="<?= base_url('komoditas/edit/' . $komoditas['id']) ?>" class="btn btn-primer">Edit Komoditas</a>
	<?php endif; ?>
</div>

<?php $this->load->view('templates/footer'); ?>
