<?php $heading = 'Edit Komoditas'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Master Data</span>
	<h2>Edit Komoditas: <?= html_escape($komoditas['nama_komoditas']) ?></h2>
	<p>Perubahan syarat tumbuh akan memengaruhi perhitungan rekomendasi pada data cuaca berikutnya.</p>
</div>

<div class="kartu kartu-padding" style="max-width:820px;">
	<form action="<?= base_url('komoditas/update/' . $komoditas['id']) ?>" method="post">
		<?= csrf_field() ?>

		<div class="baris-form">
			<div class="grup-form">
				<label for="nama_komoditas">Nama Komoditas</label>
				<input type="text" id="nama_komoditas" name="nama_komoditas" class="kontrol-form" required value="<?= html_escape($komoditas['nama_komoditas']) ?>">
			</div>
			<div class="grup-form">
				<label for="nama_latin">Nama Latin</label>
				<input type="text" id="nama_latin" name="nama_latin" class="kontrol-form" value="<?= html_escape($komoditas['nama_latin']) ?>">
			</div>
		</div>

		<div class="grup-form">
			<label for="kategori_id">Kategori</label>
			<select id="kategori_id" name="kategori_id" class="kontrol-form">
				<option value="">Tanpa kategori</option>
				<?php foreach ($daftar_kategori as $id => $nama) : ?>
					<option value="<?= $id ?>" <?= $komoditas['kategori_id'] == $id ? 'selected' : '' ?>><?= html_escape($nama) ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<h4 style="font-size:13px; color:var(--warna-primer); margin:20px 0 12px;">Syarat Tumbuh - Suhu</h4>
		<div class="baris-form">
			<div class="grup-form">
				<label for="suhu_min_ideal">Suhu Minimum Ideal (&deg;C)</label>
				<input type="number" step="0.1" id="suhu_min_ideal" name="suhu_min_ideal" class="kontrol-form" required value="<?= $komoditas['suhu_min_ideal'] ?>">
			</div>
			<div class="grup-form">
				<label for="suhu_max_ideal">Suhu Maksimum Ideal (&deg;C)</label>
				<input type="number" step="0.1" id="suhu_max_ideal" name="suhu_max_ideal" class="kontrol-form" required value="<?= $komoditas['suhu_max_ideal'] ?>">
			</div>
		</div>

		<h4 style="font-size:13px; color:var(--warna-primer); margin:20px 0 12px;">Syarat Tumbuh - Curah Hujan (mm/bulan)</h4>
		<div class="baris-form">
			<div class="grup-form">
				<label for="curah_hujan_min_ideal">Curah Hujan Minimum Ideal</label>
				<input type="number" step="0.1" id="curah_hujan_min_ideal" name="curah_hujan_min_ideal" class="kontrol-form" required value="<?= $komoditas['curah_hujan_min_ideal'] ?>">
			</div>
			<div class="grup-form">
				<label for="curah_hujan_max_ideal">Curah Hujan Maksimum Ideal</label>
				<input type="number" step="0.1" id="curah_hujan_max_ideal" name="curah_hujan_max_ideal" class="kontrol-form" required value="<?= $komoditas['curah_hujan_max_ideal'] ?>">
			</div>
		</div>

		<h4 style="font-size:13px; color:var(--warna-primer); margin:20px 0 12px;">Syarat Tumbuh - Kelembapan (%)</h4>
		<div class="baris-form">
			<div class="grup-form">
				<label for="kelembapan_min_ideal">Kelembapan Minimum Ideal</label>
				<input type="number" step="0.1" id="kelembapan_min_ideal" name="kelembapan_min_ideal" class="kontrol-form" required value="<?= $komoditas['kelembapan_min_ideal'] ?>">
			</div>
			<div class="grup-form">
				<label for="kelembapan_max_ideal">Kelembapan Maksimum Ideal</label>
				<input type="number" step="0.1" id="kelembapan_max_ideal" name="kelembapan_max_ideal" class="kontrol-form" required value="<?= $komoditas['kelembapan_max_ideal'] ?>">
			</div>
		</div>

		<h4 style="font-size:13px; color:var(--warna-primer); margin:20px 0 12px;">Karakteristik Tambahan</h4>
		<div class="baris-form">
			<div class="grup-form">
				<label for="jenis_tanah_cocok">Jenis Tanah Cocok</label>
				<input type="text" id="jenis_tanah_cocok" name="jenis_tanah_cocok" class="kontrol-form" value="<?= html_escape($komoditas['jenis_tanah_cocok']) ?>">
			</div>
			<div class="grup-form">
				<label for="lama_masa_tanam_hari">Lama Masa Tanam (hari)</label>
				<input type="number" id="lama_masa_tanam_hari" name="lama_masa_tanam_hari" class="kontrol-form" value="<?= $komoditas['lama_masa_tanam_hari'] ?>">
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="ph_tanah_min">pH Tanah Minimum</label>
				<input type="number" step="0.1" id="ph_tanah_min" name="ph_tanah_min" class="kontrol-form" value="<?= $komoditas['ph_tanah_min'] ?>">
			</div>
			<div class="grup-form">
				<label for="ph_tanah_max">pH Tanah Maksimum</label>
				<input type="number" step="0.1" id="ph_tanah_max" name="ph_tanah_max" class="kontrol-form" value="<?= $komoditas['ph_tanah_max'] ?>">
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="musim_tanam_ideal">Musim Tanam Ideal</label>
				<select id="musim_tanam_ideal" name="musim_tanam_ideal" class="kontrol-form" required>
					<?php $musim = array('sepanjang_tahun' => 'Sepanjang Tahun', 'musim_hujan' => 'Musim Hujan', 'musim_kemarau' => 'Musim Kemarau'); ?>
					<?php foreach ($musim as $val => $label) : ?>
						<option value="<?= $val ?>" <?= $komoditas['musim_tanam_ideal'] === $val ? 'selected' : '' ?>><?= $label ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="grup-form">
				<label for="kebutuhan_sinar_matahari">Kebutuhan Sinar Matahari</label>
				<select id="kebutuhan_sinar_matahari" name="kebutuhan_sinar_matahari" class="kontrol-form" required>
					<?php $sinar = array('penuh' => 'Penuh', 'sebagian' => 'Sebagian', 'rendah' => 'Rendah'); ?>
					<?php foreach ($sinar as $val => $label) : ?>
						<option value="<?= $val ?>" <?= $komoditas['kebutuhan_sinar_matahari'] === $val ? 'selected' : '' ?>><?= $label ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>

		<div class="grup-form">
			<label for="deskripsi">Deskripsi</label>
			<textarea id="deskripsi" name="deskripsi" class="kontrol-form" rows="3"><?= html_escape($komoditas['deskripsi']) ?></textarea>
		</div>

		<div class="grup-form">
			<label for="tips_perawatan">Tips Perawatan</label>
			<textarea id="tips_perawatan" name="tips_perawatan" class="kontrol-form" rows="3"><?= html_escape($komoditas['tips_perawatan']) ?></textarea>
		</div>

		<div class="grup-form">
			<label for="status">Status</label>
			<select id="status" name="status" class="kontrol-form">
				<option value="aktif" <?= $komoditas['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
				<option value="nonaktif" <?= $komoditas['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
			</select>
			<p class="bantuan-form">Komoditas nonaktif tidak akan disertakan dalam perhitungan rekomendasi baru.</p>
		</div>

		<div class="flex-gap-8">
			<button type="submit" class="btn btn-primer">Simpan Perubahan</button>
			<a href="<?= base_url('komoditas') ?>" class="btn btn-garis">Batal</a>
		</div>
	</form>
</div>

<?php $this->load->view('templates/footer'); ?>
