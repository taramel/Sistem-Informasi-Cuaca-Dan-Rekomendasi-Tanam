<?php $heading = 'Artikel Edukasi'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Pusat Pengetahuan</span>
	<h2>Artikel Edukasi</h2>
	<p>Bacaan seputar cuaca, teknik tanam, dan penanganan hama untuk mendukung keputusan bertani Anda.</p>
</div>

<div class="toolbar">
	<form method="get" class="filter-bar">
		<input type="text" name="q" class="kontrol-form" placeholder="Cari artikel..." value="<?= html_escape($filter['keyword']) ?>" style="width:220px;">
		<select name="kategori" class="kontrol-form" onchange="this.form.submit()" style="width:180px;">
			<option value="">Semua Kategori</option>
			<option value="edukasi_cuaca" <?= $filter['kategori'] === 'edukasi_cuaca' ? 'selected' : '' ?>>Edukasi Cuaca</option>
			<option value="teknik_tanam" <?= $filter['kategori'] === 'teknik_tanam' ? 'selected' : '' ?>>Teknik Tanam</option>
			<option value="hama_penyakit" <?= $filter['kategori'] === 'hama_penyakit' ? 'selected' : '' ?>>Hama &amp; Penyakit</option>
			<option value="umum" <?= $filter['kategori'] === 'umum' ? 'selected' : '' ?>>Umum</option>
		</select>
		<button type="submit" class="btn btn-garis btn-kecil">Cari</button>
	</form>

	<?php if ($this->session->userdata('role') === 'admin') : ?>
		<a href="<?= base_url('artikel/tambah') ?>" class="btn btn-primer">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
			Tulis Artikel
		</a>
	<?php endif; ?>
</div>

<div class="grid-komoditas">
	<?php if (empty($daftar_artikel)) : ?>
		<div class="kartu kartu-padding kosong" style="grid-column:1/-1;">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
			<h4>Belum ada artikel</h4>
			<p>Artikel edukasi akan tampil di sini setelah diterbitkan.</p>
		</div>
	<?php endif; ?>

	<?php foreach ($daftar_artikel as $a) : ?>
		<a href="<?= base_url('artikel/baca/' . $a['slug']) ?>" class="kartu-komoditas" style="flex-direction:column; align-items:stretch; text-decoration:none; color:inherit;">
			<div class="flex-antara" style="margin-bottom:8px;">
				<span class="chip-filter" style="cursor:default;"><?= str_replace('_', ' ', ucfirst($a['kategori'])) ?></span>
				<?php if ($a['status'] === 'draft') : ?><span class="badge-sesuai badge-sesuai-cukup">Draft</span><?php endif; ?>
			</div>
			<div class="komoditas-nama"><?= html_escape($a['judul']) ?></div>
			<p class="komoditas-catatan"><?= html_escape($a['ringkasan'] ?: mb_strimwidth(strip_tags($a['konten']), 0, 110, '...')) ?></p>
			<div class="flex-antara teks-pudar teks-kecil" style="margin-top:8px;">
				<span><?= html_escape($a['nama_penulis'] ?: 'Tim SICUAT') ?></span>
				<span><?= waktu_lalu($a['created_at']) ?></span>
			</div>
		</a>
	<?php endforeach; ?>
</div>

<?php $this->load->view('templates/footer'); ?>
