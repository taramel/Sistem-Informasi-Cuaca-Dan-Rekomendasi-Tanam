<?php $heading = 'Dashboard Administrator'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Ringkasan Sistem</span>
	<h2>Dashboard Administrator</h2>
	<p>Pantau keseluruhan data cuaca, komoditas, dan aktivitas pengguna SICUAT.</p>
</div>

<div class="grid-statistik">
	<div class="kartu-statistik">
		<div class="ikon-statistik" style="background:var(--warna-primer-pudar); color:var(--warna-primer);">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 1 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
		</div>
		<div class="statistik-isi">
			<div class="statistik-label">Wilayah Cakupan</div>
			<div class="statistik-nilai"><?= $total_wilayah ?></div>
		</div>
	</div>

	<div class="kartu-statistik">
		<div class="ikon-statistik" style="background:var(--warna-aksen-pudar); color:#8A5A14;">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19a4.5 4.5 0 0 0 0-9 6 6 0 0 0-11.4-2A5 5 0 0 0 5.5 19h12z"/></svg>
		</div>
		<div class="statistik-isi">
			<div class="statistik-label">Total Data Cuaca</div>
			<div class="statistik-nilai"><?= $total_data_cuaca ?></div>
		</div>
	</div>

	<div class="kartu-statistik">
		<div class="ikon-statistik" style="background:#DCEFE3; color:var(--warna-primer);">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c4-1 7-5 7-10V5l-7-3-7 3v7c0 5 3 9 7 10z"/></svg>
		</div>
		<div class="statistik-isi">
			<div class="statistik-label">Komoditas Terdaftar</div>
			<div class="statistik-nilai"><?= $total_komoditas ?></div>
		</div>
	</div>

	<div class="kartu-statistik">
		<div class="ikon-statistik" style="background:#FBE3D2; color:var(--warna-bahaya-tinggi);">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
		</div>
		<div class="statistik-isi">
			<div class="statistik-label">Peringatan Aktif</div>
			<div class="statistik-nilai"><?= $peringatan_aktif ?></div>
		</div>
	</div>

	<div class="kartu-statistik">
		<div class="ikon-statistik" style="background:#EFE3F8; color:#5B2D8C;">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
		</div>
		<div class="statistik-isi">
			<div class="statistik-label">Petani Terdaftar</div>
			<div class="statistik-nilai"><?= $total_petani ?></div>
		</div>
	</div>

	<div class="kartu-statistik">
		<div class="ikon-statistik" style="background:var(--warna-primer-pudar); color:var(--warna-primer);">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 22h20"/><path d="M4 22V12l8-8 8 8v10"/></svg>
		</div>
		<div class="statistik-isi">
			<div class="statistik-label">Lahan Terdaftar</div>
			<div class="statistik-nilai"><?= $total_lahan ?></div>
		</div>
	</div>
</div>

