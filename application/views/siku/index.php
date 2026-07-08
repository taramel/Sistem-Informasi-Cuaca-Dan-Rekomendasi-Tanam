<?php $heading = 'Asisten AI'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">AI-Powered Assistant</span>
	<h2>SIKU &mdash; Asisten AI SICUAT</h2>
	<p>Tanyakan seputar cuaca, rekomendasi tanam, pengelolaan lahan, atau komoditas pertanian. Dijawab secara otomatis oleh AI berbasis LLM7.</p>
</div>

<div style="display: grid; grid-template-columns: 1fr 360px; gap: 22px; align-items: start;">

	<div>
		<?php if (!empty($error)) : ?>
			<div class="alert alert-error">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
				<span><?= html_escape($error) ?></span>
			</div>
		<?php endif; ?>

		<?php if (!empty($jawaban)) : ?>
			<div class="kartu" style="margin-bottom: 20px;">
				<div class="kartu-header">
					<div>
						<h3>Jawaban SIKU</h3>
						<p>Berdasarkan pertanyaan: &ldquo;<?= html_escape(mb_strimwidth($pertanyaan, 0, 80, '...')) ?>&rdquo;</p>
					</div>
					<span class="teks-pudar teks-kecil"><?= date('d/m/Y H:i') ?></span>
				</div>
				<div class="kartu-padding">
					<div style="font-size: 14.5px; line-height: 1.8; color: var(--warna-teks); white-space: pre-wrap;"><?= html_escape($jawaban) ?></div>
				</div>
			</div>
		<?php endif; ?>

		<div class="kartu">
			<div class="kartu-header">
				<div>
					<h3>Ajukan Pertanyaan</h3>
					<p>Tulis pertanyaan seputar cuaca, pertanian, atau penggunaan sistem SICUAT</p>
				</div>
			</div>
			<div class="kartu-padding">
				<form action="<?= base_url('siku') ?>" method="post" id="formSiku">
					<?= csrf_field() ?>
					<div class="grup-form">
						<label for="pertanyaan">Pertanyaan</label>
						<textarea id="pertanyaan" name="pertanyaan" class="kontrol-form" rows="5"
							placeholder="Contoh: Kapan waktu terbaik menanam padi saat musim hujan? Atau: Apa rekomendasi komoditas untuk suhu 32 derajat dengan kelembapan tinggi?"
							required><?= html_escape($pertanyaan) ?></textarea>
					</div>
					<div class="flex-gap-8">
						<button type="submit" class="btn btn-primer" id="btnKirim">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
							Kirim Pertanyaan
						</button>
						<?php if (!empty($pertanyaan)) : ?>
							<a href="<?= base_url('siku') ?>" class="btn btn-garis btn-kecil">Reset</a>
						<?php endif; ?>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div>
		<div class="kartu kartu-padding" style="margin-bottom: 16px; background: var(--warna-primer); border: none; color: #fff;">
			<div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: rgba(255,255,255,0.6); margin-bottom: 12px;">Tentang SIKU</div>
			<p style="font-size: 13.5px; line-height: 1.65; color: rgba(255,255,255,0.88); margin: 0;">
				SIKU (<strong>SI</strong>CUAT <strong>K</strong>ecerdasan Buat<strong>U</strong>an) adalah asisten AI yang memahami konteks pertanian dan cuaca wilayah Sambas, Kalimantan Barat. Ditenagai oleh LLM7 API dengan format OpenAI-compatible.
			</p>
		</div>

		<div class="kartu kartu-padding" style="margin-bottom: 16px;">
			<div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--warna-primer); margin-bottom: 12px;">Contoh Pertanyaan</div>
			<div style="display: flex; flex-direction: column; gap: 8px;">
				<?php
				$contoh = array(
					'Kapan waktu terbaik menanam padi saat musim hujan?',
					'Komoditas apa yang cocok untuk suhu 30 derajat dengan curah hujan 25mm?',
					'Bagaimana cara mencegah busuk akar saat curah hujan tinggi?',
					'Apa fungsi menu Peta Intelijen Cuaca di SICUAT?',
					'Jelaskan cara membaca skor kelayakan tanam.',
				);
				foreach ($contoh as $c) : ?>
					<button type="button"
						onclick="document.getElementById('pertanyaan').value = this.getAttribute('data-teks'); document.getElementById('pertanyaan').focus();"
						data-teks="<?= html_escape($c) ?>"
						style="text-align:left; background:var(--warna-bg); border:1px solid var(--warna-garis); border-radius:var(--radius-kecil); padding:10px 12px; font-size:12.5px; color:var(--warna-teks); cursor:pointer; line-height:1.5; font-family:var(--font-body);"
						onmouseover="this.style.background='var(--warna-primer-pudar)'"
						onmouseout="this.style.background='var(--warna-bg)'">
						<?= html_escape($c) ?>
					</button>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="kartu kartu-padding" style="background: var(--warna-bg);">
			<div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--warna-teks-pudar); margin-bottom: 10px;">Informasi Teknis</div>
			<table style="width: 100%; font-size: 12px; border-collapse: collapse;">
				<tr><td style="padding:4px 0; color:var(--warna-teks-pudar);">Provider</td><td style="text-align:right; font-weight:600;">LLM7 (llm7.io)</td></tr>
				<tr><td style="padding:4px 0; color:var(--warna-teks-pudar);">Endpoint</td><td style="text-align:right; font-family:var(--font-mono); font-size:11px;">/v1/chat/completions</td></tr>
				<tr><td style="padding:4px 0; color:var(--warna-teks-pudar);">Format</td><td style="text-align:right; font-weight:600;">OpenAI-compatible</td></tr>
				<tr><td style="padding:4px 0; color:var(--warna-teks-pudar);">HTTP Client</td><td style="text-align:right; font-weight:600;">cURL</td></tr>
			</table>
		</div>
	</div>

</div>

<script>
document.getElementById('formSiku').addEventListener('submit', function () {
	var btn = document.getElementById('btnKirim');
	btn.disabled = true;
	btn.innerHTML = 'Memproses...';
});
</script>

<?php $this->load->view('templates/footer'); ?>
