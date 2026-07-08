<?php $heading = 'Tambah Pengguna'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Administrasi</span>
	<h2>Tambah Pengguna Baru</h2>
</div>

<div class="kartu kartu-padding" style="max-width:720px;">
	<form action="<?= base_url('pengguna/simpan') ?>" method="post">
		<?= csrf_field() ?>

		<div class="grup-form">
			<label for="nama_lengkap">Nama Lengkap</label>
			<input type="text" id="nama_lengkap" name="nama_lengkap" class="kontrol-form" required>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="username">Username</label>
				<input type="text" id="username" name="username" class="kontrol-form" required>
			</div>
			<div class="grup-form">
				<label for="email">Email</label>
				<input type="email" id="email" name="email" class="kontrol-form" required>
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="password">Password</label>
				<input type="password" id="password" name="password" class="kontrol-form" placeholder="minimal 6 karakter" required>
			</div>
			<div class="grup-form">
				<label for="role">Role</label>
				<select id="role" name="role" class="kontrol-form" required>
					<option value="petani">Petani</option>
					<option value="admin">Administrator</option>
				</select>
			</div>
		</div>

		<div class="baris-form">
			<div class="grup-form">
				<label for="wilayah_id">Wilayah <span class="opsional">(opsional)</span></label>
				<select id="wilayah_id" name="wilayah_id" class="kontrol-form">
					<option value="">Tidak ada</option>
					<?php foreach ($daftar_wilayah as $id => $nama) : ?>
						<option value="<?= $id ?>"><?= html_escape($nama) ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="grup-form">
				<label for="no_telepon">No. Telepon <span class="opsional">(opsional)</span></label>
				<input type="text" id="no_telepon" name="no_telepon" class="kontrol-form">
			</div>
		</div>

		<div class="flex-gap-8">
			<button type="submit" class="btn btn-primer">Simpan Pengguna</button>
			<a href="<?= base_url('pengguna') ?>" class="btn btn-garis">Batal</a>
		</div>
	</form>
</div>

<?php $this->load->view('templates/footer'); ?>
