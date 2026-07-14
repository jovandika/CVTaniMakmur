<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_model extends CI_Model {

    public function generate_invoice_number() {
        $month = date('m');
        $year = date('y');
        
        $this->db->select('no_invoice');
        $this->db->from('pesanan');
        $this->db->like('no_invoice', '-INV/'.$month.'/'.$year, 'before');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            $row = $query->row();
            // Expected format: TM/01-INV/03/26
            // Extract the sequence number
            $invoice_parts = explode('-INV', $row->no_invoice); // ["TM/01", "/03/26"]
            if(isset($invoice_parts[0])) {
                $prefix_parts = explode('TM/', $invoice_parts[0]); // ["", "01"]
                if(isset($prefix_parts[1])) {
                    $last_number = intval($prefix_parts[1]);
                    $new_number = $last_number + 1;
                } else {
                    $new_number = 1;
                }
            } else {
                $new_number = 1;
            }
        } else {
            $new_number = 1;
        }
        
        $sequence = str_pad($new_number, 2, '0', STR_PAD_LEFT);
        return "TM/{$sequence}-INV/{$month}/{$year}";
    }

    /**
     * FUNGSI: create_order()
     * ---------------------------------------------------------
     * Menyimpan Pesanan Baru.
     * Fungsi ini menggunakan 'Database Transaction' ($this->db->trans_start).
     * Artinya, jika tabel 'pesanan' gagal disimpan, maka tabel 'detail_pesanan' 
     * juga otomatis dibatalkan (Rollback) agar data tidak corrupt/pincang.
     */
    public function create_order($data_pesanan, $data_detail) {
        $this->db->trans_start(); // Start Transaction

        // Insert ke tabel pesanan
        $this->db->insert('pesanan', $data_pesanan);
        $pesanan_id = $this->db->insert_id();

        // Tambahkan pesanan_id ke setiap item detail dan kurangi stok
        foreach ($data_detail as &$detail) {
            $detail['pesanan_id'] = $pesanan_id;
            
            // Kurangi stok produk secara real-time
            $this->db->set('stok_ready', 'stok_ready - ' . (int)$detail['kuantitas'], FALSE);
            $this->db->where('id', $detail['produk_id']);
            $this->db->update('produk');
        }

        // Insert batch ke tabel detail_pesanan
        $this->db->insert_batch('detail_pesanan', $data_detail);

        $this->db->trans_complete(); // Complete Transaction

        if ($this->db->trans_status() === FALSE) {
            return false;
        }
        return true;
    }

    public function get_orders_by_user($user_id) {
        $this->db->select("pesanan.*, (SELECT SUM(jumlah_bayar) FROM pembayaran WHERE pesanan_id = pesanan.id AND status_pembayaran = 'berhasil') as jumlah_bayar");
        $this->db->from('pesanan');
        $this->db->where('pesanan.pengguna_id', $user_id);
        $this->db->order_by('pesanan.tanggal_pesan', 'DESC');
        $orders = $this->db->get()->result_array();

        // Ambil gambar produk pertama untuk setiap pesanan
        foreach($orders as &$order) {
            $this->db->select('produk.gambar');
            $this->db->from('detail_pesanan');
            $this->db->join('produk', 'produk.id = detail_pesanan.produk_id', 'left');
            $this->db->where('detail_pesanan.pesanan_id', $order['id']);
            $this->db->limit(1);
            $detail = $this->db->get()->row_array();
            $order['gambar_produk'] = $detail ? $detail['gambar'] : null;
        }

        return $orders;
    }

    /**
     * FUNGSI: get_all_orders()
     * ---------------------------------------------------------
     * Mengambil Seluruh Pesanan (Untuk Admin).
     * Melakukan operasi JOIN (Penggabungan Tabel) antara tabel `pesanan` 
     * dan `pelanggan` agar Admin bisa melihat nama pabrik/pelanggan 
     * di sebelah nomor invoice.
     */
    public function get_all_orders() {
        $this->db->select("pesanan.*, (SELECT SUM(jumlah_bayar) FROM pembayaran WHERE pesanan_id = pesanan.id AND status_pembayaran = 'berhasil') as jumlah_bayar, pengguna.nama_lengkap as nama_pelanggan, pengguna.nama_perusahaan");
        $this->db->from('pesanan');
        $this->db->join('pengguna', 'pengguna.id = pesanan.pengguna_id', 'left');
        $this->db->order_by('pesanan.tanggal_pesan', 'DESC');
        $orders = $this->db->get()->result_array();

        // Fetch detail_pesanan for each order
        foreach ($orders as &$order) {
            $this->db->select('detail_pesanan.*, produk.nama_karung, produk.gambar');
            $this->db->from('detail_pesanan');
            $this->db->join('produk', 'produk.id = detail_pesanan.produk_id', 'left');
            $this->db->where('detail_pesanan.pesanan_id', $order['id']);
            $order['detail'] = $this->db->get()->result_array();
        }

        return $orders;
    }

    public function get_order_by_invoice($no_invoice) {
        $this->db->select('pesanan.*, pengguna.alamat as alamat_pengiriman');
        $this->db->from('pesanan');
        $this->db->join('pengguna', 'pengguna.id = pesanan.pengguna_id', 'left');
        $this->db->where('pesanan.no_invoice', $no_invoice);
        $pesanan = $this->db->get()->row_array();

        if ($pesanan) {
            $this->db->select('detail_pesanan.*, produk.nama_karung, produk.gambar');
            $this->db->from('detail_pesanan');
            $this->db->join('produk', 'produk.id = detail_pesanan.produk_id', 'left');
            $this->db->where('detail_pesanan.pesanan_id', $pesanan['id']);
            $pesanan['detail'] = $this->db->get()->result_array();

            // Cek status pembayaran (bisa lebih dari satu jika DP + Pelunasan)
            $this->db->where('pesanan_id', $pesanan['id']);
            $this->db->order_by('tanggal_bayar', 'ASC');
            $pembayaran_list = $this->db->get('pembayaran')->result_array();
            
            $pesanan['pembayaran'] = count($pembayaran_list) > 0 ? $pembayaran_list[0] : null; // Ambil pembayaran pertama untuk kompatibilitas ke belakang
            $pesanan['semua_pembayaran'] = $pembayaran_list;

            $total_bayar = 0;
            foreach ($pembayaran_list as $p) {
                if ($p['status_pembayaran'] != 'gagal') {
                    $total_bayar += $p['jumlah_bayar'];
                }
            }
            $pesanan['total_dibayar'] = $total_bayar;
            $pesanan['sisa_tagihan'] = $pesanan['total_tagihan'] - $total_bayar;

            return $pesanan;
        }
        return false;
    }

    public function get_order_by_id($id) {
        $this->db->select('pesanan.*, pengguna.nama_lengkap as nama_pelanggan, pengguna.nama_perusahaan, pengguna.no_wa, pengguna.alamat as alamat_pengiriman');
        $this->db->from('pesanan');
        $this->db->join('pengguna', 'pengguna.id = pesanan.pengguna_id', 'left');
        $this->db->where('pesanan.id', $id);
        $pesanan = $this->db->get()->row_array();

        if ($pesanan) {
            $this->db->select('detail_pesanan.*, produk.nama_karung, produk.gambar');
            $this->db->from('detail_pesanan');
            $this->db->join('produk', 'produk.id = detail_pesanan.produk_id', 'left');
            $this->db->where('detail_pesanan.pesanan_id', $pesanan['id']);
            $pesanan['detail'] = $this->db->get()->result_array();

            // Cek status pembayaran (bisa lebih dari satu jika DP + Pelunasan)
            $this->db->where('pesanan_id', $pesanan['id']);
            $this->db->order_by('tanggal_bayar', 'ASC');
            $pembayaran_list = $this->db->get('pembayaran')->result_array();
            
            $pesanan['pembayaran'] = count($pembayaran_list) > 0 ? $pembayaran_list[0] : null;
            $pesanan['semua_pembayaran'] = $pembayaran_list;

            $total_bayar = 0;
            foreach ($pembayaran_list as $p) {
                if ($p['status_pembayaran'] != 'gagal') {
                    $total_bayar += $p['jumlah_bayar'];
                }
            }
            $pesanan['total_dibayar'] = $total_bayar;
            $pesanan['sisa_tagihan'] = $pesanan['total_tagihan'] - $total_bayar;

            return $pesanan;
        }
        return false;
    }

    public function update_status($id, $status, $jatuh_tempo = null) {
        $this->db->where('id', $id);
        
        $data = ['status_pesanan' => $status];
        if ($jatuh_tempo != null) {
            $data['tanggal_jatuh_tempo'] = $jatuh_tempo;
        }
        
        return $this->db->update('pesanan', $data);
    }

    public function konfirmasi_pembayaran($data_pembayaran, $pesanan_id) {
        $this->db->trans_start();
        
        // Simpan data pembayaran
        $this->db->insert('pembayaran', $data_pembayaran);
        
        // Ubah status pesanan menjadi menunggu_verifikasi
        $this->db->where('id', $pesanan_id);
        $this->db->update('pesanan', ['status_pesanan' => 'menunggu_verifikasi']);
        
        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function delete_order($id) {
        $this->db->trans_start();
        
        // Ambil detail pesanan untuk mengembalikan stok
        $this->db->where('pesanan_id', $id);
        $detail_pesanan = $this->db->get('detail_pesanan')->result_array();
        
        // Kembalikan stok produk ke semula
        foreach ($detail_pesanan as $detail) {
            $this->db->set('stok_ready', 'stok_ready + ' . (int)$detail['kuantitas'], FALSE);
            $this->db->where('id', $detail['produk_id']);
            $this->db->update('produk');
        }
        
        // Hapus detail pesanan
        $this->db->where('pesanan_id', $id);
        $this->db->delete('detail_pesanan');

        // Hapus pembayaran terkait
        $this->db->where('pesanan_id', $id);
        $this->db->delete('pembayaran');

        // Hapus pesanan utama
        $this->db->where('id', $id);
        $this->db->delete('pesanan');

        $this->db->trans_complete();

        return $this->db->trans_status();
    }
}
