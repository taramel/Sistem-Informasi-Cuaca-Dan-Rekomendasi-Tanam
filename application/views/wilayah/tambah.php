<?php $heading = 'Tambah Wilayah'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Master Data</span>
	<h2>Tambah Wilayah Baru</h2>
	<p>Lengkapi data wilayah untuk mulai memantau cuaca di lokasi ini.</p>
</div>

<div class="kartu kartu-padding" style="max-width:720px;">
	<form action="<?= base_url('wilayah/simpan') ?>" method="post">
		<?= csrf_field() ?>

		<div class="grup-form">
			<label for="nama_wilayah">Nama Wilayah</label>
			<input type="text" id="nama_wilayah" name="nama_wilayah" class="kontrol-form" placeholder="contoh: Sambas Kota" required value="<?= set_value('nama_wilayah') ?>">
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="kabupaten">Kabupaten</label>
				<input type="text" id="kabupaten" name="kabupaten" class="kontrol-form" placeholder="contoh: Sambas" required value="<?= set_value('kabupaten') ?>">
			</div>
			<div class="grup-form">
				<label for="provinsi">Provinsi</label>
				<input type="text" id="provinsi" name="provinsi" class="kontrol-form" placeholder="contoh: Kalimantan Barat" required value="<?= set_value('provinsi', 'Kalimantan Barat') ?>">
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="latitude">Latitude <span class="opsional">(opsional)</span></label>
				<input type="text" id="latitude" name="latitude" class="kontrol-form" placeholder="contoh: 1.3667">
			</div>
			<div class="grup-form">
				<label for="longitude">Longitude <span class="opsional">(opsional)</span></label>
				<input type="text" id="longitude" name="longitude" class="kontrol-form" placeholder="contoh: 109.3167">
			</div>
			<div class="grup-form">
				<label for="ketinggian_mdpl">Ketinggian (mdpl) <span class="opsional">(opsional)</span></label>
				<input type="number" id="ketinggian_mdpl" name="ketinggian_mdpl" class="kontrol-form" placeholder="contoh: 15">
			</div>
		</div>

		<div class="grup-form">
			<label for="jenis_tanah_dominan">Jenis Tanah Dominan <span class="opsional">(opsional)</span></label>
			<input type="text" id="jenis_tanah_dominan" name="jenis_tanah_dominan" class="kontrol-form" placeholder="contoh: Aluvial, Gambut, Latosol">
		</div>

		<div class="grup-form">
			<label for="keterangan">Keterangan <span class="opsional">(opsional)</span></label>
			<textarea id="keterangan" name="keterangan" class="kontrol-form" rows="3" placeholder="catatan tambahan tentang wilayah ini"></textarea>
		</div>

		<div class="flex-gap-8">
			<button type="submit" class="btn btn-primer">Simpan Wilayah</button>
			<a href="<?= base_url('wilayah') ?>" class="btn btn-garis">Batal</a>
		</div>
	</form>
</div>

<?php $this->load->view('templates/footer'); ?>
