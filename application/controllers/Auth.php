<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library('form_validation');
        $this->load->library('session');
    }

    // FUNGSI: login()
    public function login() {
        // Jika sudah login, redirect ke halaman utama (atau dashboard nantinya)
        if($this->session->userdata('is_logged_in')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Login';
            $this->load->view('layout/header', $data);
            $this->load->view('auth/login');
        } else {
            // Proses Masuk (Login)
            $email = $this->input->post('email');
            $password = $this->input->post('password');

            $user = $this->Auth_model->login($email, $password);

            if($user) {
                if($user->is_active == 1) {
                    $session_data = array(
                        'id' => $user->id,
                        'email' => $user->email,
                        'nama_lengkap' => $user->nama_lengkap,
                        'nama_perusahaan' => $user->nama_perusahaan,
                        'peran' => $user->peran,
                        'is_logged_in' => TRUE
                    );
                    // Nanti diarahkan ke dashboard sesuai peran
                    if($user->peran == 'admin') {
                        // Jika admin masuk dari portal publik, set session admin
                        $admin_session = array(
                            'admin_id' => $user->id,
                            'admin_email' => $user->email,
                            'admin_nama_lengkap' => $user->nama_lengkap,
                            'admin_peran' => $user->peran,
                            'admin_logged_in' => TRUE
                        );
                        $this->session->set_userdata($admin_session);
                        redirect('admin');
                    } else {
                        $this->session->set_userdata($session_data);
                        redirect('dashboard'); 
                    }
                } else {
                    $this->session->set_flashdata('error', 'Akun Anda belum aktif atau dinonaktifkan.');
                    redirect('auth/login');
                }
            } else {
                $this->session->set_flashdata('error', 'Email atau Password salah!');
                redirect('auth/login');
            }
        }
    }

    // FUNGSI: register()
    public function register() {
        // Alihkan jika sudah masuk (login)
        if($this->session->userdata('is_logged_in')) {
            redirect('dashboard');
        }

        // Aturan Validasi
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[pengguna.email]', [
            'is_unique' => 'Email ini sudah terdaftar!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');
        $this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi Password', 'required|trim|matches[password]');
        $this->form_validation->set_rules('peran', 'Jenis Akun', 'required|in_list[perusahaan]');
        $this->form_validation->set_rules('no_wa', 'Nomor WhatsApp', 'required|trim');
        $this->form_validation->set_rules('alamat', 'Alamat Lengkap', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Daftar Akun';
            $this->load->view('layout/header', $data);
            $this->load->view('auth/register');
        } else {
            // Proses Daftar (Register)
            $nama_perusahaan = $this->input->post('nama_perusahaan', true);

            $data = array(
                'nama_lengkap' => $this->input->post('nama_lengkap', true),
                'email' => $this->input->post('email', true),
                'password' => $this->input->post('password', true),
                'peran' => 'perusahaan',
                'nama_perusahaan' => $nama_perusahaan,
                'no_wa' => $this->input->post('no_wa', true),
                'alamat' => $this->input->post('alamat', true),
                'is_active' => 1 // Langsung aktif sesuai pertanyaan rencana
            );

            $this->Auth_model->register($data);

            $this->session->set_flashdata('success', 'Pendaftaran berhasil! Silakan login.');
            redirect('auth/login');
        }
    }

    // FUNGSI: logout()
    public function logout() {
        $this->session->unset_userdata('id');
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('nama_lengkap');
        $this->session->unset_userdata('nama_perusahaan');
        $this->session->unset_userdata('peran');
        $this->session->unset_userdata('is_logged_in');
        
        $this->session->set_flashdata('success', 'Anda telah berhasil logout.');
        redirect('');
    }
}