<div style="display:grid; grid-template-columns: 1.3fr 1fr; gap:20px; align-items:start;">
	<div>
		<div class="kartu">
			<div class="kartu-header">
				<div>
					<h3>Sebaran Kesesuaian Rekomendasi</h3>
					<p>Distribusi seluruh hasil perhitungan engine rekomendasi</p>
				</div>
			</div>
			<div class="kartu-padding">
				<?php
					$total_rek = max(1, $total_rekomendasi);
					$item_sebaran = array(
						array('label' => 'Sangat Sesuai', 'key' => 'sangat_sesuai', 'warna' => 'var(--warna-sesuai-tinggi)'),
						array('label' => 'Sesuai', 'key' => 'sesuai', 'warna' => 'var(--warna-sesuai-baik)'),
						array('label' => 'Cukup Sesuai', 'key' => 'cukup_sesuai', 'warna' => 'var(--warna-sesuai-cukup)'),
						array('label' => 'Tidak Sesuai', 'key' => 'tidak_sesuai', 'warna' => 'var(--warna-sesuai-rendah)'),
					);
				?>
				<?php foreach ($item_sebaran as $item) :
					$jumlah = $sebaran_kesesuaian[$item['key']];
					$persen = round(($jumlah / $total_rek) * 100);
				?>
					<div style="margin-bottom:14px;">
						<div class="flex-antara" style="margin-bottom:6px;">
							<span style="font-size:13px; font-weight:600;"><?= $item['label'] ?></span>
							<span class="tabel-angka teks-pudar teks-kecil"><?= $jumlah ?> (<?= $persen ?>%)</span>
						</div>
						<div style="height:8px; background:var(--warna-bg); border-radius:999px; overflow:hidden;">
							<div style="height:100%; width:<?= $persen ?>%; background:<?= $item['warna'] ?>; border-radius:999px;"></div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="kartu" style="margin-top:18px;">
			<div class="kartu-header">
				<div>
					<h3>Data Cuaca Terbaru</h3>
				</div>
				<a href="<?= base_url('cuaca') ?>" class="btn btn-garis btn-kecil">Kelola Data</a>
			</div>
			<div class="tabel-wrap">
				<table class="tabel-data">
					<thead>
						<tr>
							<th>Wilayah</th>
							<th>Tanggal</th>
							<th>Suhu</th>
							<th>Kelembapan</th>
							<th>Kondisi</th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($cuaca_terbaru)) : ?>
							<tr><td colspan="5" class="teks-pudar" style="text-align:center; padding:24px;">Belum ada data cuaca.</td></tr>
						<?php endif; ?>
						<?php foreach ($cuaca_terbaru as $c) : $b = badge_kondisi_langit($c['kondisi_langit']); ?>
							<tr>
								<td><?= html_escape($c['nama_wilayah']) ?></td>
								<td><?= tanggal_indo($c['tanggal']) ?></td>
								<td class="tabel-angka"><?= format_angka($c['suhu_rata'], 1) ?>&deg;C</td>
								<td class="tabel-angka"><?= format_angka($c['kelembapan'], 0) ?>%</td>
								<td><?= $b['label'] ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<div>
		<div class="kartu">
			<div class="kartu-header">
				<div><h3>Peringatan Aktif</h3></div>
				<a href="<?= base_url('peringatan') ?>" class="btn btn-garis btn-kecil">Lihat</a>
			</div>
			<div class="kartu-padding">
				<?php if (empty($peringatan_terbaru)) : ?>
					<p class="teks-pudar teks-kecil">Tidak ada peringatan cuaca aktif saat ini.</p>
				<?php endif; ?>
				<?php foreach ($peringatan_terbaru as $p) : ?>
					<div style="padding:11px 0; border-bottom:1px solid var(--warna-garis);">
						<div class="flex-antara" style="margin-bottom:4px;">
							<strong style="font-size:13px;"><?= html_escape($p['judul']) ?></strong>
							<?= badge_tingkat_bahaya($p['tingkat_bahaya']) ?>
						</div>
						<div class="teks-pudar teks-kecil"><?= html_escape($p['nama_wilayah']) ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="kartu" style="margin-top:18px;">
			<div class="kartu-header">
				<div><h3>Wilayah Terpantau</h3></div>
			</div>
			<div class="kartu-padding">
				<?php foreach (array_slice($daftar_wilayah, 0, 6) as $w) : ?>
					<div class="flex-antara" style="padding:9px 0; border-bottom:1px solid var(--warna-garis);">
						<span style="font-size:13px;"><?= html_escape($w['nama_wilayah']) ?></span>
						<span class="teks-pudar teks-kecil"><?= html_escape($w['kabupaten']) ?></span>
					</div>
				<?php endforeach; ?>
				<a href="<?= base_url('wilayah') ?>" class="btn btn-garis btn-kecil btn-blok" style="margin-top:12px;">Kelola Wilayah</a>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view('templates/footer'); ?>
