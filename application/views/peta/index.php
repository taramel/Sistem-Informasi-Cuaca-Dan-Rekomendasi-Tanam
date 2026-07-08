<?php $heading = 'Peta Intelijen Cuaca'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Weather Intelligence Map</span>
	<h2>Peta Intelijen Cuaca &amp; Kelayakan Tanam</h2>
	<p>Visualisasi spasial kondisi cuaca aktual dan skor kelayakan tanam di seluruh wilayah cakupan SICUAT.</p>
</div>

<div class="peta-toolbar">
	<div class="peta-filter-group">
		<label class="peta-filter-label">Filter Wilayah</label>
		<select id="filterWilayah" class="kontrol-form kontrol-form-kecil">
			<option value="">Semua Wilayah</option>
		</select>
	</div>
	<div class="peta-filter-group">
		<label class="peta-filter-label">Filter Komoditas</label>
		<select id="filterKomoditas" class="kontrol-form kontrol-form-kecil">
			<option value="">Semua Komoditas</option>
			<?php foreach ($daftar_komoditas as $k) : ?>
				<option value="<?= html_escape($k['nama_komoditas']) ?>"><?= html_escape($k['nama_komoditas']) ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="peta-filter-group">
		<label class="peta-filter-label">Mode Tampilan</label>
		<div class="peta-toggle-group">
			<button type="button" class="peta-toggle aktif" data-mode="marker">Marker Cuaca</button>
			<button type="button" class="peta-toggle" data-mode="heatmap-hujan">Heatmap Hujan</button>
			<button type="button" class="peta-toggle" data-mode="heatmap-skor">Heatmap Kelayakan</button>
		</div>
	</div>
	<button type="button" id="btnRefreshPeta" class="btn btn-garis btn-kecil" style="margin-left:auto;">
		<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10"/><path d="M20.49 15a9 9 0 0 1-14.85 3.36L1 14"/></svg>
		Muat Ulang
	</button>
</div>

<div class="peta-shell">
	<div id="petaIntelijen" class="peta-kanvas"></div>

	<div class="peta-legend">
		<div class="peta-legend-judul">Kondisi Cuaca</div>
		<div class="peta-legend-item"><span class="peta-legend-dot peta-legend-cerah"></span> Cerah</div>
		<div class="peta-legend-item"><span class="peta-legend-dot peta-legend-cerah_berawan"></span> Cerah Berawan</div>
		<div class="peta-legend-item"><span class="peta-legend-dot peta-legend-berawan"></span> Berawan</div>
		<div class="peta-legend-item"><span class="peta-legend-dot peta-legend-hujan"></span> Hujan</div>
		<div class="peta-legend-item"><span class="peta-legend-dot peta-legend-badai"></span> Badai</div>
		<div class="peta-legend-item"><span class="peta-legend-dot peta-legend-kosong"></span> Belum Ada Data</div>
	</div>

	<div id="petaLoadingOverlay" class="peta-loading-overlay">
		<div class="peta-loading-spinner"></div>
		<div class="peta-loading-teks">Memuat data cuaca wilayah...</div>
	</div>
</div>

<div class="grid-statistik" id="petaStatistikRingkasan" style="margin-top:20px;">
	<div class="kartu-statistik">
		<div class="ikon-statistik" style="background:var(--warna-primer-pudar); color:var(--warna-primer);">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 1 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
		</div>
		<div class="statistik-isi">
			<div class="statistik-label">Wilayah Termonitor</div>
			<div class="statistik-nilai" id="statWilayahTotal">-</div>
		</div>
	</div>
	<div class="kartu-statistik">
		<div class="ikon-statistik" style="background:#DCEFE3; color:var(--warna-primer);">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c4-1 7-5 7-10V5l-7-3-7 3v7c0 5 3 9 7 10z"/></svg>
		</div>
		<div class="statistik-isi">
			<div class="statistik-label">Rata-rata Skor Kelayakan</div>
			<div class="statistik-nilai" id="statSkorRata">-</div>
		</div>
	</div>
	<div class="kartu-statistik">
		<div class="ikon-statistik" style="background:var(--warna-aksen-pudar); color:#8A5A14;">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19a4.5 4.5 0 0 0 0-9 6 6 0 0 0-11.4-2A5 5 0 0 0 5.5 19h12z"/></svg>
		</div>
		<div class="statistik-isi">
			<div class="statistik-label">Suhu Rata-rata Wilayah</div>
			<div class="statistik-nilai" id="statSuhuRata">-</div>
		</div>
	</div>
	<div class="kartu-statistik">
		<div class="ikon-statistik" style="background:#FBE3D2; color:var(--warna-bahaya-tinggi);">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
		</div>
		<div class="statistik-isi">
			<div class="statistik-label">Wilayah Tanpa Data</div>
			<div class="statistik-nilai" id="statTanpaData">-</div>
		</div>
	</div>
</div>

<?php
$extra_js = '
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.Default.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/leaflet.markercluster.js"></script>
<script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>
<script src="' . base_url('assets/js/peta-intelijen.js') . '"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
	initPetaIntelijen({
		endpointData: "' . base_url('peta/data_wilayah') . '",
		titikTengah: [0.95, 109.3],
		zoomAwal: 9
	});
});
</script>
';
?>

<?php $this->load->view('templates/footer', array('extra_js' => $extra_js)); ?>
