<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model {
    public function get_all_produk() {
        return $this->db->get('produk')->result_array();
    }
    
    public function get_produk_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('produk')->row_array();
    }
    public function insert_produk($data) {
        return $this->db->insert('produk', $data);
    }
    
    public function update_produk($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('produk', $data);
    }
    
    public function delete_produk($id) {
        $this->db->where('id', $id);
        return $this->db->delete('produk');
    }
}
