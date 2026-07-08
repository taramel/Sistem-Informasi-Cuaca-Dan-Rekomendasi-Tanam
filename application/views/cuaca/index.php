<?php $heading = 'Data Cuaca'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Pemantauan Harian</span>
	<h2>Data Cuaca</h2>
	<p>Catatan kondisi cuaca harian per wilayah sebagai dasar perhitungan rekomendasi tanam.</p>
</div>

<div class="toolbar">
	<form method="get" class="filter-bar">
		<select name="wilayah_id" class="kontrol-form" style="width:200px;" onchange="this.form.submit()">
			<option value="">Semua Wilayah</option>
			<?php foreach ($daftar_wilayah as $id => $nama) : ?>
				<option value="<?= $id ?>" <?= $filter['wilayah_id'] == $id ? 'selected' : '' ?>><?= html_escape($nama) ?></option>
			<?php endforeach; ?>
		</select>
		<input type="date" name="tanggal_mulai" class="kontrol-form" value="<?= html_escape($filter['tanggal_mulai']) ?>" style="width:150px;">
		<input type="date" name="tanggal_akhir" class="kontrol-form" value="<?= html_escape($filter['tanggal_akhir']) ?>" style="width:150px;">
		<button type="submit" class="btn btn-garis btn-kecil">Terapkan</button>
	</form>
	<div class="flex-gap-8">
		<a href="<?= base_url('cuaca/grafik') ?>" class="btn btn-garis">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"/></svg>
			Grafik Tren
		</a>
		<?php if ($this->session->userdata('role') === 'admin') : ?>
		<a href="<?= base_url('cuaca/sync_semua') ?>" class="btn btn-garis" data-confirm="Ambil data cuaca terbaru dari OpenWeather untuk seluruh wilayah? Data hari ini akan diperbarui.">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10"/><path d="M20.49 15a9 9 0 0 1-14.85 3.36L1 14"/></svg>
			Sinkronisasi Semua Wilayah
		</a>
		<a href="<?= base_url('cuaca/tambah') ?>" class="btn btn-primer">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
			Input Data Cuaca
		</a>
		<?php endif; ?>
	</div>
</div>

<?php if ($this->session->userdata('role') === 'admin') : ?>
<div class="kartu kartu-padding" style="margin-bottom:18px;">
	<div class="flex-antara" style="margin-bottom:12px;">
		<h3 style="font-size:13.5px; color:var(--warna-primer);">Sinkronisasi Per Wilayah</h3>
		<span class="teks-pudar teks-kecil">Sumber: OpenWeatherMap Current Weather API</span>
	</div>
	<div class="flex-gap-8" style="flex-wrap:wrap;">
		<?php foreach ($daftar_wilayah as $id => $nama) : ?>
			<a href="<?= base_url('cuaca/sync/' . $id) ?>" class="btn btn-garis btn-kecil" data-confirm="Ambil data cuaca terbaru untuk <?= html_escape($nama) ?> dari OpenWeather?">
				<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10"/><path d="M20.49 15a9 9 0 0 1-14.85 3.36L1 14"/></svg>
				<?= html_escape($nama) ?>
			</a>
		<?php endforeach; ?>
	</div>
</div>
<?php endif; ?>

<div class="kartu">
	<div class="tabel-wrap">
		<table class="tabel-data">
			<thead>
				<tr>
					<th>Wilayah</th>
					<th>Tanggal</th>
					<th>Suhu (Min/Rata/Max)</th>
					<th>Kelembapan</th>
					<th>Curah Hujan</th>
					<th>Kondisi Langit</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($daftar_cuaca)) : ?>
					<tr><td colspan="7"><div class="kosong"><h4>Belum ada data cuaca</h4><p>Mulai catat kondisi cuaca harian wilayah Anda.</p></div></td></tr>
				<?php endif; ?>
				<?php foreach ($daftar_cuaca as $c) : $b = badge_kondisi_langit($c['kondisi_langit']); ?>
					<tr>
						<td><strong><?= html_escape($c['nama_wilayah']) ?></strong></td>
						<td><?= tanggal_indo($c['tanggal']) ?></td>
						<td class="tabel-angka"><?= format_angka($c['suhu_min'], 1) ?> / <?= format_angka($c['suhu_rata'], 1) ?> / <?= format_angka($c['suhu_max'], 1) ?> &deg;C</td>
						<td class="tabel-angka"><?= format_angka($c['kelembapan'], 0) ?>%</td>
						<td class="tabel-angka"><?= format_angka($c['curah_hujan'], 1) ?> mm</td>
						<td><?= $b['label'] ?></td>
						<td>
							<div class="aksi-tabel">
								<a href="<?= base_url('cuaca/detail/' . $c['id']) ?>" class="btn btn-garis btn-icon-only" title="Detail">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
								</a>
								<?php if ($this->session->userdata('role') === 'admin') : ?>
								<a href="<?= base_url('cuaca/edit/' . $c['id']) ?>" class="btn btn-garis btn-icon-only" title="Edit">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
								</a>
								<a href="<?= base_url('cuaca/hapus/' . $c['id']) ?>" class="btn btn-bahaya btn-icon-only" title="Hapus" data-confirm="Hapus data cuaca ini? Seluruh rekomendasi terkait akan ikut terhapus.">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
								</a>
								<?php endif; ?>
							</div>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>

<?php $this->load->view('templates/footer'); ?>
