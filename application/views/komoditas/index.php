<?php $heading = 'Data Komoditas Tanaman'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Master Data</span>
	<h2>Komoditas Tanaman</h2>
	<p>Syarat tumbuh ideal setiap komoditas, menjadi acuan utama engine rekomendasi tanam.</p>
</div>

<div class="toolbar">
	<form method="get" class="filter-bar">
		<input type="text" name="q" class="kontrol-form" placeholder="Cari nama komoditas..." value="<?= html_escape($filter['keyword']) ?>" style="width:220px;">
		<select name="kategori_id" class="kontrol-form" onchange="this.form.submit()" style="width:180px;">
			<option value="">Semua Kategori</option>
			<?php foreach ($daftar_kategori as $k) : ?>
				<option value="<?= $k['id'] ?>" <?= $filter['kategori_id'] == $k['id'] ? 'selected' : '' ?>><?= html_escape($k['nama_kategori']) ?></option>
			<?php endforeach; ?>
		</select>
		<button type="submit" class="btn btn-garis btn-kecil">Cari</button>
	</form>

	<?php if (in_array($this->session->userdata('role'), array('admin'), true)) : ?>
		<a href="<?= base_url('komoditas/tambah') ?>" class="btn btn-primer">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
			Tambah Komoditas
		</a>
	<?php endif; ?>
</div>

<div class="grid-komoditas">
	<?php if (empty($daftar_komoditas)) : ?>
		<div class="kartu kartu-padding kosong" style="grid-column: 1/-1;">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c4-1 7-5 7-10V5l-7-3-7 3v7c0 5 3 9 7 10z"/></svg>
			<h4>Belum ada data komoditas</h4>
			<p>Tambahkan komoditas pertama untuk mengaktifkan engine rekomendasi.</p>
		</div>
	<?php endif; ?>

	<?php foreach ($daftar_komoditas as $k) : ?>
		<div class="kartu-komoditas" style="flex-direction:column; align-items:stretch;">
			<div class="flex-antara">
				<div class="komoditas-nama"><?= html_escape($k['nama_komoditas']) ?></div>
				<span class="chip-filter" style="cursor:default;"><?= html_escape($k['nama_kategori'] ?: 'Umum') ?></span>
			</div>
			<?php if ($k['nama_latin']) : ?>
				<div class="teks-pudar teks-kecil" style="font-style:italic; margin-bottom:10px;"><?= html_escape($k['nama_latin']) ?></div>
			<?php endif; ?>

			<div class="mini-skor-list" style="margin-bottom:12px;">
				<div class="mini-skor-item">Suhu <strong><?= format_angka($k['suhu_min_ideal'], 0) ?>&deg;-<?= format_angka($k['suhu_max_ideal'], 0) ?>&deg;C</strong></div>
				<div class="mini-skor-item">Hujan <strong><?= format_angka($k['curah_hujan_min_ideal'], 0) ?>-<?= format_angka($k['curah_hujan_max_ideal'], 0) ?>mm</strong></div>
			</div>

			<div class="flex-gap-8">
				<a href="<?= base_url('komoditas/detail/' . $k['id']) ?>" class="btn btn-garis btn-kecil" style="flex:1; justify-content:center;">Lihat Detail</a>
				<?php if ($this->session->userdata('role') === 'admin') : ?>
					<a href="<?= base_url('komoditas/edit/' . $k['id']) ?>" class="btn btn-garis btn-icon-only" title="Edit">
						<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
					</a>
					<a href="<?= base_url('komoditas/hapus/' . $k['id']) ?>" class="btn btn-bahaya btn-icon-only" title="Hapus" data-confirm="Hapus komoditas <?= html_escape($k['nama_komoditas']) ?>?">
						<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
					</a>
				<?php endif; ?>
			</div>
		</div>
	<?php endforeach; ?>
</div>

<?php if ($this->session->userdata('role') === 'admin') : ?>
<div class="kartu kartu-padding" style="margin-top:22px; max-width:480px;">
	<h3 style="font-size:13.5px; color:var(--warna-primer); margin-bottom:12px;">Tambah Kategori Baru</h3>
	<form action="<?= base_url('komoditas/tambah_kategori') ?>" method="post" class="flex-gap-8">
		<?= csrf_field() ?>
		<input type="text" name="nama_kategori" class="kontrol-form" placeholder="contoh: Tanaman Obat" required>
		<button type="submit" class="btn btn-garis btn-kecil">Tambah</button>
	</form>
</div>
<?php endif; ?>

<?php $this->load->view('templates/footer'); ?>
