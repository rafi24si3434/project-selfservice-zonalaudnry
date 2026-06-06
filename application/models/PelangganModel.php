<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PelangganModel extends CI_Model {

    // Fungsi login pelanggan
    public function login($nama, $password) {
        return $this->db->get_where('pelanggan', [
            'nama' => $nama,
            'password' => md5($password)
        ])->row();
    }

    public function getByNama($nama) {
        return $this->db->get_where('pelanggan', ['nama' => $nama])->row();
    }

    // Ambil data pelanggan berdasarkan ID
    public function getById($id_pelanggan) {
        return $this->db->get_where('pelanggan', ['id_pelanggan' => $id_pelanggan])->row();
    }

    // Simpan data pelanggan baru
    public function insertPelanggan($data) {
        return $this->db->insert('pelanggan', $data);
    }
}
