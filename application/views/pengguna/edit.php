<?php $heading = 'Edit Pengguna'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Administrasi</span>
	<h2>Edit Pengguna: <?= html_escape($pengguna['nama_lengkap']) ?></h2>
</div>

<div class="kartu kartu-padding" style="max-width:720px;">
	<form action="<?= base_url('pengguna/update/' . $pengguna['id']) ?>" method="post">
		<?= csrf_field() ?>

		<div class="grup-form">
			<label for="nama_lengkap">Nama Lengkap</label>
			<input type="text" id="nama_lengkap" name="nama_lengkap" class="kontrol-form" required value="<?= html_escape($pengguna['nama_lengkap']) ?>">
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label>Username</label>
				<input type="text" class="kontrol-form" value="<?= html_escape($pengguna['username']) ?>" disabled>
				<p class="bantuan-form">Username tidak dapat diubah.</p>
			</div>
			<div class="grup-form">
				<label for="email">Email</label>
				<input type="email" id="email" name="email" class="kontrol-form" required value="<?= html_escape($pengguna['email']) ?>">
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="password">Password Baru <span class="opsional">(opsional, kosongkan jika tidak diubah)</span></label>
				<input type="password" id="password" name="password" class="kontrol-form" placeholder="minimal 6 karakter">
			</div>
			<div class="grup-form">
				<label for="role">Role</label>
				<select id="role" name="role" class="kontrol-form" required>
					<option value="petani" <?= $pengguna['role'] === 'petani' ? 'selected' : '' ?>>Petani</option>
					<option value="admin" <?= $pengguna['role'] === 'admin' ? 'selected' : '' ?>>Administrator</option>
				</select>
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="wilayah_id">Wilayah</label>
				<select id="wilayah_id" name="wilayah_id" class="kontrol-form">
					<option value="">Tidak ada</option>
					<?php foreach ($daftar_wilayah as $id => $nama) : ?>
						<option value="<?= $id ?>" <?= $pengguna['wilayah_id'] == $id ? 'selected' : '' ?>><?= html_escape($nama) ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="grup-form">
				<label for="no_telepon">No. Telepon</label>
				<input type="text" id="no_telepon" name="no_telepon" class="kontrol-form" value="<?= html_escape($pengguna['no_telepon']) ?>">
			</div>
		</div>

		<div class="grup-form">
			<label for="status">Status Akun</label>
			<select id="status" name="status" class="kontrol-form">
				<option value="aktif" <?= $pengguna['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
				<option value="nonaktif" <?= $pengguna['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
			</select>
		</div>

		<div class="flex-gap-8">
			<button type="submit" class="btn btn-primer">Simpan Perubahan</button>
			<a href="<?= base_url('pengguna') ?>" class="btn btn-garis">Batal</a>
		</div>
	</form>
</div>

<?php $this->load->view('templates/footer'); ?>
