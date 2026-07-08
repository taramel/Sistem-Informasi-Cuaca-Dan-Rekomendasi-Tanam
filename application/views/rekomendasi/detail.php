<?php $heading = 'Detail Rekomendasi'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow"><?= html_escape($rekomendasi['nama_wilayah']) ?> &middot; <?= tanggal_indo($rekomendasi['tanggal_rekomendasi']) ?></span>
	<h2><?= html_escape($rekomendasi['nama_komoditas']) ?></h2>
</div>

<div style="display:grid; grid-template-columns: 240px 1fr; gap:24px; align-items:start;">

	<div class="kartu kartu-padding" style="text-align:center;">
		<div class="gauge-kelopak" data-skor="<?= $rekomendasi['skor_total'] ?>" style="width:140px; height:140px; margin:0 auto 14px;">
			<svg viewBox="0 0 84 84" style="width:140px; height:140px;">
				<circle class="gauge-kelopak-track" cx="42" cy="42" r="34"/>
				<circle class="gauge-kelopak-nilai" cx="42" cy="42" r="34"/>
			</svg>
			<div class="gauge-kelopak-teks">
				<strong style="font-size:30px;"><?= round($rekomendasi['skor_total']) ?></strong>
				<span>skor total</span>
			</div>
		</div>
		<?= badge_kesesuaian($rekomendasi['kategori_kesesuaian']) ?>
	</div>

	<div class="kartu kartu-padding">
		<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:16px;">Rincian Skor per Parameter</h3>

		<?php
			$parameter = array(
				array('label' => 'Kesesuaian Suhu', 'skor' => $rekomendasi['skor_suhu'], 'bobot' => '40%', 'aktual' => format_angka($rekomendasi['suhu_rata'], 1) . '°C'),
				array('label' => 'Kesesuaian Curah Hujan', 'skor' => $rekomendasi['skor_curah_hujan'], 'bobot' => '35%', 'aktual' => format_angka($rekomendasi['curah_hujan'], 1) . ' mm/hari'),
				array('label' => 'Kesesuaian Kelembapan', 'skor' => $rekomendasi['skor_kelembapan'], 'bobot' => '25%', 'aktual' => format_angka($rekomendasi['kelembapan'], 0) . '%'),
			);
		?>

		<?php foreach ($parameter as $p) : ?>
			<div style="margin-bottom:16px;">
				<div class="flex-antara" style="margin-bottom:6px;">
					<span style="font-size:13px; font-weight:600;"><?= $p['label'] ?> <span class="teks-pudar teks-kecil">(bobot <?= $p['bobot'] ?>)</span></span>
					<span class="tabel-angka" style="font-weight:700; color:<?= skor_warna($p['skor']) ?>;"><?= format_angka($p['skor'], 0) ?></span>
				</div>
				<div style="height:8px; background:var(--warna-bg); border-radius:999px; overflow:hidden;">
					<div style="height:100%; width:<?= min(100, $p['skor']) ?>%; background:<?= skor_warna($p['skor']) ?>; border-radius:999px;"></div>
				</div>
				<div class="teks-pudar teks-kecil" style="margin-top:4px;">Nilai aktual: <?= $p['aktual'] ?></div>
			</div>
		<?php endforeach; ?>

		<div style="margin-top:18px; padding-top:16px; border-top:1px solid var(--warna-garis);">
			<h4 style="font-size:13px; color:var(--warna-primer); margin-bottom:8px;">Catatan Analisis</h4>
			<p class="teks-pudar" style="font-size:13.5px; line-height:1.6;"><?= html_escape($rekomendasi['catatan_analisis']) ?></p>
		</div>
	</div>
</div>

<div class="kartu kartu-padding" style="margin-top:20px;">
	<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:12px;">Syarat Tumbuh Ideal Komoditas Ini</h3>
	<div class="baris-form">
		<div>
			<div class="teks-pudar teks-kecil">Suhu Ideal</div>
			<div style="font-weight:700;"><?= format_angka($rekomendasi['suhu_min_ideal'], 0) ?>&deg; - <?= format_angka($rekomendasi['suhu_max_ideal'], 0) ?>&deg;C</div>
		</div>
		<div>
			<div class="teks-pudar teks-kecil">Curah Hujan Ideal</div>
			<div style="font-weight:700;"><?= format_angka($rekomendasi['curah_hujan_min_ideal'], 0) ?> - <?= format_angka($rekomendasi['curah_hujan_max_ideal'], 0) ?> mm/bulan</div>
		</div>
		<div>
			<div class="teks-pudar teks-kecil">Kelembapan Ideal</div>
			<div style="font-weight:700;"><?= format_angka($rekomendasi['kelembapan_min_ideal'], 0) ?>% - <?= format_angka($rekomendasi['kelembapan_max_ideal'], 0) ?>%</div>
		</div>
	</div>

	<?php if (!empty($rekomendasi['tips_perawatan'])) : ?>
		<div style="margin-top:16px; padding-top:16px; border-top:1px solid var(--warna-garis);">
			<h4 style="font-size:13px; color:var(--warna-primer); margin-bottom:8px;">Tips Perawatan</h4>
			<p class="teks-pudar" style="font-size:13.5px; line-height:1.6;"><?= nl2br(html_escape($rekomendasi['tips_perawatan'])) ?></p>
		</div>
	<?php endif; ?>

	<div style="margin-top:18px;">
		<a href="<?= base_url('komoditas/detail/' . $rekomendasi['komoditas_id']) ?>" class="btn btn-garis btn-kecil">Lihat Detail Komoditas</a>
	</div>
</div>

<?php $this->load->view('templates/footer'); ?>
