<?php $heading = 'Rekomendasi Tanam'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Hasil Analisis Engine</span>
	<h2>Rekomendasi Tanam</h2>
	<p>Skor kesesuaian dihitung dari perbandingan kondisi cuaca aktual dengan syarat tumbuh ideal setiap komoditas.</p>
</div>

<div class="toolbar">
	<form method="get" class="filter-bar">
		<select name="wilayah_id" class="kontrol-form" style="width:220px;" onchange="this.form.submit()">
			<option value="">Pilih wilayah</option>
			<?php foreach ($daftar_wilayah as $id => $nama) : ?>
				<option value="<?= $id ?>" <?= $wilayah_id == $id ? 'selected' : '' ?>><?= html_escape($nama) ?></option>
			<?php endforeach; ?>
		</select>
		<input type="date" name="tanggal" class="kontrol-form" value="<?= html_escape($tanggal) ?>" style="width:160px;" onchange="this.form.submit()">
	</form>
</div>

<?php if (!$cuaca) : ?>
	<div class="kartu kartu-padding kosong">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z"/></svg>
		<h4>Data cuaca tidak ditemukan</h4>
		<p>Tidak ada data cuaca tercatat untuk wilayah dan tanggal yang dipilih.</p>
	</div>
<?php else : ?>

	<div class="kartu kartu-padding" style="margin-bottom:20px;">
		<div class="flex-antara">
			<div>
				<div class="teks-pudar teks-kecil">Berdasarkan data cuaca</div>
				<div style="font-weight:700; font-size:15px;"><?= tanggal_indo($cuaca['tanggal']) ?></div>
			</div>
			<div class="mini-skor-list">
				<div class="mini-skor-item">Suhu <strong><?= format_angka($cuaca['suhu_rata'], 1) ?>&deg;C</strong></div>
				<div class="mini-skor-item">Hujan <strong><?= format_angka($cuaca['curah_hujan'], 1) ?>mm</strong></div>
				<div class="mini-skor-item">Lembap <strong><?= format_angka($cuaca['kelembapan'], 0) ?>%</strong></div>
			</div>
		</div>
	</div>

	<?php if (!empty($daftar_rekomendasi)) : ?>
		<div class="grid-komoditas">
			<?php foreach ($daftar_rekomendasi as $r) : ?>
				<a href="<?= base_url('rekomendasi/detail/' . $r['id']) ?>" class="kartu-komoditas" style="text-decoration:none; color:inherit;">
					<div class="gauge-kelopak" data-skor="<?= $r['skor_total'] ?>">
						<svg viewBox="0 0 84 84">
							<circle class="gauge-kelopak-track" cx="42" cy="42" r="34"/>
							<circle class="gauge-kelopak-nilai" cx="42" cy="42" r="34"/>
						</svg>
						<div class="gauge-kelopak-teks">
							<strong><?= round($r['skor_total']) ?></strong>
							<span>skor</span>
						</div>
					</div>
					<div class="komoditas-info">
						<div class="komoditas-nama"><?= html_escape($r['nama_komoditas']) ?></div>
						<?= badge_kesesuaian($r['kategori_kesesuaian']) ?>
						<p class="komoditas-catatan"><?= html_escape(mb_strimwidth($r['catatan_analisis'], 0, 100, '...')) ?></p>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<div class="kosong">
			<h4>Belum ada rekomendasi tersimpan</h4>
			<p>Rekomendasi dihitung otomatis saat data cuaca diinput pertama kali.</p>
		</div>
	<?php endif; ?>

<?php endif; ?>

<?php $this->load->view('templates/footer'); ?>
