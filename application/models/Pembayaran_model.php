<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_model extends CI_Model {

    /**
     * FUNGSI: get_all_pembayaran()
     * ---------------------------------------------------------
     * Mengambil riwayat bukti transfer.
     * Menggunakan JOIN ke tabel pesanan dan tabel pengguna agar Admin 
     * bisa melihat siapa yang mengunggah bukti pembayaran tersebut.
     */
    public function get_all_pembayaran() {
        $this->db->select('pembayaran.*, pesanan.no_invoice, pesanan.tipe_pembayaran, pengguna.nama_lengkap as nama_pelanggan, pengguna.nama_perusahaan');
        $this->db->from('pembayaran');
        $this->db->join('pesanan', 'pesanan.id = pembayaran.pesanan_id', 'left');
        $this->db->join('pengguna', 'pengguna.id = pesanan.pengguna_id', 'left');
        $this->db->order_by('pembayaran.tanggal_bayar', 'DESC');
        $payments = $this->db->get()->result_array();

        // Ambil rincian produk untuk setiap pesanan yang dibayar
        foreach ($payments as &$pmb) {
            $this->db->select('detail_pesanan.kuantitas as jumlah, produk.nama_karung');
            $this->db->from('detail_pesanan');
            $this->db->join('produk', 'produk.id = detail_pesanan.produk_id', 'left');
            $this->db->where('detail_pesanan.pesanan_id', $pmb['pesanan_id']);
            $pmb['items'] = $this->db->get()->result_array();
        }

        return $payments;
    }

    /**
     * FUNGSI: update_status()
     * ---------------------------------------------------------
     * Mengubah Status Pembayaran.
     * Fungsi ini dipanggil ketika Admin menekan tombol "Terima" atau "Tolak" 
     * pada halaman Kelola Pembayaran.
     */
    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('pembayaran', ['status_pembayaran' => $status]);
    }
    
    public function get_pembayaran_by_id($id) {
        $this->db->select('pembayaran.*, pesanan.no_invoice, pesanan.id as id_pesanan');
        $this->db->from('pembayaran');
        $this->db->join('pesanan', 'pesanan.id = pembayaran.pesanan_id', 'left');
        $this->db->where('pembayaran.id', $id);
        return $this->db->get()->row_array();
    }
}
