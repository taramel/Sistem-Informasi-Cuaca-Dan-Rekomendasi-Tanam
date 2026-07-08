<?php $heading = 'Edit Artikel'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Pusat Pengetahuan</span>
	<h2>Edit Artikel</h2>
</div>

<div class="kartu kartu-padding" style="max-width:780px;">
	<form action="<?= base_url('artikel/update/' . $artikel['id']) ?>" method="post">
		<?= csrf_field() ?>

		<div class="grup-form">
			<label for="judul">Judul Artikel</label>
			<input type="text" id="judul" name="judul" class="kontrol-form" required value="<?= html_escape($artikel['judul']) ?>">
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="kategori">Kategori</label>
				<select id="kategori" name="kategori" class="kontrol-form" required>
					<?php $kat = array('edukasi_cuaca' => 'Edukasi Cuaca', 'teknik_tanam' => 'Teknik Tanam', 'hama_penyakit' => 'Hama & Penyakit', 'umum' => 'Umum'); ?>
					<?php foreach ($kat as $val => $label) : ?>
						<option value="<?= $val ?>" <?= $artikel['kategori'] === $val ? 'selected' : '' ?>><?= $label ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="grup-form">
				<label for="status">Status</label>
				<select id="status" name="status" class="kontrol-form">
					<option value="draft" <?= $artikel['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
					<option value="terbit" <?= $artikel['status'] === 'terbit' ? 'selected' : '' ?>>Terbit</option>
				</select>
			</div>
		</div>

		<div class="grup-form">
			<label for="ringkasan">Ringkasan</label>
			<textarea id="ringkasan" name="ringkasan" class="kontrol-form" rows="2" maxlength="300"><?= html_escape($artikel['ringkasan']) ?></textarea>
		</div>

		<div class="grup-form">
			<label for="konten">Konten Artikel</label>
			<textarea id="konten" name="konten" class="kontrol-form" rows="14" required><?= $artikel['konten'] ?></textarea>
		</div>

		<div class="flex-gap-8">
			<button type="submit" class="btn btn-primer">Simpan Perubahan</button>
			<a href="<?= base_url('artikel') ?>" class="btn btn-garis">Batal</a>
		</div>
	</form>
</div>

<?php $this->load->view('templates/footer'); ?>
