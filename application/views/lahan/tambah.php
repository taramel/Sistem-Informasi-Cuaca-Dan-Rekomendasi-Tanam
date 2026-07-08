<?php $heading = 'Tambah Lahan'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Manajemen Lahan</span>
	<h2>Tambah Lahan Baru</h2>
	<p>Daftarkan lahan Anda untuk mendapatkan rekomendasi tanam sesuai cuaca wilayah.</p>
</div>

<div class="kartu kartu-padding" style="max-width:720px;">
	<form action="<?= base_url('lahan/simpan') ?>" method="post">
		<?= csrf_field() ?>

		<div class="baris-form">
			<div class="grup-form">
				<label for="nama_lahan">Nama Lahan</label>
				<input type="text" id="nama_lahan" name="nama_lahan" class="kontrol-form" placeholder="contoh: Sawah Blok A" required>
			</div>
			<div class="grup-form">
				<label for="wilayah_id">Wilayah</label>
				<select id="wilayah_id" name="wilayah_id" class="kontrol-form" required>
					<option value="">Pilih wilayah</option>
					<?php foreach ($daftar_wilayah as $id => $nama) : ?>
						<option value="<?= $id ?>"><?= html_escape($nama) ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="luas_lahan">Luas Lahan (m&sup2;) <span class="opsional">(opsional)</span></label>
				<input type="number" step="0.1" id="luas_lahan" name="luas_lahan" class="kontrol-form" placeholder="contoh: 1200">
			</div>
			<div class="grup-form">
				<label for="jenis_tanah">Jenis Tanah <span class="opsional">(opsional)</span></label>
				<input type="text" id="jenis_tanah" name="jenis_tanah" class="kontrol-form" placeholder="contoh: Aluvial">
			</div>
		</div>

		<div class="grup-form">
			<label for="komoditas_aktif_id">Komoditas yang Ditanam <span class="opsional">(opsional)</span></label>
			<select id="komoditas_aktif_id" name="komoditas_aktif_id" class="kontrol-form">
				<option value="">Belum ditanami</option>
				<?php foreach ($daftar_komoditas as $id => $nama) : ?>
					<option value="<?= $id ?>"><?= html_escape($nama) ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="tanggal_tanam">Tanggal Tanam <span class="opsional">(opsional)</span></label>
				<input type="date" id="tanggal_tanam" name="tanggal_tanam" class="kontrol-form">
			</div>
			<div class="grup-form">
				<label for="estimasi_panen">Estimasi Panen <span class="opsional">(opsional)</span></label>
				<input type="date" id="estimasi_panen" name="estimasi_panen" class="kontrol-form">
			</div>
		</div>

		<div class="grup-form">
			<label for="status_lahan">Status Lahan</label>
			<select id="status_lahan" name="status_lahan" class="kontrol-form">
				<option value="persiapan">Persiapan</option>
				<option value="ditanami">Ditanami</option>
				<option value="panen">Panen</option>
				<option value="istirahat">Istirahat</option>
			</select>
		</div>

		<div class="flex-gap-8">
			<button type="submit" class="btn btn-primer">Simpan Lahan</button>
			<a href="<?= base_url('lahan') ?>" class="btn btn-garis">Batal</a>
		</div>
	</form>
</div>

<?php $this->load->view('templates/footer'); ?>
