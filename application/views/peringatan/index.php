<?php $heading = 'Peringatan Cuaca'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Notifikasi Risiko</span>
	<h2>Peringatan Cuaca</h2>
	<p>Informasi cuaca ekstrem yang berpotensi merugikan tanaman di wilayah tertentu.</p>
</div>

<div class="toolbar">
	<form method="get" class="filter-bar">
		<select name="wilayah_id" class="kontrol-form" style="width:200px;" onchange="this.form.submit()">
			<option value="">Semua Wilayah</option>
			<?php foreach ($daftar_wilayah as $id => $nama) : ?>
				<option value="<?= $id ?>" <?= $filter['wilayah_id'] == $id ? 'selected' : '' ?>><?= html_escape($nama) ?></option>
			<?php endforeach; ?>
		</select>
		<select name="status" class="kontrol-form" style="width:150px;" onchange="this.form.submit()">
			<option value="">Semua Status</option>
			<option value="aktif" <?= $filter['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
			<option value="berakhir" <?= $filter['status'] === 'berakhir' ? 'selected' : '' ?>>Berakhir</option>
		</select>
	</form>
	<?php if ($this->session->userdata('role') === 'admin') : ?>
	<a href="<?= base_url('peringatan/tambah') ?>" class="btn btn-primer">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
		Buat Peringatan
	</a>
	<?php endif; ?>
</div>

<?php if (empty($daftar_peringatan)) : ?>
	<div class="kartu kartu-padding kosong">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
		<h4>Tidak ada peringatan</h4>
		<p>Belum ada peringatan cuaca yang tercatat untuk filter ini.</p>
	</div>
<?php else : ?>
	<?php foreach ($daftar_peringatan as $p) : ?>
		<div class="kartu kartu-padding" style="margin-bottom:14px;">
			<div class="flex-antara">
				<div>
					<div class="flex-gap-8" style="margin-bottom:6px;">
						<?= badge_tingkat_bahaya($p['tingkat_bahaya']) ?>
						<span class="status-titik <?= $p['status'] === 'aktif' ? 'status-aktif' : 'status-nonaktif' ?>"><?= ucfirst($p['status']) ?></span>
					</div>
					<h3 style="font-size:16px; color:var(--warna-primer); margin-bottom:4px;"><?= html_escape($p['judul']) ?></h3>
					<div class="teks-pudar teks-kecil"><?= html_escape($p['nama_wilayah']) ?> &middot; <?= tanggal_indo($p['tanggal_mulai']) ?><?= $p['tanggal_selesai'] ? ' - ' . tanggal_indo($p['tanggal_selesai']) : '' ?></div>
				</div>
				<div class="flex-gap-8">
					<a href="<?= base_url('peringatan/detail/' . $p['id']) ?>" class="btn btn-garis btn-kecil">Detail</a>
					<?php if ($this->session->userdata('role') === 'admin') : ?>
						<?php if ($p['status'] === 'aktif') : ?>
							<a href="<?= base_url('peringatan/selesaikan/' . $p['id']) ?>" class="btn btn-garis btn-kecil" data-confirm="Tandai peringatan ini sebagai berakhir?">Selesaikan</a>
						<?php endif; ?>
						<a href="<?= base_url('peringatan/hapus/' . $p['id']) ?>" class="btn btn-bahaya btn-icon-only" data-confirm="Hapus peringatan ini?">
							<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
						</a>
					<?php endif; ?>
				</div>
			</div>
			<p class="teks-pudar" style="font-size:13.5px; margin-top:12px; margin-bottom:0;"><?= html_escape(mb_strimwidth($p['deskripsi'], 0, 160, '...')) ?></p>
		</div>
	<?php endforeach; ?>
<?php endif; ?>

<?php $this->load->view('templates/footer'); ?>
