<?php $heading = 'Grafik Tren Cuaca'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Analisis Visual</span>
	<h2>Grafik Tren Cuaca</h2>
	<p>Visualisasi perubahan suhu, kelembapan, dan curah hujan 30 hari terakhir per wilayah.</p>
</div>

<div class="toolbar">
	<form method="get" class="filter-bar">
		<select name="wilayah_id" class="kontrol-form" style="width:240px;" onchange="this.form.submit()">
			<?php foreach ($daftar_wilayah as $id => $nama) : ?>
				<option value="<?= $id ?>" <?= $wilayah_id == $id ? 'selected' : '' ?>><?= html_escape($nama) ?></option>
			<?php endforeach; ?>
		</select>
	</form>
</div>

<?php if (empty($data_grafik)) : ?>
	<div class="kartu kartu-padding kosong">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"/></svg>
		<h4>Belum ada data untuk wilayah ini</h4>
		<p>Tambahkan data cuaca terlebih dahulu untuk melihat grafik tren.</p>
		<a href="<?= base_url('cuaca/tambah') ?>" class="btn btn-primer btn-kecil">Input Data Cuaca</a>
	</div>
<?php else : ?>

	<div class="kartu kartu-padding" style="margin-bottom:18px;">
		<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:14px;">Tren Suhu (&deg;C)</h3>
		<canvas id="grafikSuhu" height="90"></canvas>
	</div>

	<div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
		<div class="kartu kartu-padding">
			<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:14px;">Tren Kelembapan (%)</h3>
			<canvas id="grafikKelembapan" height="110"></canvas>
		</div>
		<div class="kartu kartu-padding">
			<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:14px;">Curah Hujan Harian (mm)</h3>
			<canvas id="grafikHujan" height="110"></canvas>
		</div>
	</div>

	<?php
		$label_tanggal = array();
		$suhu_min = array(); $suhu_max = array(); $suhu_rata = array();
		$kelembapan = array(); $curah_hujan = array();

		foreach ($data_grafik as $d) {
			$label_tanggal[] = date('d/m', strtotime($d['tanggal']));
			$suhu_min[] = $d['suhu_min'];
			$suhu_max[] = $d['suhu_max'];
			$suhu_rata[] = $d['suhu_rata'];
			$kelembapan[] = $d['kelembapan'];
			$curah_hujan[] = $d['curah_hujan'];
		}
	?>

	<?php
		$extra_js = '
		<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
		<script>
		function initGrafikCuaca() {
			var labelTanggal = ' . json_encode($label_tanggal) . ';
			var suhuMin = ' . json_encode($suhu_min) . ';
			var suhuMax = ' . json_encode($suhu_max) . ';
			var suhuRata = ' . json_encode($suhu_rata) . ';
			var kelembapan = ' . json_encode($kelembapan) . ';
			var curahHujan = ' . json_encode($curah_hujan) . ';

			var fontFamily = "Inter, sans-serif";

			new Chart(document.getElementById("grafikSuhu"), {
				type: "line",
				data: {
					labels: labelTanggal,
					datasets: [
						{ label: "Suhu Max", data: suhuMax, borderColor: "#E8A33D", backgroundColor: "rgba(232,163,61,0.08)", tension: 0.35, pointRadius: 2 },
						{ label: "Suhu Rata-rata", data: suhuRata, borderColor: "#0F3D2E", backgroundColor: "rgba(15,61,46,0.08)", tension: 0.35, pointRadius: 2, borderWidth: 2.5 },
						{ label: "Suhu Min", data: suhuMin, borderColor: "#4F8A5B", backgroundColor: "rgba(79,138,91,0.08)", tension: 0.35, pointRadius: 2 }
					]
				},
				options: {
					responsive: true,
					interaction: { mode: "index", intersect: false },
					plugins: { legend: { position: "bottom", labels: { font: { family: fontFamily, size: 11.5 } } } },
					scales: {
						y: { ticks: { font: { family: fontFamily } } },
						x: { ticks: { font: { family: fontFamily } } }
					}
				}
			});

			new Chart(document.getElementById("grafikKelembapan"), {
				type: "line",
				data: {
					labels: labelTanggal,
					datasets: [{ label: "Kelembapan (%)", data: kelembapan, borderColor: "#1B6B45", backgroundColor: "rgba(27,107,69,0.12)", fill: true, tension: 0.35, pointRadius: 2 }]
				},
				options: {
					responsive: true,
					plugins: { legend: { display: false } },
					scales: { y: { ticks: { font: { family: fontFamily } } }, x: { ticks: { font: { family: fontFamily } } } }
				}
			});

			new Chart(document.getElementById("grafikHujan"), {
				type: "bar",
				data: {
					labels: labelTanggal,
					datasets: [{ label: "Curah Hujan (mm)", data: curahHujan, backgroundColor: "#8AB7C4", borderRadius: 4 }]
				},
				options: {
					responsive: true,
					plugins: { legend: { display: false } },
					scales: { y: { ticks: { font: { family: fontFamily } } }, x: { ticks: { font: { family: fontFamily } } } }
				}
			});
		}
		</script>
		';
	?>

<?php endif; ?>

<?php $this->load->view('templates/footer', array('extra_js' => isset($extra_js) ? $extra_js : '')); ?>
