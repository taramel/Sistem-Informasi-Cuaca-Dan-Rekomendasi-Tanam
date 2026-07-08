<?php $heading = 'Edit Data Cuaca'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Pemantauan Harian</span>
	<h2>Edit Data Cuaca</h2>
	<p>Wilayah <?= html_escape($cuaca['nama_wilayah']) ?> &middot; <?= tanggal_indo($cuaca['tanggal']) ?>. Rekomendasi akan dihitung ulang otomatis setelah disimpan.</p>
</div>

<div class="kartu kartu-padding" style="max-width:780px;">
	<form action="<?= base_url('cuaca/update/' . $cuaca['id']) ?>" method="post">
		<?= csrf_field() ?>

		<div class="baris-form">
			<div class="grup-form">
				<label>Wilayah</label>
				<input type="text" class="kontrol-form" value="<?= html_escape($cuaca['nama_wilayah']) ?>" disabled>
			</div>
			<div class="grup-form">
				<label>Tanggal</label>
				<input type="text" class="kontrol-form" value="<?= tanggal_indo($cuaca['tanggal']) ?>" disabled>
			</div>
		</div>

		<h4 style="font-size:13px; color:var(--warna-primer); margin:18px 0 12px;">Suhu</h4>
		<div class="baris-form">
			<div class="grup-form">
				<label for="suhu_min">Suhu Minimum (&deg;C)</label>
				<input type="number" step="0.1" id="suhu_min" name="suhu_min" class="kontrol-form" required value="<?= $cuaca['suhu_min'] ?>">
			</div>
			<div class="grup-form">
				<label for="suhu_max">Suhu Maksimum (&deg;C)</label>
				<input type="number" step="0.1" id="suhu_max" name="suhu_max" class="kontrol-form" required value="<?= $cuaca['suhu_max'] ?>">
			</div>
		</div>

		<h4 style="font-size:13px; color:var(--warna-primer); margin:18px 0 12px;">Kondisi Atmosfer</h4>
		<div class="baris-form">
			<div class="grup-form">
				<label for="kelembapan">Kelembapan (%)</label>
				<input type="number" step="0.1" id="kelembapan" name="kelembapan" class="kontrol-form" required value="<?= $cuaca['kelembapan'] ?>">
			</div>
			<div class="grup-form">
				<label for="curah_hujan">Curah Hujan (mm/hari)</label>
				<input type="number" step="0.1" id="curah_hujan" name="curah_hujan" class="kontrol-form" required value="<?= $cuaca['curah_hujan'] ?>">
			</div>
			<div class="grup-form">
				<label for="kecepatan_angin">Kecepatan Angin (km/jam)</label>
				<input type="number" step="0.1" id="kecepatan_angin" name="kecepatan_angin" class="kontrol-form" value="<?= $cuaca['kecepatan_angin'] ?>">
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="kondisi_langit">Kondisi Langit</label>
				<select id="kondisi_langit" name="kondisi_langit" class="kontrol-form" required>
					<?php
						$opsi = array(
							'cerah' => 'Cerah', 'cerah_berawan' => 'Cerah Berawan', 'berawan' => 'Berawan',
							'hujan_ringan' => 'Hujan Ringan', 'hujan_sedang' => 'Hujan Sedang',
							'hujan_lebat' => 'Hujan Lebat', 'badai' => 'Badai',
						);
					?>
					<?php foreach ($opsi as $val => $label) : ?>
						<option value="<?= $val ?>" <?= $cuaca['kondisi_langit'] === $val ? 'selected' : '' ?>><?= $label ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="grup-form">
				<label for="intensitas_uv">Intensitas UV</label>
				<input type="number" step="0.1" id="intensitas_uv" name="intensitas_uv" class="kontrol-form" value="<?= $cuaca['intensitas_uv'] ?>">
			</div>
		</div>

		<div class="flex-gap-8" style="margin-top:8px;">
			<button type="submit" class="btn btn-primer">Simpan Perubahan</button>
			<a href="<?= base_url('cuaca') ?>" class="btn btn-garis">Batal</a>
		</div>
	</form>
</div>

<?php $this->load->view('templates/footer'); ?>
