<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siku extends Petani_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->library('Siku_agent');
	}

	public function index()
	{
		$data['title']      = 'Asisten AI SICUAT - SIKU';
		$data['pertanyaan'] = '';
		$data['jawaban']    = '';
		$data['error']      = '';

		if ($this->input->post('pertanyaan')) {
			$pertanyaan = trim($this->input->post('pertanyaan', true));

			if (empty($pertanyaan)) {
				$data['error'] = 'Pertanyaan tidak boleh kosong.';
			} else {
				$data['pertanyaan'] = $pertanyaan;
				$data['jawaban']    = $this->siku_agent->get_response($pertanyaan);
			}
		}

		$this->load->view('siku/index', $data);
	}
}
