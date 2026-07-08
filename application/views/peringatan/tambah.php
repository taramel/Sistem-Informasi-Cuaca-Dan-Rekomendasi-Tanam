<?php $heading = 'Buat Peringatan'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Notifikasi Risiko</span>
	<h2>Buat Peringatan Cuaca</h2>
	<p>Peringatan akan langsung tampil bagi seluruh petani di wilayah terkait.</p>
</div>

<div class="kartu kartu-padding" style="max-width:720px;">
	<form action="<?= base_url('peringatan/simpan') ?>" method="post">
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
				<label for="tingkat_bahaya">Tingkat Bahaya</label>
				<select id="tingkat_bahaya" name="tingkat_bahaya" class="kontrol-form" required>
					<option value="rendah">Rendah</option>
					<option value="sedang" selected>Sedang</option>
					<option value="tinggi">Tinggi</option>
					<option value="darurat">Darurat</option>
				</select>
			</div>
		</div>

		<div class="grup-form">
			<label for="judul">Judul Peringatan</label>
			<input type="text" id="judul" name="judul" class="kontrol-form" placeholder="contoh: Potensi Hujan Lebat Berkepanjangan" required>
		</div>

		<div class="grup-form">
			<label for="jenis_peringatan">Jenis Peringatan</label>
			<select id="jenis_peringatan" name="jenis_peringatan" class="kontrol-form" required>
				<option value="banjir">Banjir / Genangan</option>
				<option value="kekeringan">Kekeringan</option>
				<option value="angin_kencang">Angin Kencang</option>
				<option value="suhu_ekstrem">Suhu Ekstrem</option>
				<option value="hama_potensial">Potensi Hama</option>
			</select>
		</div>

		<div class="grup-form">
			<label for="deskripsi">Deskripsi</label>
			<textarea id="deskripsi" name="deskripsi" class="kontrol-form" rows="4" placeholder="jelaskan kondisi dan potensi dampak cuaca ini" required></textarea>
		</div>

		<div class="grup-form">
			<label for="rekomendasi_tindakan">Rekomendasi Tindakan <span class="opsional">(opsional)</span></label>
			<textarea id="rekomendasi_tindakan" name="rekomendasi_tindakan" class="kontrol-form" rows="3" placeholder="langkah yang disarankan bagi petani"></textarea>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="tanggal_mulai">Tanggal Mulai</label>
				<input type="date" id="tanggal_mulai" name="tanggal_mulai" class="kontrol-form" required value="<?= date('Y-m-d') ?>">
			</div>
			<div class="grup-form">
				<label for="tanggal_selesai">Estimasi Selesai <span class="opsional">(opsional)</span></label>
				<input type="date" id="tanggal_selesai" name="tanggal_selesai" class="kontrol-form">
			</div>
		</div>

		<div class="flex-gap-8">
			<button type="submit" class="btn btn-primer">Terbitkan Peringatan</button>
			<a href="<?= base_url('peringatan') ?>" class="btn btn-garis">Batal</a>
		</div>
	</form>
</div>

<?php $this->load->view('templates/footer'); ?>
