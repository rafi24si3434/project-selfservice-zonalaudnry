<?php
class Pelanggan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('PelangganModel');
        $this->load->model('BookingModel');
    }

    public function login() {
        $this->load->view('pelanggan/login');
    }

    public function prosesLogin() {
        $nama = $this->input->post('nama', true);
        $password = $this->input->post('password', true);
        $pelanggan = $this->PelangganModel->getByNama($nama);

        if ($pelanggan && password_verify($password, $pelanggan->password)) {
            $this->session->set_userdata('pelanggan', $pelanggan);
            echo json_encode([
                'status' => 'success',
                'message' => 'Selamat datang, ' . $pelanggan->nama,
                'redirect' => site_url('pelanggan/dashboard')
            ]);
        } else {
            // Fallback for old MD5 accounts
            if ($pelanggan && $pelanggan->password === md5($password)) {
                $this->session->set_userdata('pelanggan', $pelanggan);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Selamat datang (MD5), ' . $pelanggan->nama . '! Silakan perbarui password Anda.',
                    'redirect' => site_url('pelanggan/dashboard')
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Nama atau password salah!'
                ]);
            }
        }
    }


    public function dashboard() {
        if (!$this->session->userdata('pelanggan')) {
            redirect('pelanggan/login');
        }

        $this->load->view('pelanggan/dashboard');
    }

    public function riwayat() {
        if (!$this->session->userdata('pelanggan')) {
            redirect('pelanggan/login');
        }

        $id_pelanggan = $this->session->userdata('pelanggan')->id_pelanggan;
        $data['riwayat'] = $this->BookingModel->getByPelanggan($id_pelanggan);

        $this->load->view('booking/riwayat_booking', $data);
    }

    public function logout() {
        $this->session->unset_userdata('pelanggan');
        $this->session->set_flashdata('sukses_logout', 'Anda telah logout.');
        redirect('pelanggan/login');
    }

    public function register() {
        $this->load->view('pelanggan/register');
    }

    public function prosesRegister() {
        $data = [
            'nama'     => $this->input->post('nama'),
            'no_hp'    => $this->input->post('no_hp'),
            'alamat'   => $this->input->post('alamat'),
            'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT)
        ];

        $this->PelangganModel->insertPelanggan($data);
        $this->session->set_flashdata('sukses', 'Berhasil daftar, silakan login!');
        redirect('pelanggan/login');
    }

}
