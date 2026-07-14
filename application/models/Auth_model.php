<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Fungsi untuk memverifikasi login pengguna
    public function login($email, $password) {
        $this->db->where('email', $email);
        $query = $this->db->get('pengguna');
        
        if($query->num_rows() == 1) {
            $user = $query->row();
            // Verifikasi password hash
            if(password_verify($password, $user->password)) {
                return $user;
            }
        }
        return false;
    }

    public function get_pengguna_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('pengguna')->row_array();
    }

    public function update_pengguna($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('pengguna', $data);
    }

    // Fungsi untuk mendaftarkan akun baru
    public function register($data) {
        // Hash password sebelum disimpan
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
        return $this->db->insert('pengguna', $data);
    }

    // Fungsi untuk mengecek apakah email sudah terdaftar
    public function is_email_exists($email) {
        $this->db->where('email', $email);
        $query = $this->db->get('pengguna');
        
        if ($query->num_rows() > 0){
            return true;
        } else {
            return false;
        }
    }

    // KELOLA PELANGGAN
    public function get_all_pelanggan() {
        $this->db->where('peran', 'perusahaan');
        $this->db->order_by('dibuat_pada', 'DESC');
        return $this->db->get('pengguna')->result_array();
    }

    public function hapus_pelanggan($id) {
        $this->db->where('id', $id);
        $this->db->where('peran', 'perusahaan');
        return $this->db->delete('pengguna');
    }

    public function ubah_status_pelanggan($id, $status) {
        $this->db->where('id', $id);
        $this->db->where('peran', 'perusahaan');
        return $this->db->update('pengguna', array('is_active' => $status));
    }
}
