<?php $heading = 'Log Aktivitas'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Audit Trail</span>
	<h2>Log Aktivitas Sistem</h2>
	<p>Riwayat aktivitas seluruh pengguna SICUAT untuk keperluan audit dan pengawasan.</p>
</div>

<div class="grid-statistik">
	<div class="kartu-statistik">
		<div class="ikon-statistik" style="background:var(--warna-primer-pudar); color:var(--warna-primer);">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/></svg>
		</div>
		<div class="statistik-isi">
			<div class="statistik-label">Total Aktivitas Tercatat</div>
			<div class="statistik-nilai"><?= $total_log ?></div>
		</div>
	</div>
	<div class="kartu-statistik">
		<div class="ikon-statistik" style="background:var(--warna-aksen-pudar); color:#8A5A14;">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
		</div>
		<div class="statistik-isi">
			<div class="statistik-label">Aktivitas Hari Ini</div>
			<div class="statistik-nilai"><?= $log_hari_ini ?></div>
		</div>
	</div>
</div>

<div class="toolbar">
	<form method="get" class="filter-bar">
		<select name="modul" class="kontrol-form" style="width:170px;" onchange="this.form.submit()">
			<option value="">Semua Modul</option>
			<?php foreach ($daftar_modul as $m) : ?>
				<option value="<?= html_escape($m) ?>" <?= $filter['modul'] === $m ? 'selected' : '' ?>><?= html_escape(ucfirst($m)) ?></option>
			<?php endforeach; ?>
		</select>
		<select name="user_id" class="kontrol-form" style="width:200px;" onchange="this.form.submit()">
			<option value="">Semua Pengguna</option>
			<?php foreach ($daftar_pengguna as $u) : ?>
				<option value="<?= $u['id'] ?>" <?= $filter['user_id'] == $u['id'] ? 'selected' : '' ?>><?= html_escape($u['nama_lengkap']) ?></option>
			<?php endforeach; ?>
		</select>
		<input type="date" name="tanggal_mulai" class="kontrol-form" value="<?= html_escape($filter['tanggal_mulai']) ?>" style="width:150px;">
		<input type="date" name="tanggal_akhir" class="kontrol-form" value="<?= html_escape($filter['tanggal_akhir']) ?>" style="width:150px;">
		<button type="submit" class="btn btn-garis btn-kecil">Terapkan</button>
	</form>
</div>

<div class="kartu">
	<div class="tabel-wrap">
		<table class="tabel-data">
			<thead>
				<tr>
					<th>Waktu</th>
					<th>Pengguna</th>
					<th>Role</th>
					<th>Aktivitas</th>
					<th>Modul</th>
					<th>IP Address</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($daftar_log)) : ?>
					<tr><td colspan="6"><div class="kosong"><h4>Belum ada log tercatat</h4><p>Aktivitas pengguna akan muncul di sini secara otomatis.</p></div></td></tr>
				<?php endif; ?>
				<?php foreach ($daftar_log as $log) : ?>
					<tr>
						<td class="tabel-angka teks-kecil"><?= date('d/m/Y H:i', strtotime($log['created_at'])) ?></td>
						<td><?= html_escape($log['nama_lengkap'] ?: 'Sistem') ?></td>
						<td><?= $log['role'] ? badge_role($log['role']) : '-' ?></td>
						<td><?= html_escape($log['aktivitas']) ?></td>
						<td><span class="chip-filter" style="cursor:default;"><?= html_escape($log['modul'] ?: '-') ?></span></td>
						<td class="teks-pudar teks-kecil"><?= html_escape($log['ip_address']) ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>

<p class="teks-pudar teks-kecil" style="margin-top:14px;">Menampilkan maksimum 150 catatan terbaru sesuai filter. Gunakan filter tanggal untuk menelusuri riwayat yang lebih lama.</p>

<?php $this->load->view('templates/footer'); ?>
