<?php $heading = 'Data Lahan'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Manajemen Lahan</span>
	<h2><?= $this->session->userdata('role') === 'petani' ? 'Lahan Saya' : 'Data Lahan' ?></h2>
	<p>Pantau status tanam dan komoditas aktif di setiap lahan.</p>
</div>

<?php if ($ringkasan_panen['total_panen'] > 0) : ?>
<div class="kartu kartu-padding" style="margin-bottom:20px;">
	<div class="flex-antara" style="margin-bottom:14px;">
		<h3 style="font-size:14px; color:var(--warna-primer);">Ringkasan Hasil Panen</h3>
		<span class="teks-pudar teks-kecil"><?= $ringkasan_panen['total_panen'] ?> kali panen tercatat</span>
	</div>
	<div class="baris-form" style="margin-bottom:0;">
		<div>
			<div class="teks-pudar teks-kecil">Total Hasil</div>
			<div class="tabel-angka" style="font-size:19px; font-weight:700; color:var(--warna-primer);"><?= format_angka($ringkasan_panen['total_hasil_kg'], 1) ?> kg</div>
		</div>
		<div>
			<div class="teks-pudar teks-kecil">Rata-rata per Panen</div>
			<div class="tabel-angka" style="font-size:19px; font-weight:700;"><?= format_angka($ringkasan_panen['rata_hasil_kg'], 1) ?> kg</div>
		</div>
		<div>
			<div class="teks-pudar teks-kecil">Kualitas Sangat Baik &amp; Baik</div>
			<div class="tabel-angka" style="font-size:19px; font-weight:700; color:var(--warna-sesuai-tinggi);"><?= $ringkasan_panen['distribusi_kualitas']['sangat_baik'] + $ringkasan_panen['distribusi_kualitas']['baik'] ?> panen</div>
		</div>
		<div>
			<div class="teks-pudar teks-kecil">Kualitas Cukup &amp; Buruk</div>
			<div class="tabel-angka" style="font-size:19px; font-weight:700; color:var(--warna-sesuai-cukup);"><?= $ringkasan_panen['distribusi_kualitas']['cukup'] + $ringkasan_panen['distribusi_kualitas']['buruk'] ?> panen</div>
		</div>
	</div>
</div>
<?php endif; ?>

<div class="toolbar">
	<div></div>
	<a href="<?= base_url('lahan/tambah') ?>" class="btn btn-primer">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
		Tambah Lahan
	</a>
</div>

<div class="kartu">
	<div class="tabel-wrap">
		<table class="tabel-data">
			<thead>
				<tr>
					<th>Nama Lahan</th>
					<?php if ($this->session->userdata('role') !== 'petani') : ?><th>Pemilik</th><?php endif; ?>
					<th>Wilayah</th>
					<th>Luas</th>
					<th>Komoditas Aktif</th>
					<th>Status</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($daftar_lahan)) : ?>
					<tr><td colspan="7"><div class="kosong"><h4>Belum ada data lahan</h4><p>Tambahkan lahan pertama Anda untuk mulai mendapat rekomendasi tanam.</p></div></td></tr>
				<?php endif; ?>
				<?php foreach ($daftar_lahan as $l) : ?>
					<tr>
						<td><strong><?= html_escape($l['nama_lahan']) ?></strong></td>
						<?php if ($this->session->userdata('role') !== 'petani') : ?><td><?= html_escape($l['nama_lengkap']) ?></td><?php endif; ?>
						<td><?= html_escape($l['nama_wilayah']) ?></td>
						<td class="tabel-angka"><?= $l['luas_lahan'] ? format_angka($l['luas_lahan'], 0) . ' m&sup2;' : '-' ?></td>
						<td><?= html_escape($l['nama_komoditas'] ?: '-') ?></td>
						<td><span class="status-titik status-aktif"><?= str_replace('_', ' ', ucfirst($l['status_lahan'])) ?></span></td>
						<td>
							<div class="aksi-tabel">
								<a href="<?= base_url('lahan/detail/' . $l['id']) ?>" class="btn btn-garis btn-icon-only" title="Detail">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
								</a>
								<a href="<?= base_url('lahan/edit/' . $l['id']) ?>" class="btn btn-garis btn-icon-only" title="Edit">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
								</a>
								<a href="<?= base_url('lahan/hapus/' . $l['id']) ?>" class="btn btn-bahaya btn-icon-only" title="Hapus" data-confirm="Hapus lahan <?= html_escape($l['nama_lahan']) ?>?">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
								</a>
							</div>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>

<?php $this->load->view('templates/footer'); ?>
