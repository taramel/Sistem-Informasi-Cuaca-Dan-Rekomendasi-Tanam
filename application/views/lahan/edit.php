<?php $heading = 'Edit Lahan'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Manajemen Lahan</span>
	<h2>Edit Lahan: <?= html_escape($lahan['nama_lahan']) ?></h2>
</div>

<div class="kartu kartu-padding" style="max-width:720px;">
	<form action="<?= base_url('lahan/update/' . $lahan['id']) ?>" method="post">
		<?= csrf_field() ?>

		<div class="baris-form">
			<div class="grup-form">
				<label for="nama_lahan">Nama Lahan</label>
				<input type="text" id="nama_lahan" name="nama_lahan" class="kontrol-form" required value="<?= html_escape($lahan['nama_lahan']) ?>">
			</div>
			<div class="grup-form">
				<label for="wilayah_id">Wilayah</label>
				<select id="wilayah_id" name="wilayah_id" class="kontrol-form" required>
					<?php foreach ($daftar_wilayah as $id => $nama) : ?>
						<option value="<?= $id ?>" <?= $lahan['wilayah_id'] == $id ? 'selected' : '' ?>><?= html_escape($nama) ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="luas_lahan">Luas Lahan (m&sup2;)</label>
				<input type="number" step="0.1" id="luas_lahan" name="luas_lahan" class="kontrol-form" value="<?= $lahan['luas_lahan'] ?>">
			</div>
			<div class="grup-form">
				<label for="jenis_tanah">Jenis Tanah</label>
				<input type="text" id="jenis_tanah" name="jenis_tanah" class="kontrol-form" value="<?= html_escape($lahan['jenis_tanah']) ?>">
			</div>
		</div>

		<div class="grup-form">
			<label for="komoditas_aktif_id">Komoditas yang Ditanam</label>
			<select id="komoditas_aktif_id" name="komoditas_aktif_id" class="kontrol-form">
				<option value="">Belum ditanami</option>
				<?php foreach ($daftar_komoditas as $id => $nama) : ?>
					<option value="<?= $id ?>" <?= $lahan['komoditas_aktif_id'] == $id ? 'selected' : '' ?>><?= html_escape($nama) ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="tanggal_tanam">Tanggal Tanam</label>
				<input type="date" id="tanggal_tanam" name="tanggal_tanam" class="kontrol-form" value="<?= $lahan['tanggal_tanam'] ?>">
			</div>
			<div class="grup-form">
				<label for="estimasi_panen">Estimasi Panen</label>
				<input type="date" id="estimasi_panen" name="estimasi_panen" class="kontrol-form" value="<?= $lahan['estimasi_panen'] ?>">
			</div>
		</div>

		<div class="grup-form">
			<label for="status_lahan">Status Lahan</label>
			<select id="status_lahan" name="status_lahan" class="kontrol-form">
				<?php $status = array('persiapan' => 'Persiapan', 'ditanami' => 'Ditanami', 'panen' => 'Panen', 'istirahat' => 'Istirahat'); ?>
				<?php foreach ($status as $val => $label) : ?>
					<option value="<?= $val ?>" <?= $lahan['status_lahan'] === $val ? 'selected' : '' ?>><?= $label ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="flex-gap-8">
			<button type="submit" class="btn btn-primer">Simpan Perubahan</button>
			<a href="<?= base_url('lahan') ?>" class="btn btn-garis">Batal</a>
		</div>
	</form>
</div>

<?php $this->load->view('templates/footer'); ?>
