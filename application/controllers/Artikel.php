<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel extends Petani_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Artikel_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['title'] = 'Artikel Edukasi - SICUAT';

		$filter = array('kategori' => $this->input->get('kategori'), 'keyword' => $this->input->get('q'));

		if ($this->current_user['role'] === 'petani') {
			$filter['status'] = 'terbit';
		}

		$data['filter'] = $filter;
		$data['daftar_artikel'] = $this->Artikel_model->get_all($filter);

		$this->load->view('artikel/index', $data);
	}

	public function baca($slug)
	{
		$artikel = $this->Artikel_model->get_by_slug($slug);

		if (!$artikel) {
			show_404();
			return;
		}

		if ($artikel['status'] !== 'terbit' && $this->current_user['role'] === 'petani') {
			show_404();
			return;
		}

		$this->Artikel_model->tambah_dilihat($artikel['id']);

		$data['title'] = $artikel['judul'] . ' - SICUAT';
		$data['artikel'] = $artikel;

		$this->load->view('artikel/baca', $data);
	}

	public function tambah()
	{
		$this->require_role(array('admin'));

		$data['title'] = 'Tulis Artikel - SICUAT';
		$this->load->view('artikel/tambah', $data);
	}

	public function simpan()
	{
		$this->require_role(array('admin'));

		$this->form_validation->set_rules('judul', 'Judul', 'required|trim|max_length[200]');
		$this->form_validation->set_rules('kategori', 'Kategori', 'required');
		$this->form_validation->set_rules('konten', 'Konten', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('artikel/tambah');
			return;
		}

		$judul = $this->input->post('judul', true);
		$slug = slugify($judul);

		$counter = 1;
		$slug_asli = $slug;
		while ($this->Artikel_model->slug_exists($slug)) {
			$slug = $slug_asli . '-' . $counter;
			$counter++;
		}

		$data = array(
			'judul'        => $judul,
			'slug'         => $slug,
			'kategori'     => $this->input->post('kategori', true),
			'ringkasan'    => $this->input->post('ringkasan', true),
			'konten'       => $this->input->post('konten', false),
			'penulis_id'   => $this->current_user['id'],
			'status'       => $this->input->post('status', true) ?: 'draft',
			'created_at'   => date('Y-m-d H:i:s'),
		);

		$this->Artikel_model->create($data);
		$this->log_activity('Menulis artikel: ' . $judul, 'artikel');

		$this->session->set_flashdata('success', 'Artikel berhasil disimpan.');
		redirect('artikel');
	}

	public function edit($id)
	{
		$this->require_role(array('admin'));

		$artikel = $this->Artikel_model->get_by_id($id);

		if (!$artikel) {
			show_404();
			return;
		}

		$data['title'] = 'Edit Artikel - SICUAT';
		$data['artikel'] = $artikel;

		$this->load->view('artikel/edit', $data);
	}

	public function update($id)
	{
		$this->require_role(array('admin'));

		$artikel = $this->Artikel_model->get_by_id($id);

		if (!$artikel) {
			show_404();
			return;
		}

		$this->form_validation->set_rules('judul', 'Judul', 'required|trim|max_length[200]');
		$this->form_validation->set_rules('konten', 'Konten', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('artikel/edit/' . $id);
			return;
		}

		$data = array(
			'judul'     => $this->input->post('judul', true),
			'kategori'  => $this->input->post('kategori', true),
			'ringkasan' => $this->input->post('ringkasan', true),
			'konten'    => $this->input->post('konten', false),
			'status'    => $this->input->post('status', true) ?: 'draft',
		);

		$this->Artikel_model->update($id, $data);
		$this->log_activity('Mengubah artikel: ' . $data['judul'], 'artikel');

		$this->session->set_flashdata('success', 'Artikel berhasil diperbarui.');
		redirect('artikel');
	}

	public function hapus($id)
	{
		$this->require_role(array('admin'));

		$artikel = $this->Artikel_model->get_by_id($id);

		if (!$artikel) {
			show_404();
			return;
		}

		$this->Artikel_model->delete($id);
		$this->log_activity('Menghapus artikel: ' . $artikel['judul'], 'artikel');

		$this->session->set_flashdata('success', 'Artikel berhasil dihapus.');
		redirect('artikel');
	}
}
