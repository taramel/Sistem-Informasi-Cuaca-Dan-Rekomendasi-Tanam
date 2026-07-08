<?php $heading = 'Manajemen Pengguna'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Administrasi</span>
	<h2>Manajemen Pengguna</h2>
	<p>Kelola akun administrator dan petani pengguna sistem.</p>
</div>

<div class="toolbar">
	<form method="get" class="filter-bar">
		<input type="text" name="q" class="kontrol-form" placeholder="Cari nama, username, atau email..." value="<?= html_escape($filter['keyword']) ?>" style="width:240px;">
		<select name="role" class="kontrol-form" onchange="this.form.submit()" style="width:160px;">
			<option value="">Semua Role</option>
			<option value="admin" <?= $filter['role'] === 'admin' ? 'selected' : '' ?>>Administrator</option>
			<option value="petani" <?= $filter['role'] === 'petani' ? 'selected' : '' ?>>Petani</option>
		</select>
		<button type="submit" class="btn btn-garis btn-kecil">Cari</button>
	</form>
	<a href="<?= base_url('pengguna/tambah') ?>" class="btn btn-primer">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
		Tambah Pengguna
	</a>
</div>

<div class="kartu">
	<div class="tabel-wrap">
		<table class="tabel-data">
			<thead>
				<tr>
					<th>Nama</th>
					<th>Username</th>
					<th>Email</th>
					<th>Role</th>
					<th>Wilayah</th>
					<th>Status</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($daftar_pengguna)) : ?>
					<tr><td colspan="7"><div class="kosong"><h4>Tidak ada pengguna ditemukan</h4></div></td></tr>
				<?php endif; ?>
				<?php foreach ($daftar_pengguna as $u) : ?>
					<tr>
						<td><strong><?= html_escape($u['nama_lengkap']) ?></strong></td>
						<td><?= html_escape($u['username']) ?></td>
						<td><?= html_escape($u['email']) ?></td>
						<td><?= badge_role($u['role']) ?></td>
						<td><?= html_escape($u['nama_wilayah'] ?: '-') ?></td>
						<td><span class="status-titik <?= $u['status'] === 'aktif' ? 'status-aktif' : 'status-nonaktif' ?>"><?= ucfirst($u['status']) ?></span></td>
						<td>
							<div class="aksi-tabel">
								<a href="<?= base_url('pengguna/edit/' . $u['id']) ?>" class="btn btn-garis btn-icon-only" title="Edit">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
								</a>
								<?php if ($u['id'] != $this->session->userdata('user_id')) : ?>
									<a href="<?= base_url('pengguna/hapus/' . $u['id']) ?>" class="btn btn-bahaya btn-icon-only" title="Hapus" data-confirm="Hapus pengguna <?= html_escape($u['nama_lengkap']) ?>?">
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
