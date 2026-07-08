<?php $heading = 'Tambah Komoditas'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Master Data</span>
	<h2>Tambah Komoditas Tanaman</h2>
	<p>Data syarat tumbuh akan langsung digunakan oleh engine rekomendasi pada perhitungan berikutnya.</p>
</div>

<div class="kartu kartu-padding" style="max-width:820px;">
	<form action="<?= base_url('komoditas/simpan') ?>" method="post">
		<?= csrf_field() ?>

		<div class="baris-form">
			<div class="grup-form">
				<label for="nama_komoditas">Nama Komoditas</label>
				<input type="text" id="nama_komoditas" name="nama_komoditas" class="kontrol-form" placeholder="contoh: Cabai Rawit" required>
			</div>
			<div class="grup-form">
				<label for="nama_latin">Nama Latin <span class="opsional">(opsional)</span></label>
				<input type="text" id="nama_latin" name="nama_latin" class="kontrol-form" placeholder="contoh: Capsicum frutescens">
			</div>
		</div>

		<div class="grup-form">
			<label for="kategori_id">Kategori</label>
			<select id="kategori_id" name="kategori_id" class="kontrol-form">
				<option value="">Tanpa kategori</option>
				<?php foreach ($daftar_kategori as $id => $nama) : ?>
					<option value="<?= $id ?>"><?= html_escape($nama) ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<h4 style="font-size:13px; color:var(--warna-primer); margin:20px 0 12px;">Syarat Tumbuh - Suhu</h4>
		<div class="baris-form">
			<div class="grup-form">
				<label for="suhu_min_ideal">Suhu Minimum Ideal (&deg;C)</label>
				<input type="number" step="0.1" id="suhu_min_ideal" name="suhu_min_ideal" class="kontrol-form" placeholder="contoh: 20" required>
			</div>
			<div class="grup-form">
				<label for="suhu_max_ideal">Suhu Maksimum Ideal (&deg;C)</label>
				<input type="number" step="0.1" id="suhu_max_ideal" name="suhu_max_ideal" class="kontrol-form" placeholder="contoh: 30" required>
			</div>
		</div>

		<h4 style="font-size:13px; color:var(--warna-primer); margin:20px 0 12px;">Syarat Tumbuh - Curah Hujan (mm/bulan)</h4>
		<div class="baris-form">
			<div class="grup-form">
				<label for="curah_hujan_min_ideal">Curah Hujan Minimum Ideal</label>
				<input type="number" step="0.1" id="curah_hujan_min_ideal" name="curah_hujan_min_ideal" class="kontrol-form" placeholder="contoh: 60" required>
			</div>
			<div class="grup-form">
				<label for="curah_hujan_max_ideal">Curah Hujan Maksimum Ideal</label>
				<input type="number" step="0.1" id="curah_hujan_max_ideal" name="curah_hujan_max_ideal" class="kontrol-form" placeholder="contoh: 120" required>
			</div>
		</div>

		<h4 style="font-size:13px; color:var(--warna-primer); margin:20px 0 12px;">Syarat Tumbuh - Kelembapan (%)</h4>
		<div class="baris-form">
			<div class="grup-form">
				<label for="kelembapan_min_ideal">Kelembapan Minimum Ideal</label>
				<input type="number" step="0.1" id="kelembapan_min_ideal" name="kelembapan_min_ideal" class="kontrol-form" placeholder="contoh: 60" required>
			</div>
			<div class="grup-form">
				<label for="kelembapan_max_ideal">Kelembapan Maksimum Ideal</label>
				<input type="number" step="0.1" id="kelembapan_max_ideal" name="kelembapan_max_ideal" class="kontrol-form" placeholder="contoh: 80" required>
			</div>
		</div>

		<h4 style="font-size:13px; color:var(--warna-primer); margin:20px 0 12px;">Karakteristik Tambahan</h4>
		<div class="baris-form">
			<div class="grup-form">
				<label for="jenis_tanah_cocok">Jenis Tanah Cocok <span class="opsional">(opsional)</span></label>
				<input type="text" id="jenis_tanah_cocok" name="jenis_tanah_cocok" class="kontrol-form" placeholder="contoh: Lempung, Aluvial">
			</div>
			<div class="grup-form">
				<label for="lama_masa_tanam_hari">Lama Masa Tanam (hari) <span class="opsional">(opsional)</span></label>
				<input type="number" id="lama_masa_tanam_hari" name="lama_masa_tanam_hari" class="kontrol-form" placeholder="contoh: 90">
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="ph_tanah_min">pH Tanah Minimum <span class="opsional">(opsional)</span></label>
				<input type="number" step="0.1" id="ph_tanah_min" name="ph_tanah_min" class="kontrol-form" placeholder="contoh: 5.5">
			</div>
			<div class="grup-form">
				<label for="ph_tanah_max">pH Tanah Maksimum <span class="opsional">(opsional)</span></label>
				<input type="number" step="0.1" id="ph_tanah_max" name="ph_tanah_max" class="kontrol-form" placeholder="contoh: 6.8">
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="musim_tanam_ideal">Musim Tanam Ideal</label>
				<select id="musim_tanam_ideal" name="musim_tanam_ideal" class="kontrol-form" required>
					<option value="sepanjang_tahun">Sepanjang Tahun</option>
					<option value="musim_hujan">Musim Hujan</option>
					<option value="musim_kemarau">Musim Kemarau</option>
				</select>
			</div>
			<div class="grup-form">
				<label for="kebutuhan_sinar_matahari">Kebutuhan Sinar Matahari</label>
				<select id="kebutuhan_sinar_matahari" name="kebutuhan_sinar_matahari" class="kontrol-form" required>
					<option value="penuh">Penuh</option>
					<option value="sebagian">Sebagian</option>
					<option value="rendah">Rendah</option>
				</select>
			</div>
		</div>

		<div class="grup-form">
			<label for="deskripsi">Deskripsi <span class="opsional">(opsional)</span></label>
			<textarea id="deskripsi" name="deskripsi" class="kontrol-form" rows="3" placeholder="penjelasan umum tentang komoditas ini"></textarea>
		</div>

		<div class="grup-form">
			<label for="tips_perawatan">Tips Perawatan <span class="opsional">(opsional)</span></label>
			<textarea id="tips_perawatan" name="tips_perawatan" class="kontrol-form" rows="3" placeholder="saran praktis perawatan tanaman"></textarea>
		</div>

		<div class="flex-gap-8">
			<button type="submit" class="btn btn-primer">Simpan Komoditas</button>
			<a href="<?= base_url('komoditas') ?>" class="btn btn-garis">Batal</a>
		</div>
	</form>
</div>

<?php $this->load->view('templates/footer'); ?>
