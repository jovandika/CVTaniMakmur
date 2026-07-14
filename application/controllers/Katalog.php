<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog extends CI_Controller {

	public function index()
	{
		// Jika pengguna sudah login, langsung arahkan ke katalog dashboard
		if($this->session->userdata('is_logged_in')) {
			if($this->session->userdata('peran') == 'admin') {
				redirect('admin');
			} else {
				redirect('dashboard');
			}
		}

		$data['title'] = 'Katalog Produk';
		
		// Muat model produk dan ambil semua data produk dari database
		$this->load->model('Produk_model');
		$data['produk'] = $this->Produk_model->get_all_produk();
		
		$this->load->view('layout/header', $data);
		$this->load->view('public/katalog', $data);
		$this->load->view('layout/footer');
	}
}
