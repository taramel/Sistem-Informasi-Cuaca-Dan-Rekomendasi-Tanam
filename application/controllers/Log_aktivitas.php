<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Log_aktivitas extends Admin_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Activity_log_model');
		$this->load->model('User_model');
	}

	public function index()
	{
		$data['title'] = 'Log Aktivitas - SICUAT';

		$filter = array(
			'modul'         => $this->input->get('modul'),
			'user_id'       => $this->input->get('user_id'),
			'tanggal_mulai' => $this->input->get('tanggal_mulai'),
			'tanggal_akhir' => $this->input->get('tanggal_akhir'),
			'limit'         => 150,
		);

		$data['filter'] = $filter;
		$data['daftar_log'] = $this->Activity_log_model->get_all($filter);
		$data['daftar_modul'] = $this->Activity_log_model->get_daftar_modul();
		$data['daftar_pengguna'] = $this->User_model->get_all();
		$data['total_log'] = $this->Activity_log_model->count_all();
		$data['log_hari_ini'] = $this->Activity_log_model->count_hari_ini();

		$this->load->view('log_aktivitas/index', $data);
	}
}
