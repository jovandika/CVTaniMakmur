<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Pesanan_model');
        $this->load->model('Pembayaran_model');
        $this->load->model('Produk_model');
        $this->load->model('Auth_model');
        $this->load->library('session');

        // Proteksi: Hanya user yang login DAN perannya 'admin' yang boleh masuk
        if(!$this->session->userdata('admin_logged_in') || $this->session->userdata('admin_peran') != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak! Silakan login sebagai Administrator.');
            redirect('admin/login');
        }
    }

    // FUNGSI: index()
    public function index() {
        $data['title'] = 'Dasbor Utama';

        // MENGAMBIL DATA STATISTIK DARI DATABASE
        // 1. Total Pesanan
        $this->db->from('pesanan');
        $data['total_pesanan'] = $this->db->count_all_results();

        // 2. Pendapatan Bulan Ini (Omzet dari DP dan Lunas)
        $bulan_ini = date('m');
        $tahun_ini = date('Y');
        
        $this->db->select_sum('pembayaran.jumlah_bayar', 'total_pendapatan');
        $this->db->from('pesanan');
        $this->db->join('pembayaran', 'pembayaran.pesanan_id = pesanan.id', 'left');
        $this->db->where('MONTH(pesanan.tanggal_pesan)', $bulan_ini);
        $this->db->where('YEAR(pesanan.tanggal_pesan)', $tahun_ini);
        // Hanya hitung pembayaran yang valid (diproses, dikirim, selesai)
        $this->db->where_in('pesanan.status_pesanan', ['diproses', 'dikirim', 'selesai']);
        $query_pendapatan = $this->db->get();
        $pendapatan = $query_pendapatan->row()->total_pendapatan;
        
        $data['total_pendapatan'] = $pendapatan ? $pendapatan : 0;

        // 3. Total Piutang (Sisa tagihan yang belum dibayar)
        $query_piutang = $this->db->query("
            SELECT SUM(p.total_tagihan - IFNULL((SELECT SUM(jumlah_bayar) FROM pembayaran WHERE pesanan_id = p.id AND status_pembayaran = 'berhasil'), 0)) as total_piutang
            FROM pesanan p
            WHERE p.tipe_pembayaran = 'dp' AND p.status_pesanan IN ('dikirim', 'selesai')
            HAVING total_piutang > 0
        ");
        $row_piutang = $query_piutang->row();
        $data['total_piutang'] = $row_piutang ? $row_piutang->total_piutang : 0;
        if ($data['total_piutang'] < 0) $data['total_piutang'] = 0;

        // 4. Pesanan Menunggu Tindakan
        $this->db->from('pesanan');
        $this->db->where('status_pesanan', 'menunggu_verifikasi');
        $data['pesanan_pending'] = $this->db->count_all_results();

        // 5. Total Pelanggan Aktif
        $this->db->from('pengguna');
        $this->db->where('peran', 'perusahaan');
        $this->db->where('is_active', 1);
        $data['total_pelanggan'] = $this->db->count_all_results();

        // 6. Daftar Piutang Jatuh Tempo (Overdue & Mendekati)
        $query_jatuh_tempo = $this->db->query("
            SELECT p.id, p.no_invoice, p.tanggal_jatuh_tempo, p.total_tagihan, 
                   IFNULL((SELECT SUM(jumlah_bayar) FROM pembayaran WHERE pesanan_id = p.id AND status_pembayaran = 'berhasil'), 0) as jumlah_bayar, 
                   u.nama_perusahaan, u.nama_lengkap
            FROM pesanan p
            LEFT JOIN pengguna u ON u.id = p.pengguna_id
            WHERE p.tipe_pembayaran = 'dp' AND p.status_pesanan IN ('dikirim', 'selesai') AND p.tanggal_jatuh_tempo IS NOT NULL
            HAVING p.total_tagihan > jumlah_bayar
            ORDER BY p.tanggal_jatuh_tempo ASC
            LIMIT 10
        ");
        $data['piutang_jatuh_tempo'] = $query_jatuh_tempo->result_array();

        // 7. Pesanan Masuk Terbaru (5 Teratas)
        $this->db->select('pesanan.no_invoice, pesanan.status_pesanan, pesanan.tanggal_pesan, pengguna.nama_perusahaan, pengguna.nama_lengkap');
        $this->db->from('pesanan');
        $this->db->join('pengguna', 'pengguna.id = pesanan.pengguna_id', 'left');
        $this->db->order_by('pesanan.tanggal_pesan', 'DESC');
        $this->db->limit(5);
        $data['pesanan_terbaru'] = $this->db->get()->result_array();

        // 8. Data Grafik Penjualan (7 Hari Terakhir)
        $chart_labels = [];
        $chart_values = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $chart_labels[] = date('d M', strtotime($date));
            
            // Hitung omzet pada hari tersebut
            $this->db->select_sum('pembayaran.jumlah_bayar', 'daily_revenue');
            $this->db->from('pesanan');
            $this->db->join('pembayaran', 'pembayaran.pesanan_id = pesanan.id', 'left');
            $this->db->where('DATE(pesanan.tanggal_pesan)', $date);
            $this->db->where_in('pesanan.status_pesanan', ['diproses', 'dikirim', 'selesai']);
            
            $q = $this->db->get();
            $daily = $q->row()->daily_revenue;
            $chart_values[] = $daily ? $daily : 0;
        }
        $data['chart_labels'] = json_encode($chart_labels);
        $data['chart_values'] = json_encode($chart_values);

        // Muat Tampilan (Views)
        $this->load->view('layout/header_admin_dashboard', $data);
        $this->load->view('admin/dashboard/index', $data);
        $this->load->view('layout/footer_admin_dashboard');
    }

    // FUNGSI: pesanan()
    public function pesanan() {
        $data['title'] = 'Kelola Pesanan';
        
        // Ambil semua pesanan dari model
        $data['semua_pesanan'] = $this->Pesanan_model->get_all_orders();

        $this->load->view('layout/header_admin_dashboard', $data);
        $this->load->view('admin/pesanan/index', $data);
        $this->load->view('layout/footer_admin_dashboard');
    }

    public function hapus_pesanan($id) {
        if ($this->Pesanan_model->delete_order($id)) {
            $this->session->set_flashdata('success', 'Pesanan berhasil dihapus secara permanen.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus pesanan. Silakan coba lagi.');
        }
        redirect('admin/pesanan');
    }

    public function update_status_pesanan($id, $status) {
        // Mengurai status URL, misal: 'Menunggu Verifikasi' menjadi 'Menunggu Verifikasi' atau 'Diproses'
        $status = urldecode($status);
        
        if ($this->Pesanan_model->update_status($id, $status)) {
            $this->session->set_flashdata('success', 'Status pesanan berhasil diperbarui menjadi ' . $status . '.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui status pesanan.');
        }
        redirect('admin/pesanan');
    }

    public function kirim_pesanan() {
        $id = $this->input->post('pesanan_id');
        $hari_tempo = $this->input->post('hari_tempo'); // e.g. 14 or 30

        if ($id && $hari_tempo) {
            $jatuh_tempo = date('Y-m-d', strtotime("+$hari_tempo days"));
            
            if ($this->Pesanan_model->update_status($id, 'Dikirim', $jatuh_tempo)) {
                $this->session->set_flashdata('success', 'Pesanan berhasil diubah menjadi Dikirim dengan jatuh tempo ' . $hari_tempo . ' hari.');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui status pesanan.');
            }
        } else {
            $this->session->set_flashdata('error', 'Data tidak lengkap.');
        }
        
        redirect('admin/pesanan');
    }

    // FUNGSI: pembayaran()
    public function pembayaran() {
        $data['title'] = 'Kelola Pembayaran';
        $data['semua_pembayaran'] = $this->Pembayaran_model->get_all_pembayaran();
        
        $this->load->view('layout/header_admin_dashboard', $data);
        $this->load->view('admin/pembayaran/index', $data);
        $this->load->view('layout/footer_admin_dashboard');
    }

    // FUNGSI: aksi_pembayaran()
    public function aksi_pembayaran($id, $status, $pesanan_id) {
        // status bernilai 'berhasil' atau 'gagal'
        if ($this->Pembayaran_model->update_status($id, $status)) {
            if ($status === 'berhasil') {
                $this->db->select_sum('jumlah_bayar');
                $this->db->where('pesanan_id', $pesanan_id);
                $this->db->where('status_pembayaran', 'berhasil');
                $total_bayar = $this->db->get('pembayaran')->row()->jumlah_bayar;

                $pesanan = $this->db->get_where('pesanan', ['id' => $pesanan_id])->row();

                if (strtolower($pesanan->status_pesanan) == 'menunggu_verifikasi') {
                    // Semua pembayaran yang diverifikasi pertama kali akan mengubah status ke "Diproses"
                    $this->Pesanan_model->update_status($pesanan_id, 'diproses');
                    $this->session->set_flashdata('success', 'Pembayaran disetujui, pesanan mulai diproses.');
                } else if ($total_bayar >= $pesanan->total_tagihan) {
                    $this->session->set_flashdata('success', 'Pelunasan disetujui. Tagihan telah LUNAS. (Selesaikan pesanan secara manual jika barang sudah diterima).');
                } else {
                    $this->session->set_flashdata('success', 'Pembayaran disetujui.');
                }
            } else if ($status === 'gagal') {
                $pesanan = $this->db->get_where('pesanan', ['id' => $pesanan_id])->row();
                if (strtolower($pesanan->status_pesanan) == 'menunggu_verifikasi') {
                    $this->Pesanan_model->update_status($pesanan_id, 'menunggu_pembayaran');
                }
                $this->session->set_flashdata('error', 'Bukti pembayaran ditolak.');
            }
        } else {
            $this->session->set_flashdata('error', 'Gagal memproses aksi pembayaran.');
        }
        redirect('admin/pembayaran');
    }

    // KELOLA PRODUK
    public function produk() {
        $data['title'] = 'Katalog Produk';
        $data['semua_produk'] = $this->Produk_model->get_all_produk();
        
        $this->load->view('layout/header_admin_dashboard', $data);
        $this->load->view('admin/produk/index', $data);
        $this->load->view('layout/footer_admin_dashboard');
    }

    public function tambah_produk() {
        $nama_karung = $this->input->post('nama_karung');
        $kode_barang = $this->input->post('kode_barang');
        $kapasitas_kg = $this->input->post('kapasitas_kg');
        $harga_grosir = $this->input->post('harga_grosir');
        $stok_ready = $this->input->post('stok_ready');
        $deskripsi = $this->input->post('deskripsi');

        $gambar = '';
        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path'] = './assets/img/products/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = time() . '_' . $_FILES['gambar']['name'];

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar')) {
                $uploadData = $this->upload->data();
                $gambar = $uploadData['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Gagal mengunggah gambar: ' . $this->upload->display_errors('',''));
                redirect('admin/produk');
            }
        }

        $data = array(
            'nama_karung' => $nama_karung,
            'kode_barang' => $kode_barang,
            'kapasitas_kg' => $kapasitas_kg,
            'harga_grosir' => $harga_grosir,
            'stok_ready' => $stok_ready,
            'deskripsi' => $deskripsi,
            'gambar' => $gambar
        );

        if ($this->Produk_model->insert_produk($data)) {
            $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan produk.');
        }
        redirect('admin/produk');
    }

    public function edit_produk($id) {
        $nama_karung = $this->input->post('nama_karung');
        $kode_barang = $this->input->post('kode_barang');
        $kapasitas_kg = $this->input->post('kapasitas_kg');
        $harga_grosir = $this->input->post('harga_grosir');
        $stok_ready = $this->input->post('stok_ready');
        $deskripsi = $this->input->post('deskripsi');

        $produk = $this->Produk_model->get_produk_by_id($id);
        $gambar = $produk['gambar'];

        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path'] = './assets/img/products/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = time() . '_' . $_FILES['gambar']['name'];

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar')) {
                // Hapus gambar lama
                if (!empty($produk['gambar']) && file_exists('./assets/img/products/' . $produk['gambar'])) {
                    unlink('./assets/img/products/' . $produk['gambar']);
                }
                $uploadData = $this->upload->data();
                $gambar = $uploadData['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Gagal mengunggah gambar: ' . $this->upload->display_errors('',''));
                redirect('admin/produk');
            }
        }

        $data = array(
            'nama_karung' => $nama_karung,
            'kode_barang' => $kode_barang,
            'kapasitas_kg' => $kapasitas_kg,
            'harga_grosir' => $harga_grosir,
            'stok_ready' => $stok_ready,
            'deskripsi' => $deskripsi,
            'gambar' => $gambar
        );

        if ($this->Produk_model->update_produk($id, $data)) {
            $this->session->set_flashdata('success', 'Produk berhasil diubah.');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengubah produk.');
        }
        redirect('admin/produk');
    }

    public function hapus_produk($id) {
        $produk = $this->Produk_model->get_produk_by_id($id);
        
        if ($this->Produk_model->delete_produk($id)) {
            // Hapus file gambar
            if (!empty($produk['gambar']) && file_exists('./assets/img/products/' . $produk['gambar'])) {
                unlink('./assets/img/products/' . $produk['gambar']);
            }
            $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus produk.');
        }
        redirect('admin/produk');
    }

    // KELOLA PELANGGAN
    public function pelanggan() {
        $data['title'] = 'Kelola Pelanggan';
        $data['semua_pelanggan'] = $this->Auth_model->get_all_pelanggan();
        
        $this->load->view('layout/header_admin_dashboard', $data);
        $this->load->view('admin/pelanggan/index', $data);
        $this->load->view('layout/footer_admin_dashboard');
    }

    public function hapus_pelanggan($id) {
        if ($this->Auth_model->hapus_pelanggan($id)) {
            $this->session->set_flashdata('success', 'Akun Pelanggan berhasil dihapus permanen.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus akun pelanggan.');
        }
        redirect('admin/pelanggan');
    }

    public function ubah_status_pelanggan($id, $status) {
        // status 1 = aktif, 0 = nonaktif
        if ($this->Auth_model->ubah_status_pelanggan($id, $status)) {
            $msg = ($status == 1) ? 'Akun Pelanggan berhasil diaktifkan kembali.' : 'Akun Pelanggan berhasil dinonaktifkan sementara.';
            $this->session->set_flashdata('success', $msg);
        } else {
            $this->session->set_flashdata('error', 'Gagal mengubah status pelanggan.');
        }
        redirect('admin/pelanggan');
    }
}
