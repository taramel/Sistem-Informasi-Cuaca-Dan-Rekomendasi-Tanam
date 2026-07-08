<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekomendasi extends Petani_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Rekomendasi_model');
		$this->load->model('Wilayah_model');
		$this->load->model('Cuaca_model');
		$this->load->model('Komoditas_model');
		$this->load->library('Rekomendasi_engine');
	}

	public function index()
	{
		$data['title'] = 'Rekomendasi Tanam - SICUAT';

		$wilayah_id = $this->input->get('wilayah_id') ?: $this->current_user['wilayah_id'];
		$tanggal = $this->input->get('tanggal') ?: date('Y-m-d');

		$data['wilayah_id'] = $wilayah_id;
		$data['tanggal'] = $tanggal;
		$data['daftar_wilayah'] = $this->Wilayah_model->get_for_dropdown();

		$data['cuaca'] = $wilayah_id ? $this->Cuaca_model->get_by_wilayah_tanggal($wilayah_id, $tanggal) : null;
		$data['daftar_rekomendasi'] = array();

		if ($wilayah_id && $data['cuaca']) {
			$data['daftar_rekomendasi'] = $this->Rekomendasi_model->get_terbaik_by_wilayah_tanggal($wilayah_id, $tanggal, 20);
		}

		$this->load->view('rekomendasi/index', $data);
	}

	public function detail($id)
	{
		$rekomendasi = $this->Rekomendasi_model->get_by_id($id);

		if (!$rekomendasi) {
			show_404();
			return;
		}

		$data['title'] = 'Detail Rekomendasi - SICUAT';
		$data['rekomendasi'] = $rekomendasi;

		$this->load->view('rekomendasi/detail', $data);
	}

	public function simulasi()
	{
		$this->require_role(array('admin'));

		$data['title'] = 'Simulasi Rekomendasi Tanam - SICUAT';
		$data['daftar_komoditas'] = $this->Komoditas_model->get_aktif();
		$data['hasil'] = null;

		if ($this->input->post('proses_simulasi')) {
			$cuaca_simulasi = array(
				'suhu_rata'   => (float) $this->input->post('suhu_rata', true),
				'curah_hujan' => (float) $this->input->post('curah_hujan', true),
				'kelembapan'  => (float) $this->input->post('kelembapan', true),
			);

			$data['cuaca_simulasi'] = $cuaca_simulasi;
			$data['hasil'] = $this->rekomendasi_engine->rekomendasikan($cuaca_simulasi, $data['daftar_komoditas']);
		}

		$this->load->view('rekomendasi/simulasi', $data);
	}
}
