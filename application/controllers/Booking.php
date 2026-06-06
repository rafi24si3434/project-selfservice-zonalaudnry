<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('BookingModel');
        $this->load->model('JadwalMesinModel');

        if (!$this->session->userdata('pelanggan')) {
            redirect('pelanggan/login');
        }
    }

    // FORM BOOKING
    public function formBooking() {
        $tanggal = $this->input->get('tanggal') ?? date('Y-m-d');
        
        $data['mesin_list'] = $this->JadwalMesinModel->getMesinReady();
        $selectedMesin = $this->input->get('mesin');
        if (empty($selectedMesin) && !empty($data['mesin_list'])) {
            $selectedMesin = $data['mesin_list'][0]->mesin;
        }
        if (empty($selectedMesin)) {
            $selectedMesin = 'Mesin 1';
        }

        $data['tanggal'] = $tanggal;
        $data['selected_m'] = $selectedMesin;

        $bookedTimes = $this->BookingModel->getBookedTimesByMesinAndTanggal($selectedMesin, $tanggal);
        $bookedJam = array_column($bookedTimes, 'jam');

        $jam_list = [];
        $current_timestamp = time();

        for ($h = 8; $h <= 22; $h += 2) {
            $jam = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
            
            // Check if slot datetime is in the past
            $slot_timestamp = strtotime($tanggal . ' ' . $jam);
            if ($slot_timestamp <= $current_timestamp) {
                continue;
            }

            if (!in_array($jam, $bookedJam)) {
                $jam_list[] = $jam;
            }
        }

        $data['jam_list'] = $jam_list;
        $this->load->view('pelanggan/form_booking', $data);
    }

    // SIMPAN BOOKING
    public function simpanBooking() {
        $tanggal = $this->input->post('tanggal', true);
        $mesin = $this->input->post('mesin', true);
        $jam = $this->input->post('jam', true);

        if (empty($tanggal) || empty($mesin) || empty($jam)) {
            $this->session->set_flashdata('error', 'Mohon lengkapi semua data booking.');
            redirect('booking/formBooking?tanggal=' . $tanggal . '&mesin=' . $mesin);
            return;
        }

        // 1. Validasi format jam dan kelipatan 2 jam
        $jam_parts = explode(':', $jam);
        $hour = intval($jam_parts[0]);
        if ($hour % 2 !== 0) {
            $this->session->set_flashdata('error', 'Jam booking hanya tersedia tiap 2 jam.');
            redirect('booking/formBooking?tanggal=' . $tanggal . '&mesin=' . $mesin);
            return;
        }

        // 2. Validasi apakah waktu booking sudah berlalu
        $selected_datetime = strtotime($tanggal . ' ' . $jam);
        if ($selected_datetime <= time()) {
            $this->session->set_flashdata('error', 'Tidak dapat membooking tanggal dan jam yang sudah berlalu.');
            redirect('booking/formBooking?tanggal=' . $tanggal . '&mesin=' . $mesin);
            return;
        }

        // 3. Validasi status mesin (harus Ready)
        $mesin_status = $this->JadwalMesinModel->getStatusMesin($mesin);
        if (!$mesin_status || $mesin_status->status !== 'Ready') {
            $this->session->set_flashdata('error', 'Mesin yang dipilih tidak tersedia atau sedang rusak.');
            redirect('booking/formBooking?tanggal=' . $tanggal . '&mesin=' . $mesin);
            return;
        }

        // 4. Validasi double-booking (apakah sudah dibooking orang lain)
        if ($this->BookingModel->checkIsBooked($mesin, $tanggal, $jam)) {
            $this->session->set_flashdata('error', 'Slot mesin pada jam tersebut sudah dibooking pelanggan lain.');
            redirect('booking/formBooking?tanggal=' . $tanggal . '&mesin=' . $mesin);
            return;
        }

        $data = [
            'id_pelanggan'       => $this->session->userdata('pelanggan')->id_pelanggan,
            'tanggal'            => $tanggal,
            'tanggal_booking'    => date('Y-m-d'),
            'jam'                => $jam,
            'mesin'              => $mesin,
            'waktu_pesan'        => date('Y-m-d H:i:s'),
            'status_pembayaran'  => 'belum',
            'status_verifikasi'  => 'pending'
        ];

        $this->BookingModel->insertBooking($data);
        $id_booking = $this->db->insert_id();

        redirect('booking/uploadBukti/' . $id_booking);
    }

    // RIWAYAT
    public function riwayat() {
        $id = $this->session->userdata('pelanggan')->id_pelanggan;
        $data['riwayat'] = $this->BookingModel->getByPelanggan($id);
        $this->load->view('booking/riwayat_booking', $data);
    }

    // UPLOAD BUKTI
    public function uploadBukti($id) {
        $booking = $this->BookingModel->getById($id);
        if (!$booking) {
            show_404();
            return;
        }

        // Pastikan booking ini milik pelanggan yang sedang login
        $id_pelanggan = $this->session->userdata('pelanggan')->id_pelanggan;
        if ($booking->id_pelanggan != $id_pelanggan) {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403, 'Akses Ditolak');
            return;
        }

        $data['booking'] = $booking;
        $this->load->view('booking/upload_bukti', $data);
    }

    // PROSES UPLOAD BUKTI
    public function prosesUploadBukti($id) {
        $booking = $this->BookingModel->getById($id);
        if (!$booking) {
            show_404();
            return;
        }

        // Pastikan booking ini milik pelanggan yang sedang login
        $id_pelanggan = $this->session->userdata('pelanggan')->id_pelanggan;
        if ($booking->id_pelanggan != $id_pelanggan) {
            show_error('Anda tidak memiliki akses untuk melakukan tindakan ini.', 403, 'Akses Ditolak');
            return;
        }

        $upload_dir = './uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $config['upload_path']   = $upload_dir;
        $config['allowed_types'] = 'jpg|jpeg|png|pdf';
        $config['max_size']      = 10240;
        $config['file_name']     = 'bukti_' . time();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('bukti')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('booking/uploadBukti/' . $id);
        } else {
            $fileData = $this->upload->data();
            $this->BookingModel->uploadBukti($id, $fileData['file_name']);
            $this->session->set_flashdata('upload_sukses', 'Terima kasih sudah membooking. Tunggu admin menverifikasi bukti anda.');
            redirect('booking/riwayat');
        }
    }
}
