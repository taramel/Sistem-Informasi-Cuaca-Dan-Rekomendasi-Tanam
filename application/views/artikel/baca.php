<?php $heading = 'Artikel'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="kartu kartu-padding" style="max-width:780px; margin:0 auto;">
	<span class="chip-filter" style="cursor:default; margin-bottom:14px;"><?= str_replace('_', ' ', ucfirst($artikel['kategori'])) ?></span>
	<h2 style="font-size:26px; color:var(--warna-primer); margin-bottom:10px;"><?= html_escape($artikel['judul']) ?></h2>
	<div class="teks-pudar teks-kecil" style="margin-bottom:24px;">
		Oleh <?= html_escape($artikel['nama_penulis'] ?: 'Tim SICUAT') ?> &middot; <?= tanggal_indo($artikel['created_at']) ?> &middot; <?= $artikel['dilihat'] ?> kali dibaca
	</div>

	<div class="artikel-konten">
		<?= $artikel['konten'] ?>
	</div>

	<div class="flex-gap-8" style="margin-top:28px; padding-top:20px; border-top:1px solid var(--warna-garis);">
		<a href="<?= base_url('artikel') ?>" class="btn btn-garis">Kembali ke Daftar Artikel</a>
		<?php if ($this->session->userdata('role') === 'admin') : ?>
			<a href="<?= base_url('artikel/edit/' . $artikel['id']) ?>" class="btn btn-primer">Edit Artikel</a>
		<?php endif; ?>
	</div>
</div>

<?php $this->load->view('templates/footer'); ?>
