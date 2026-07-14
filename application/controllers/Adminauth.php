<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Adminauth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library('form_validation');
        $this->load->library('session');
    }

    public function login() {
        // Jika sudah login sebagai admin, redirect ke dashboard admin
        if($this->session->userdata('admin_logged_in') && $this->session->userdata('admin_peran') == 'admin') {
            redirect('admin');
        }

        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Admin Login';
            $this->load->view('layout/header_admin', $data);
            $this->load->view('admin/auth/login');
        } else {
            // Proses Masuk (Login)
            $email = $this->input->post('email');
            $password = $this->input->post('password');

            $user = $this->Auth_model->login($email, $password);

            if($user) {
                if($user->is_active == 1 && $user->peran == 'admin') {
                    $session_data = array(
                        'admin_id' => $user->id,
                        'admin_email' => $user->email,
                        'admin_nama_lengkap' => $user->nama_lengkap,
                        'admin_peran' => $user->peran,
                        'admin_logged_in' => TRUE
                    );
                    $this->session->set_userdata($session_data);
                    
                    redirect('admin');
                } else if ($user->peran != 'admin') {
                    $this->session->set_flashdata('error', 'Akses ditolak! Akun ini bukan administrator.');
                    redirect('admin/login');
                } else {
                    $this->session->set_flashdata('error', 'Akun Anda belum aktif atau dinonaktifkan.');
                    redirect('admin/login');
                }
            } else {
                $this->session->set_flashdata('error', 'Email atau Password salah!');
                redirect('admin/login');
            }
        }
    }

    public function register() {
        // Alihkan jika sudah login sebagai admin
        if($this->session->userdata('is_logged_in') && $this->session->userdata('peran') == 'admin') {
            redirect('admin');
        }

        // Aturan Validasi
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[pengguna.email]', [
            'is_unique' => 'Email ini sudah terdaftar!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');
        $this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi Password', 'required|trim|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Admin Register';
            $this->load->view('layout/header_admin', $data);
            $this->load->view('admin/auth/register');
        } else {
            // Proses Daftar (Register)
            $data = array(
                'nama_lengkap' => $this->input->post('nama_lengkap', true),
                'email' => $this->input->post('email', true),
                'password' => $this->input->post('password', true),
                'peran' => 'admin',
                'nama_perusahaan' => 'CV Tani Makmur (Internal)',
                'is_active' => 1
            );

            $this->Auth_model->register($data);

            $this->session->set_flashdata('success', 'Akun Admin berhasil dibuat! Silakan login.');
            redirect('admin/login');
        }
    }

    public function logout() {
        $this->session->unset_userdata('admin_id');
        $this->session->unset_userdata('admin_email');
        $this->session->unset_userdata('admin_nama_lengkap');
        $this->session->unset_userdata('admin_peran');
        $this->session->unset_userdata('admin_logged_in');
        
        $this->session->set_flashdata('success', 'Anda telah berhasil logout dari Admin.');
        redirect('admin/login');
    }
}
