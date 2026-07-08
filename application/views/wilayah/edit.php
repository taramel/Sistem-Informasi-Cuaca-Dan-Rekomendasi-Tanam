<?php $heading = 'Edit Wilayah'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Master Data</span>
	<h2>Edit Wilayah</h2>
	<p>Perbarui informasi wilayah <?= html_escape($wilayah['nama_wilayah']) ?>.</p>
</div>

<div class="kartu kartu-padding" style="max-width:720px;">
	<form action="<?= base_url('wilayah/update/' . $wilayah['id']) ?>" method="post">
		<?= csrf_field() ?>

		<div class="grup-form">
			<label for="nama_wilayah">Nama Wilayah</label>
			<input type="text" id="nama_wilayah" name="nama_wilayah" class="kontrol-form" required value="<?= html_escape($wilayah['nama_wilayah']) ?>">
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="kabupaten">Kabupaten</label>
				<input type="text" id="kabupaten" name="kabupaten" class="kontrol-form" required value="<?= html_escape($wilayah['kabupaten']) ?>">
			</div>
			<div class="grup-form">
				<label for="provinsi">Provinsi</label>
				<input type="text" id="provinsi" name="provinsi" class="kontrol-form" required value="<?= html_escape($wilayah['provinsi']) ?>">
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="latitude">Latitude</label>
				<input type="text" id="latitude" name="latitude" class="kontrol-form" value="<?= html_escape($wilayah['latitude']) ?>">
			</div>
			<div class="grup-form">
				<label for="longitude">Longitude</label>
				<input type="text" id="longitude" name="longitude" class="kontrol-form" value="<?= html_escape($wilayah['longitude']) ?>">
			</div>
			<div class="grup-form">
				<label for="ketinggian_mdpl">Ketinggian (mdpl)</label>
				<input type="number" id="ketinggian_mdpl" name="ketinggian_mdpl" class="kontrol-form" value="<?= html_escape($wilayah['ketinggian_mdpl']) ?>">
			</div>
		</div>

		<div class="grup-form">
			<label for="jenis_tanah_dominan">Jenis Tanah Dominan</label>
			<input type="text" id="jenis_tanah_dominan" name="jenis_tanah_dominan" class="kontrol-form" value="<?= html_escape($wilayah['jenis_tanah_dominan']) ?>">
		</div>

		<div class="grup-form">
			<label for="keterangan">Keterangan</label>
			<textarea id="keterangan" name="keterangan" class="kontrol-form" rows="3"><?= html_escape($wilayah['keterangan']) ?></textarea>
		</div>

		<div class="flex-gap-8">
			<button type="submit" class="btn btn-primer">Simpan Perubahan</button>
			<a href="<?= base_url('wilayah') ?>" class="btn btn-garis">Batal</a>
		</div>
	</form>
</div>

<?php $this->load->view('templates/footer'); ?>
