<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AdminModel extends CI_Model {

    public function cekLogin($username, $password) {
        return $this->db->get_where('admin', [
            'username' => $username,
            'password' => $password
        ])->row();
    }

    public function getByUsername($username) {
        return $this->db->get_where('admin', ['username' => $username])->row();
    }

    public function insert($data) {
        return $this->db->insert('admin', $data);
    }

    public function usernameExists($username) {
        return $this->db->get_where('admin', ['username' => $username])->num_rows() > 0;
    }

    public function getAllAdmin() {
        return $this->db->order_by('username', 'ASC')->get('admin')->result();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('admin', $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('admin');
    }
    
}
