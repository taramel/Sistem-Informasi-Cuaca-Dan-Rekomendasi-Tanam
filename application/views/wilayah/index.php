<?php $heading = 'Data Wilayah'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Master Data</span>
	<h2>Data Wilayah</h2>
	<p>Kelola wilayah cakupan pemantauan cuaca dan rekomendasi tanam.</p>
</div>

<div class="toolbar">
	<form method="get" class="filter-bar">
		<input type="text" name="q" class="kontrol-form" placeholder="Cari nama wilayah atau kabupaten..." value="<?= html_escape($keyword) ?>" style="width:260px;">
		<button type="submit" class="btn btn-garis btn-kecil">Cari</button>
	</form>
	<a href="<?= base_url('wilayah/tambah') ?>" class="btn btn-primer">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
		Tambah Wilayah
	</a>
</div>

<div class="kartu">
	<div class="tabel-wrap">
		<table class="tabel-data">
			<thead>
				<tr>
					<th>Nama Wilayah</th>
					<th>Kabupaten</th>
					<th>Provinsi</th>
					<th>Jenis Tanah</th>
					<th>Ketinggian</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($daftar_wilayah)) : ?>
					<tr><td colspan="6"><div class="kosong"><h4>Belum ada data wilayah</h4><p>Tambahkan wilayah pertama untuk mulai memantau cuaca.</p></div></td></tr>
				<?php endif; ?>
				<?php foreach ($daftar_wilayah as $w) : ?>
					<tr>
						<td><strong><?= html_escape($w['nama_wilayah']) ?></strong></td>
						<td><?= html_escape($w['kabupaten']) ?></td>
						<td><?= html_escape($w['provinsi']) ?></td>
						<td><?= html_escape($w['jenis_tanah_dominan'] ?: '-') ?></td>
						<td class="tabel-angka"><?= $w['ketinggian_mdpl'] !== null ? $w['ketinggian_mdpl'] . ' mdpl' : '-' ?></td>
						<td>
							<div class="aksi-tabel">
								<a href="<?= base_url('cuaca/sync/' . $w['id']) ?>" class="btn btn-garis btn-icon-only" title="Sinkronisasi Cuaca dari OpenWeather" data-confirm="Ambil data cuaca terbaru untuk <?= html_escape($w['nama_wilayah']) ?> dari OpenWeather?">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10"/><path d="M20.49 15a9 9 0 0 1-14.85 3.36L1 14"/></svg>
								</a>
								<a href="<?= base_url('wilayah/edit/' . $w['id']) ?>" class="btn btn-garis btn-icon-only" title="Edit">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
								</a>
								<a href="<?= base_url('wilayah/hapus/' . $w['id']) ?>" class="btn btn-bahaya btn-icon-only" title="Hapus" data-confirm="Hapus wilayah <?= html_escape($w['nama_wilayah']) ?>? Seluruh data cuaca terkait akan ikut terhapus.">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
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
