<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BookingModel extends CI_Model {

    // ✅ Ambil semua data booking untuk admin (join pelanggan)
    public function getAllBooking() {
        return $this->db->select('booking.*, pelanggan.nama')
                        ->from('booking')
                        ->join('pelanggan', 'booking.id_pelanggan = pelanggan.id_pelanggan')
                        ->order_by('booking.tanggal_booking', 'DESC') // pastikan kolomnya sesuai
                        ->get()
                        ->result();
    }

    // ✅ Ambil data booking berdasarkan ID pelanggan
    public function getByPelanggan($id_pelanggan) {
        return $this->db->where('id_pelanggan', $id_pelanggan)
                        ->order_by('tanggal_booking', 'DESC')
                        ->get('booking')
                        ->result();
    }

    // ✅ Ambil satu booking berdasarkan ID booking
    public function getById($id) {
        if ($this->db->field_exists('id_booking', 'booking')) {
            return $this->db->get_where('booking', ['id_booking' => $id])->row();
        } else {
            return $this->db->get_where('booking', ['id' => $id])->row(); // fallback
        }
    }

    // ✅ Tambah booking baru
    public function insertBooking($data) {
        return $this->db->insert('booking', $data);
    }

    // ✅ Upload bukti pembayaran + update status
    public function uploadBukti($id, $filename) {
        $update = [
            'bukti_pembayaran'   => $filename,
            'status_pembayaran'  => 'sudah',
            'status_verifikasi'  => 'pending'
        ];

        if ($this->db->field_exists('id_booking', 'booking')) {
            return $this->db->update('booking', $update, ['id_booking' => $id]);
        } else {
            return $this->db->update('booking', $update, ['id' => $id]);
        }
    }

    // ✅ Admin update status verifikasi booking
    public function updateStatusVerifikasi($id, $status) {
        $whereKey = $this->db->field_exists('id_booking', 'booking') ? 'id_booking' : 'id';
        return $this->db->update('booking', ['status_verifikasi' => $status], [$whereKey => $id]);
    }

    // ✅ Ambil booking berdasarkan tanggal
    public function getByTanggal($tanggal) {
        return $this->db->where('tanggal', $tanggal)->get('booking')->result();
    }

    // ✅ Cek daftar booking untuk setiap mesin per tanggal
    public function getBookedMesinByTanggal($tanggal) {
        $result = $this->db->select('mesin, jam')
                           ->where('tanggal', $tanggal)
                           ->where('status_verifikasi !=', 'ditolak')
                           ->get('booking')
                           ->result();

        $booked = [];
        foreach ($result as $row) {
            $booked[$row->mesin][$row->jam] = true;
        }
        return $booked;
    }

    // ✅ Dapatkan semua jam yang telah dibooking untuk mesin tertentu di tanggal tertentu (kecuali yang ditolak)
    public function getBookedTimesByMesinAndTanggal($mesin, $tanggal) {
        return $this->db->select('jam')
                        ->from('booking')
                        ->where('mesin', $mesin)
                        ->where('tanggal', $tanggal)
                        ->where('status_verifikasi !=', 'ditolak')
                        ->get()
                        ->result_array();
    }

    // ✅ Cek apakah slot mesin pada tanggal dan jam tertentu sudah dibooking (kecuali yang ditolak)
    public function checkIsBooked($mesin, $tanggal, $jam) {
        $count = $this->db->where('mesin', $mesin)
                          ->where('tanggal', $tanggal)
                          ->where('jam', $jam)
                          ->where('status_verifikasi !=', 'ditolak')
                          ->count_all_results('booking');
        return $count > 0;
    }

    // ✅ (Opsional) Ambil booking pelanggan terakhir (bisa untuk fitur dashboard pelanggan)
    public function getLastBookingByPelanggan($id_pelanggan) {
        return $this->db->where('id_pelanggan', $id_pelanggan)
                        ->order_by('tanggal_booking', 'DESC')
                        ->limit(1)
                        ->get('booking')
                        ->row();
    }

    public function updateBooking($id, $data) {
    $this->db->where('id', $id);
    return $this->db->update('booking', $data);
    }

}
