<?php $heading = 'Simulasi Rekomendasi'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Perangkat Analisis</span>
	<h2>Simulasi Rekomendasi Tanam</h2>
	<p>Masukkan skenario cuaca hipotetis untuk melihat komoditas mana yang paling sesuai, tanpa menyimpan data ke sistem.</p>
</div>

<div style="display:grid; grid-template-columns: 340px 1fr; gap:20px; align-items:start;">

	<div class="kartu kartu-padding">
		<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:14px;">Parameter Cuaca</h3>
		<form method="post">
			<?= csrf_field() ?>
			<input type="hidden" name="proses_simulasi" value="1">

			<div class="grup-form">
				<label for="suhu_rata">Suhu Rata-rata (&deg;C)</label>
				<input type="number" step="0.1" id="suhu_rata" name="suhu_rata" class="kontrol-form" required value="<?= isset($cuaca_simulasi) ? $cuaca_simulasi['suhu_rata'] : '28' ?>">
			</div>

			<div class="grup-form">
				<label for="curah_hujan">Curah Hujan Harian (mm)</label>
				<input type="number" step="0.1" id="curah_hujan" name="curah_hujan" class="kontrol-form" required value="<?= isset($cuaca_simulasi) ? $cuaca_simulasi['curah_hujan'] : '10' ?>">
				<p class="bantuan-form">Akan dikonversi menjadi estimasi bulanan (x30) oleh engine.</p>
			</div>

			<div class="grup-form">
				<label for="kelembapan">Kelembapan (%)</label>
				<input type="number" step="0.1" id="kelembapan" name="kelembapan" class="kontrol-form" required value="<?= isset($cuaca_simulasi) ? $cuaca_simulasi['kelembapan'] : '75' ?>">
			</div>

			<button type="submit" class="btn btn-primer btn-blok">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
				Jalankan Simulasi
			</button>
		</form>
	</div>

	<div>
		<?php if ($hasil === null) : ?>
			<div class="kartu kartu-padding kosong">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
				<h4>Belum ada simulasi dijalankan</h4>
				<p>Isi parameter di sebelah kiri dan klik "Jalankan Simulasi".</p>
			</div>
		<?php else : ?>
			<div class="kartu">
				<div class="kartu-header">
					<div>
						<h3>Hasil Simulasi</h3>
						<p><?= count($hasil) ?> komoditas dianalisis, diurutkan dari skor tertinggi</p>
					</div>
				</div>
				<div class="kartu-padding">
					<div class="grid-komoditas">
						<?php foreach ($hasil as $h) : ?>
							<div class="kartu-komoditas">
								<div class="gauge-kelopak" data-skor="<?= $h['skor_total'] ?>">
									<svg viewBox="0 0 84 84">
										<circle class="gauge-kelopak-track" cx="42" cy="42" r="34"/>
										<circle class="gauge-kelopak-nilai" cx="42" cy="42" r="34"/>
									</svg>
									<div class="gauge-kelopak-teks">
										<strong><?= round($h['skor_total']) ?></strong>
										<span>skor</span>
									</div>
								</div>
								<div class="komoditas-info">
									<div class="komoditas-nama"><?= html_escape($h['nama_komoditas']) ?></div>
									<?= badge_kesesuaian($h['kategori_kesesuaian']) ?>
									<p class="komoditas-catatan"><?= html_escape($h['catatan_analisis']) ?></p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php $this->load->view('templates/footer'); ?>
