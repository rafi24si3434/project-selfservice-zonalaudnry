<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class JadwalMesinModel extends CI_Model {

    // Ambil semua data jadwal mesin (default urut waktu DESC)
    public function getAll() {
        return $this->db->order_by('waktu', 'DESC')->get('jadwalmesin')->result();
    }

    // Insert data baru status mesin
    public function insert($data) {
        return $this->db->insert('jadwalmesin', $data);
    }

    // Hapus data berdasarkan ID
    public function delete($id) {
        return $this->db->delete('jadwalmesin', ['id' => $id]);
    }

    // Ambil daftar mesin yang status-nya "Ready" (mesin unik)
    public function getReadyMesin() {
        return $this->db->select('mesin')
                        ->from('jadwalmesin')
                        ->where('status', 'Ready')
                        ->group_by('mesin')
                        ->get()
                        ->result();
    }

    // Update status mesin berdasarkan ID
    public function updateStatusMesin($id, $status) {
        return $this->db->update('jadwalmesin', ['status' => $status], ['id' => $id]);
    }

    // Ambil semua nama mesin (unik) dan status apa pun
    public function getAllMesin() {
        return $this->db->select('mesin, status')
                        ->group_by('mesin')
                        ->get('jadwalmesin')
                        ->result();
    }

    // ✅ Ambil status terbaru dari setiap mesin
    public function getLatestStatusPerMesin() {
        $sub = $this->db->select('mesin, MAX(waktu) as latest')
                        ->from('jadwalmesin')
                        ->group_by('mesin');

        $subquery = $sub->get_compiled_select();

        return $this->db->select('j.*')
                        ->from('jadwalmesin j')
                        ->join("($subquery) as sub", 'j.mesin = sub.mesin AND j.waktu = sub.latest')
                        ->get()
                        ->result();
    }

    // ✅ Ambil status terbaru satu mesin saja
    public function getStatusMesin($mesin) {
        return $this->db->where('mesin', $mesin)
                        ->order_by('waktu', 'DESC')
                        ->limit(1)
                        ->get('jadwalmesin')
                        ->row();
    }

    // ✅ Ambil array map [nama_mesi => status]
    public function getStatusMapMesin() {
        $latest = $this->getLatestStatusPerMesin();
        $map = [];
        foreach ($latest as $row) {
            $map[$row->mesin] = $row->status;
        }
        return $map;
    }

    // ✅ Tambahan baru: filter berdasarkan tanggal, mesin, dan status
    public function filterJadwal($tanggal = null, $mesin = null, $status = null) {
        $this->db->from('jadwalmesin');

        if ($tanggal) {
            $this->db->where('DATE(waktu)', $tanggal);
        }

        if ($mesin) {
            $this->db->where('mesin', $mesin);
        }

        if ($status) {
            $this->db->where('status', $status);
        }

        $this->db->order_by('waktu', 'DESC');
        return $this->db->get()->result();
    }

    public function update($id, $data) {
    $this->db->where('id', $id);
    return $this->db->update('jadwalmesin', $data);
    }

    public function getMesinReady() {
    $subquery = $this->db->select_max('waktu')
                         ->group_by('mesin')
                         ->get_compiled_select('jadwalmesin');

    $this->db->select('*');
    $this->db->from('jadwalmesin');
    $this->db->where('status', 'Ready');
    $this->db->where('waktu IN (' . $subquery . ')', null, false);
    $this->db->order_by('mesin', 'ASC');

    return $this->db->get()->result();
    }


}
