<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    // Konstruktor: Cek apakah pengguna sudah login, jika belum arahkan ke halaman masuk
    public function __construct() {
        parent::__construct();
        // Arahkan ke login jika belum masuk
        if(!$this->session->userdata('is_logged_in')) {
            redirect('auth/login');
        }
        // Muat pustaka keranjang
        $this->load->library('cart');
        // Abaikan aturan ketat penamaan produk agar mendukung tanda kurung dan koma pada nama B2B
        $this->cart->product_name_rules = '\d\D';
    }

    // FUNGSI: index()
    // Tampilkan halaman dasbor pelanggan utama (Katalog Grosir)
    public function index() {
        $this->load->model('Produk_model');
        $data['title'] = 'Katalog Grosir B2B';
        $data['active_tab'] = 'katalog';
        $data['produk'] = $this->Produk_model->get_all_produk();
        
        $this->load->view('layout/header_dashboard', $data);
        $this->load->view('dashboard/katalog', $data);
        $this->load->view('layout/footer_dashboard');
    }

    // FUNGSI: pesanan()
    // Tampilkan riwayat pesanan (list) ATAU detail pesanan jika invoice diklik
    public function pesanan($p1 = NULL, $p2 = NULL, $p3 = NULL, $p4 = NULL) {
        $this->load->model('Pesanan_model');
        $data['active_tab'] = 'pesanan';
        
        if ($p1 == NULL) {
            $data['title'] = 'Riwayat Pesanan B2B';
            $user_id = $this->session->userdata('id');
            $data['riwayat_pesanan'] = $this->Pesanan_model->get_orders_by_user($user_id);
            
            $this->load->view('layout/header_dashboard', $data);
            $this->load->view('dashboard/pesanan', $data);
            $this->load->view('layout/footer_dashboard');
            return;
        }

        $no_invoice = "$p1/$p2/$p3/$p4";
        $data['title'] = 'Lacak Pesanan';
        $pesanan = $this->Pesanan_model->get_order_by_invoice($no_invoice);
        
        if (!$pesanan || $pesanan['pengguna_id'] != $this->session->userdata('id')) {
            show_404();
        }

        $data['pesanan'] = $pesanan;

        $this->load->view('layout/header_dashboard', $data);
        $this->load->view('dashboard/detail_pesanan', $data);
        $this->load->view('layout/footer_dashboard');
    }

    // FUNGSI: faktur()
    // Halaman kelola tagihan & form unggah bukti pembayaran DP
    public function faktur($p1 = NULL, $p2 = NULL, $p3 = NULL, $p4 = NULL) {
        $data['title'] = 'Faktur & Pembayaran';
        
        if ($p1 == NULL) {
            $data['active_tab'] = 'faktur';
            $data['pesanan'] = null;
            
            $this->load->model('Pesanan_model');
            $data['daftar_faktur'] = $this->Pesanan_model->get_orders_by_user($this->session->userdata('id'));
            
            $this->load->view('layout/header_dashboard', $data);
            $this->load->view('dashboard/faktur', $data);
            $this->load->view('layout/footer_dashboard');
            return;
        }

        $no_invoice = "$p1/$p2/$p3/$p4";
        $this->load->model('Pesanan_model');
        $pesanan = $this->Pesanan_model->get_order_by_invoice($no_invoice);

        if (!$pesanan || $pesanan['pengguna_id'] != $this->session->userdata('id')) {
            show_404();
        }

        $data['active_tab'] = 'faktur';
        $data['pesanan'] = $pesanan;

        // Proses form upload pembayaran
        if ($this->input->post()) {
            $config['upload_path'] = './assets/uploads/pembayaran/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size'] = 5048; // 5MB
            $config['file_name'] = 'PAY_' . time() . '_' . rand(1000,9999);

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('bukti_transfer')) {
                $upload_data = $this->upload->data();
                
                $skema_pembayaran = $this->input->post('skema_pembayaran');
                $jumlah_bayar = ($skema_pembayaran == 'dp') ? ($pesanan['total_tagihan'] / 2) : $pesanan['total_tagihan'];
                
                $data_pembayaran = array(
                    'pesanan_id' => $pesanan['id'],
                    'jumlah_bayar' => $jumlah_bayar,
                    'metode_pembayaran' => $this->input->post('metode_pembayaran'),
                    'status_pembayaran' => 'pending', // Menunggu konfirmasi admin
                    'bukti_transfer' => $upload_data['file_name'],
                    'tanggal_bayar' => date('Y-m-d H:i:s')
                );

                if ($this->Pesanan_model->konfirmasi_pembayaran($data_pembayaran, $pesanan['id'])) {
                    // Update tipe_pembayaran di pesanan jika pelanggan memilih Lunas
                    if ($skema_pembayaran == 'lunas') {
                        $this->db->where('id', $pesanan['id']);
                        $this->db->update('pesanan', ['tipe_pembayaran' => 'lunas']);
                    }
                    $this->session->set_flashdata('success', 'Pembayaran berhasil dikonfirmasi!');
                    redirect("dashboard/faktur/$no_invoice");
                }
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect("dashboard/faktur/$no_invoice");
            }
        }

        $this->load->view('layout/header_dashboard', $data);
        $this->load->view('dashboard/faktur', $data);
        $this->load->view('layout/footer_dashboard');
    }

    // Menangani proses unggah bukti transfer untuk Pelunasan Sisa Tagihan
    public function upload_pelunasan() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pesanan_id = $this->input->post('pesanan_id');
            $no_invoice = $this->input->post('no_invoice');
            $sisa_tagihan = $this->input->post('sisa_tagihan');
            $metode_pembayaran = $this->input->post('metode_pembayaran');

            $config['upload_path'] = './assets/uploads/pembayaran/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['max_size'] = 5048; // 5MB
            $config['file_name'] = 'PELUNASAN_' . time() . '_' . rand(1000,9999);

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('bukti_transfer')) {
                $upload_data = $this->upload->data();
                
                $data_pembayaran = array(
                    'pesanan_id' => $pesanan_id,
                    'jumlah_bayar' => $sisa_tagihan,
                    'metode_pembayaran' => $metode_pembayaran . ' (Pelunasan DP)',
                    'status_pembayaran' => 'pending', // Menunggu konfirmasi admin
                    'bukti_transfer' => $upload_data['file_name'],
                    'tanggal_bayar' => date('Y-m-d H:i:s')
                );

                $this->db->insert('pembayaran', $data_pembayaran);
                
                // Update order status back to waiting verification only if it's not 'selesai'
                $this->load->model('Pesanan_model');
                $pesanan = $this->Pesanan_model->get_order_by_id($pesanan_id);
                if (strtolower($pesanan['status_pesanan']) != 'selesai') {
                    $this->Pesanan_model->update_status($pesanan_id, 'menunggu_verifikasi');
                }

                $this->session->set_flashdata('success', 'Bukti pelunasan berhasil diunggah! Menunggu konfirmasi admin.');
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
            }

            // Redirect back to invoice page since that's the new billing center
            $parts = explode('/', $no_invoice);
            if (count($parts) == 4) {
                redirect("dashboard/faktur/{$parts[0]}/{$parts[1]}/{$parts[2]}/{$parts[3]}");
            } else {
                redirect("dashboard/pesanan");
            }
        }
    }

    // Halaman khusus untuk mencetak faktur/invoice tunggal
    public function cetak_faktur($p1 = NULL, $p2 = NULL, $p3 = NULL, $p4 = NULL) {
        $no_invoice = "$p1/$p2/$p3/$p4";
        $this->load->model('Pesanan_model');
        $pesanan = $this->Pesanan_model->get_order_by_invoice($no_invoice);

        if (!$pesanan || $pesanan['pengguna_id'] != $this->session->userdata('id')) {
            show_404();
        }

        $data['title'] = 'Cetak Tanda Terima - ' . $no_invoice;
        $data['pesanan'] = $pesanan;
        $this->load->view('dashboard/cetak_faktur', $data);
    }

    // Halaman khusus untuk mencetak rekap seluruh tagihan
    public function cetak_rekap_faktur() {
        $data['title'] = 'Cetak Rekap Faktur B2B';
        $this->load->model('Pesanan_model');
        $data['daftar_faktur'] = $this->Pesanan_model->get_orders_by_user($this->session->userdata('id'));
        $this->load->view('dashboard/cetak_rekap_faktur', $data);
    }

    /**
     * FUNGSI: keranjang()
     * ---------------------------------------------------------
     * Halaman Keranjang Belanja.
     * Mengambil data keranjang dari Session (jika belum login) 
     * atau Database (jika sudah login) sebelum masuk ke tahap Checkout.
     */
    // Tampilkan isi keranjang belanja saat ini
    public function keranjang() {
        $data['title'] = 'Keranjang Belanja Grosir';
        $data['active_tab'] = 'keranjang';
        $data['cart_items'] = $this->cart->contents();
        $this->load->view('layout/header_dashboard', $data);
        $this->load->view('dashboard/keranjang', $data);
        $this->load->view('layout/footer_dashboard');
    }

    // Titik Akhir (Endpoint) AJAX: Tambah barang ke dalam session keranjang
    public function add_to_cart() {
        if ($this->input->post()) {
            $qty = (int) $this->input->post('qty');
            if ($qty < 50) {
                echo json_encode(['status' => 'error', 'message' => 'Minimal pembelian grosir B2B adalah 50 pcs.']);
                return;
            }

            $data = array(
                'id'      => $this->input->post('id'),
                'qty'     => $qty,
                'price'   => $this->input->post('price'),
                'name'    => $this->input->post('name'),
                'options' => array(
                    'img' => $this->input->post('img'),
                    'note' => $this->input->post('note')
                )
            );

            if($this->cart->insert($data)) {
                echo json_encode(['status' => 'success', 'total_items' => $this->cart->total_items()]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal memasukkan ke keranjang']);
            }
        } else {
            show_404();
        }
    }

    // Titik Akhir (Endpoint) AJAX: Hapus barang dari session keranjang
    public function remove_from_cart() {
        if ($this->input->post('rowid')) {
            $data = array(
                'rowid' => $this->input->post('rowid'),
                'qty'   => 0
            );
            if ($this->cart->update($data)) {
                echo json_encode(['status' => 'success', 'total_items' => $this->cart->total_items()]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus item']);
            }
        } else {
            show_404();
        }
    }

    // Endpoint for Checkout
    /**
     * FUNGSI: checkout()
     * ---------------------------------------------------------
     * Proses Pembuatan Pesanan.
     * Menghitung total belanja, total bobot, membuat nomor invoice unik,
     * menyimpan ke tabel pesanan & detail_pesanan, lalu mengosongkan keranjang.
     */
    // Memproses isi keranjang menjadi pesanan nyata (simpan ke Database)
    public function checkout() {
        if ($this->input->post()) {
            if ($this->cart->total_items() == 0) {
                echo json_encode(['status' => 'error', 'message' => 'Keranjang kosong!']);
                return;
            }

            $this->load->model('Pesanan_model');
            $this->load->model('Produk_model');
            
            // Build data_pesanan
            $no_invoice = $this->Pesanan_model->generate_invoice_number();
            
            // Logika Validasi Stok (Pre-Order vs Ready)
            $is_po = false;
            foreach ($this->cart->contents() as $item) {
                $produk_db = $this->Produk_model->get_produk_by_id($item['id']);
                if ($produk_db && $item['qty'] > $produk_db['stok_ready']) {
                    $is_po = true;
                    break;
                }
            }
            
            $keterangan = $is_po ? 'Tipe: Pre-Order (Kuantitas melebihi stok pabrik)' : 'Tipe: Ready Stock';

            $data_pesanan = array(
                'no_invoice' => $no_invoice,
                'pengguna_id' => $this->session->userdata('id'),
                'total_tagihan' => $this->cart->total(),
                'tipe_pembayaran' => 'dp', // Sesuai kesepakatan B2B
                'status_pesanan' => 'menunggu_pembayaran',
                'keterangan_tambahan' => $keterangan,
                'tanggal_pesan' => date('Y-m-d H:i:s')
            );
            
            // Build data_detail
            $data_detail = array();
            foreach ($this->cart->contents() as $item) {
                $data_detail[] = array(
                    'produk_id' => $item['id'],
                    'kuantitas' => $item['qty'],
                    'harga_satuan' => $item['price'],
                    'subtotal' => $item['subtotal']
                );
            }
            
            if ($this->Pesanan_model->create_order($data_pesanan, $data_detail)) {
                $this->cart->destroy();
                $formatted_invoice = str_replace('TM/', '', $no_invoice);
                echo json_encode(['status' => 'success', 'message' => 'Pesanan berhasil dibuat!', 'invoice' => 'TM/' . $formatted_invoice]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan pada sistem. Silakan coba lagi.']);
            }
        } else {
            show_404();
        }
    }

    // Aksi tombol pelanggan untuk mengonfirmasi bahwa barang telah sampai
    public function terima_pesanan($id) {
        $this->load->model('Pesanan_model');
        $pesanan = $this->db->get_where('pesanan', ['id' => $id])->row_array();
        
        // Ensure order exists and belongs to this user
        if ($pesanan && $pesanan['pengguna_id'] == $this->session->userdata('id')) {
            // Check if status is 'dikirim' and payment is fully paid (sisa_tagihan <= 0)
            // Or since payment was approved, maybe just allow if 'dikirim'
            // Actually, if it's 'dikirim' and they still have DP unpaid, sisa_tagihan should be checked
            
            // To be safe, calculate sisa tagihan (not used for blocking anymore, just for logging if needed)
            $this->db->select_sum('jumlah_bayar');
            $this->db->where('pesanan_id', $id);
            $this->db->where('status_pembayaran', 'berhasil');
            $dibayar = $this->db->get('pembayaran')->row()->jumlah_bayar;
            $sisa = $pesanan['total_tagihan'] - $dibayar;
            
            if (strtolower($pesanan['status_pesanan']) == 'dikirim') {
                if ($this->Pesanan_model->update_status($id, 'selesai')) {
                    $msg = 'Terima kasih! Pesanan telah dikonfirmasi selesai.';
                    if ($sisa > 0) $msg .= ' Jangan lupa melunasi sisa tagihan Anda sebesar Rp ' . number_format($sisa, 0, ',', '.') . ' sebelum jatuh tempo.';
                    $this->session->set_flashdata('success', $msg);
                } else {
                    $this->session->set_flashdata('error', 'Terjadi kesalahan sistem.');
                }
            } else {
                $this->session->set_flashdata('error', 'Aksi ditolak. Pastikan pesanan sedang dikirim.');
            }
        } else {
            $this->session->set_flashdata('error', 'Pesanan tidak ditemukan.');
        }
        
        // Redirect back to order detail
        if ($pesanan) {
            redirect('dashboard/pesanan/' . $pesanan['no_invoice']);
        } else {
            redirect('dashboard/pesanan');
        }
    }

    // Halaman pengaturan profil pelanggan (nama, alamat, ganti password)
    public function pengaturan_akun() {
        $data['title'] = 'Pengaturan Akun B2B';
        $data['active_tab'] = 'pengaturan_akun';
        
        $this->load->model('Auth_model');
        $user_id = $this->session->userdata('id');
        
        if ($this->input->post()) {
            $update_data = [
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'nama_perusahaan' => $this->input->post('nama_perusahaan'),
                'email' => $this->input->post('email'),
                'no_wa' => $this->input->post('no_wa'),
                'alamat' => $this->input->post('alamat')
            ];
            
            // Check if user wants to update password
            $password = $this->input->post('password');
            if (!empty($password)) {
                $update_data['password'] = password_hash($password, PASSWORD_DEFAULT);
            }
            
            if ($this->Auth_model->update_pengguna($user_id, $update_data)) {
                // Update session
                $this->session->set_userdata([
                    'nama_lengkap' => $update_data['nama_lengkap'],
                    'nama_perusahaan' => $update_data['nama_perusahaan'],
                    'email' => $update_data['email']
                ]);
                
                $this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui profil.');
            }
            redirect('dashboard/pengaturan_akun');
        }
        
        $data['pengguna'] = $this->Auth_model->get_pengguna_by_id($user_id);
        
        $this->load->view('layout/header_dashboard', $data);
        $this->load->view('dashboard/pengaturan_akun', $data);
        $this->load->view('layout/footer_dashboard');
    }
}
