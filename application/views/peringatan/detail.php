<?php $heading = 'Detail Peringatan'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow"><?= html_escape($peringatan['nama_wilayah']) ?></span>
	<h2><?= html_escape($peringatan['judul']) ?></h2>
</div>

<div class="kartu kartu-padding" style="max-width:760px;">
	<div class="flex-gap-8" style="margin-bottom:16px;">
		<?= badge_tingkat_bahaya($peringatan['tingkat_bahaya']) ?>
		<span class="status-titik <?= $peringatan['status'] === 'aktif' ? 'status-aktif' : 'status-nonaktif' ?>"><?= ucfirst($peringatan['status']) ?></span>
		<span class="chip-filter" style="cursor:default;"><?= str_replace('_', ' ', ucfirst($peringatan['jenis_peringatan'])) ?></span>
	</div>

	<div class="teks-pudar teks-kecil" style="margin-bottom:18px;">
		Berlaku <?= tanggal_indo($peringatan['tanggal_mulai']) ?><?= $peringatan['tanggal_selesai'] ? ' hingga ' . tanggal_indo($peringatan['tanggal_selesai']) : '' ?>
	</div>

	<h4 style="font-size:13px; color:var(--warna-primer); margin-bottom:8px;">Deskripsi</h4>
	<p style="font-size:14px; line-height:1.7; margin-bottom:20px;"><?= nl2br(html_escape($peringatan['deskripsi'])) ?></p>

	<?php if ($peringatan['rekomendasi_tindakan']) : ?>
		<h4 style="font-size:13px; color:var(--warna-primer); margin-bottom:8px;">Rekomendasi Tindakan</h4>
		<p style="font-size:14px; line-height:1.7; margin-bottom:20px;"><?= nl2br(html_escape($peringatan['rekomendasi_tindakan'])) ?></p>
	<?php endif; ?>

	<div class="flex-gap-8">
		<a href="<?= base_url('peringatan') ?>" class="btn btn-garis">Kembali</a>
		<?php if ($peringatan['status'] === 'aktif' && $this->session->userdata('role') === 'admin') : ?>
			<a href="<?= base_url('peringatan/selesaikan/' . $peringatan['id']) ?>" class="btn btn-primer" data-confirm="Tandai peringatan ini sebagai berakhir?">Tandai Berakhir</a>
		<?php endif; ?>
	</div>
</div>

<?php $this->load->view('templates/footer'); ?>
