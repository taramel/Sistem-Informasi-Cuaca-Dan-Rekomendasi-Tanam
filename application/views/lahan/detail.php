<?php $heading = 'Detail Lahan'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow"><?= html_escape($lahan['nama_wilayah']) ?></span>
	<h2><?= html_escape($lahan['nama_lahan']) ?></h2>
	<p>Pemilik: <?= html_escape($lahan['nama_lengkap']) ?></p>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
	<div class="kartu kartu-padding">
		<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:14px;">Informasi Lahan</h3>
		<div class="baris-form">
			<div>
				<div class="teks-pudar teks-kecil">Luas Lahan</div>
				<div style="font-weight:700;"><?= $lahan['luas_lahan'] ? format_angka($lahan['luas_lahan'], 0) . ' m&sup2;' : '-' ?></div>
			</div>
			<div>
				<div class="teks-pudar teks-kecil">Jenis Tanah</div>
				<div style="font-weight:700;"><?= html_escape($lahan['jenis_tanah'] ?: '-') ?></div>
			</div>
			<div>
				<div class="teks-pudar teks-kecil">Status</div>
				<div><span class="status-titik status-aktif"><?= str_replace('_', ' ', ucfirst($lahan['status_lahan'])) ?></span></div>
			</div>
		</div>

		<div style="margin-top:16px; padding-top:16px; border-top:1px solid var(--warna-garis);">
			<div class="teks-pudar teks-kecil">Komoditas Aktif</div>
			<div style="font-weight:700; font-size:16px; color:var(--warna-primer);"><?= html_escape($lahan['nama_komoditas'] ?: 'Belum ditanami') ?></div>
		</div>

		<div class="baris-form" style="margin-top:16px;">
			<div>
				<div class="teks-pudar teks-kecil">Tanggal Tanam</div>
				<div style="font-weight:600;"><?= $lahan['tanggal_tanam'] ? tanggal_indo($lahan['tanggal_tanam']) : '-' ?></div>
			</div>
			<div>
				<div class="teks-pudar teks-kecil">Estimasi Panen</div>
				<div style="font-weight:600;"><?= $lahan['estimasi_panen'] ? tanggal_indo($lahan['estimasi_panen']) : '-' ?></div>
			</div>
		</div>

		<div class="flex-gap-8" style="margin-top:18px;">
			<a href="<?= base_url('lahan/edit/' . $lahan['id']) ?>" class="btn btn-garis btn-kecil">Edit Lahan</a>
		</div>
	</div>

	<div class="kartu kartu-padding">
		<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:14px;">Catat Hasil Panen</h3>
		<form action="<?= base_url('lahan/catat_panen/' . $lahan['id']) ?>" method="post">
			<?= csrf_field() ?>
			<div class="baris-form">
				<div class="grup-form">
					<label for="tanggal_panen">Tanggal Panen</label>
					<input type="date" id="tanggal_panen" name="tanggal_panen" class="kontrol-form" required value="<?= date('Y-m-d') ?>">
				</div>
				<div class="grup-form">
					<label for="hasil_kg">Hasil Panen (kg) <span class="opsional">(opsional)</span></label>
					<input type="number" step="0.1" id="hasil_kg" name="hasil_kg" class="kontrol-form" placeholder="contoh: 250">
				</div>
			</div>
			<div class="grup-form">
				<label for="kualitas">Kualitas Hasil <span class="opsional">(opsional)</span></label>
				<select id="kualitas" name="kualitas" class="kontrol-form">
					<option value="">Pilih kualitas</option>
					<option value="sangat_baik">Sangat Baik</option>
					<option value="baik">Baik</option>
					<option value="cukup">Cukup</option>
					<option value="buruk">Buruk</option>
				</select>
			</div>
			<div class="grup-form">
				<label for="catatan">Catatan <span class="opsional">(opsional)</span></label>
				<textarea id="catatan" name="catatan" class="kontrol-form" rows="2" placeholder="catatan tambahan tentang hasil panen"></textarea>
			</div>
			<button type="submit" class="btn btn-aksen btn-blok">Simpan Catatan Panen</button>
		</form>
	</div>
</div>

<div class="kartu" style="margin-top:20px;">
	<div class="kartu-header"><div><h3>Riwayat Panen</h3></div></div>
	<div class="tabel-wrap">
		<table class="tabel-data">
			<thead><tr><th>Tanggal Panen</th><th>Hasil</th><th>Kualitas</th><th>Catatan</th></tr></thead>
			<tbody>
				<?php if (empty($riwayat_panen)) : ?>
					<tr><td colspan="4" class="teks-pudar" style="text-align:center; padding:24px;">Belum ada riwayat panen tercatat.</td></tr>
				<?php endif; ?>
				<?php foreach ($riwayat_panen as $p) : ?>
					<tr>
						<td><?= tanggal_indo($p['tanggal_panen']) ?></td>
						<td class="tabel-angka"><?= $p['hasil_kg'] ? format_angka($p['hasil_kg'], 1) . ' kg' : '-' ?></td>
						<td><?= $p['kualitas'] ? str_replace('_', ' ', ucfirst($p['kualitas'])) : '-' ?></td>
						<td class="teks-pudar"><?= html_escape($p['catatan'] ?: '-') ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>

<?php $this->load->view('templates/footer'); ?>
