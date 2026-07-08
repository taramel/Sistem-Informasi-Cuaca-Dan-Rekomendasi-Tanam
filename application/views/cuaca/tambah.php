<?php $heading = 'Input Data Cuaca'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Pemantauan Harian</span>
	<h2>Input Data Cuaca</h2>
	<p>Setelah disimpan, sistem akan otomatis menghitung rekomendasi tanam untuk seluruh komoditas aktif.</p>
</div>

<div class="kartu kartu-padding" style="max-width:780px;">
	<form action="<?= base_url('cuaca/simpan') ?>" method="post">
		<?= csrf_field() ?>

		<div class="baris-form">
			<div class="grup-form">
				<label for="wilayah_id">Wilayah</label>
				<select id="wilayah_id" name="wilayah_id" class="kontrol-form" required>
					<option value="">Pilih wilayah</option>
					<?php foreach ($daftar_wilayah as $id => $nama) : ?>
						<option value="<?= $id ?>"><?= html_escape($nama) ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="grup-form">
				<label for="tanggal">Tanggal</label>
				<input type="date" id="tanggal" name="tanggal" class="kontrol-form" required value="<?= date('Y-m-d') ?>">
			</div>
		</div>

		<h4 style="font-size:13px; color:var(--warna-primer); margin:18px 0 12px;">Suhu</h4>
		<div class="baris-form">
			<div class="grup-form">
				<label for="suhu_min">Suhu Minimum (&deg;C)</label>
				<input type="number" step="0.1" id="suhu_min" name="suhu_min" class="kontrol-form" placeholder="contoh: 23.5" required>
			</div>
			<div class="grup-form">
				<label for="suhu_max">Suhu Maksimum (&deg;C)</label>
				<input type="number" step="0.1" id="suhu_max" name="suhu_max" class="kontrol-form" placeholder="contoh: 31.5" required>
			</div>
		</div>
		<p class="bantuan-form">Suhu rata-rata akan dihitung otomatis dari nilai minimum dan maksimum.</p>

		<h4 style="font-size:13px; color:var(--warna-primer); margin:18px 0 12px;">Kondisi Atmosfer</h4>
		<div class="baris-form">
			<div class="grup-form">
				<label for="kelembapan">Kelembapan (%)</label>
				<input type="number" step="0.1" id="kelembapan" name="kelembapan" class="kontrol-form" placeholder="contoh: 78.5" required>
			</div>
			<div class="grup-form">
				<label for="curah_hujan">Curah Hujan (mm/hari)</label>
				<input type="number" step="0.1" id="curah_hujan" name="curah_hujan" class="kontrol-form" placeholder="contoh: 12.4" required>
			</div>
			<div class="grup-form">
				<label for="kecepatan_angin">Kecepatan Angin (km/jam) <span class="opsional">(opsional)</span></label>
				<input type="number" step="0.1" id="kecepatan_angin" name="kecepatan_angin" class="kontrol-form" placeholder="contoh: 9.5">
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="kondisi_langit">Kondisi Langit</label>
				<select id="kondisi_langit" name="kondisi_langit" class="kontrol-form" required>
					<option value="cerah">Cerah</option>
					<option value="cerah_berawan">Cerah Berawan</option>
					<option value="berawan">Berawan</option>
					<option value="hujan_ringan">Hujan Ringan</option>
					<option value="hujan_sedang">Hujan Sedang</option>
					<option value="hujan_lebat">Hujan Lebat</option>
					<option value="badai">Badai</option>
				</select>
			</div>
			<div class="grup-form">
				<label for="intensitas_uv">Intensitas UV <span class="opsional">(opsional)</span></label>
				<input type="number" step="0.1" id="intensitas_uv" name="intensitas_uv" class="kontrol-form" placeholder="indeks 0-11">
			</div>
		</div>

		<div class="flex-gap-8" style="margin-top:8px;">
			<button type="submit" class="btn btn-primer">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
				Simpan dan Hitung Rekomendasi
			</button>
			<a href="<?= base_url('cuaca') ?>" class="btn btn-garis">Batal</a>
		</div>
	</form>
</div>

<?php $this->load->view('templates/footer'); ?>
