<?php $heading = 'Tulis Artikel'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Pusat Pengetahuan</span>
	<h2>Tulis Artikel Baru</h2>
	<p>Artikel akan tampil bagi petani setelah status diatur menjadi "Terbit".</p>
</div>

<div class="kartu kartu-padding" style="max-width:780px;">
	<form action="<?= base_url('artikel/simpan') ?>" method="post">
		<?= csrf_field() ?>

		<div class="grup-form">
			<label for="judul">Judul Artikel</label>
			<input type="text" id="judul" name="judul" class="kontrol-form" placeholder="contoh: Memahami Pengaruh Curah Hujan terhadap Masa Tanam" required>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="kategori">Kategori</label>
				<select id="kategori" name="kategori" class="kontrol-form" required>
					<option value="edukasi_cuaca">Edukasi Cuaca</option>
					<option value="teknik_tanam">Teknik Tanam</option>
					<option value="hama_penyakit">Hama &amp; Penyakit</option>
					<option value="umum">Umum</option>
				</select>
			</div>
			<div class="grup-form">
				<label for="status">Status</label>
				<select id="status" name="status" class="kontrol-form">
					<option value="draft">Simpan sebagai Draft</option>
					<option value="terbit">Terbitkan Sekarang</option>
				</select>
			</div>
		</div>

		<div class="grup-form">
			<label for="ringkasan">Ringkasan <span class="opsional">(opsional, maks. 300 karakter)</span></label>
			<textarea id="ringkasan" name="ringkasan" class="kontrol-form" rows="2" maxlength="300" placeholder="ringkasan singkat yang tampil di daftar artikel"></textarea>
		</div>

		<div class="grup-form">
			<label for="konten">Konten Artikel</label>
			<textarea id="konten" name="konten" class="kontrol-form" rows="14" placeholder="Tulis konten artikel di sini. Anda dapat menggunakan tag HTML dasar seperti <p>, <h3>, <strong> untuk format." required></textarea>
			<p class="bantuan-form">Mendukung tag HTML dasar: &lt;p&gt;, &lt;h2&gt;, &lt;h3&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;ul&gt;, &lt;li&gt;.</p>
		</div>

		<div class="flex-gap-8">
			<button type="submit" class="btn btn-primer">Simpan Artikel</button>
			<a href="<?= base_url('artikel') ?>" class="btn btn-garis">Batal</a>
		</div>
	</form>
</div>

<?php $this->load->view('templates/footer'); ?>
