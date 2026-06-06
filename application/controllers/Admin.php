<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('AdminModel');
        $this->load->model('BookingModel');
        $this->load->model('JadwalMesinModel');

        if (!in_array($this->router->method, ['login', 'prosesLogin', 'register', 'prosesRegister']) && !$this->session->userdata('admin')) {
            redirect('admin/login');
        }
    }

    // ---------------- LOGIN ----------------
    public function login() {
        $this->load->view('admin/login');
    }

    public function prosesLogin() {
        $username = $this->input->post('username', true);
        $password = $this->input->post('password', true);
        $admin = $this->AdminModel->getByUsername($username);

        if ($admin && password_verify($password, $admin->password)) {
            $this->session->set_userdata('admin', $admin);
            echo json_encode([
                'status' => 'success',
                'message' => 'Selamat datang, ' . $admin->username . '!',
                'redirect' => site_url('admin/dashboard')
            ]);
        } else {
            // Fallback for old MD5 accounts just in case, but warn them
            if ($admin && $admin->password === md5($password)) {
                $this->session->set_userdata('admin', $admin);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Selamat datang (MD5), ' . $admin->username . '! Silakan perbarui password Anda.',
                    'redirect' => site_url('admin/dashboard')
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Username atau password salah!'
                ]);
            }
        }

        exit;
    }

    public function logout() {
        $this->session->unset_userdata('admin');
        $this->session->set_flashdata('sukses', 'Berhasil logout.');
        redirect('admin/login');
    }

    // ---------------- DASHBOARD ----------------
    public function dashboard() {
        $data['booking'] = $this->BookingModel->getAllBooking();
        $data['notif'] = $this->session->flashdata('sukses');
        $this->load->view('admin/dashboard', $data);
    }

    // ---------------- REGISTRASI ADMIN ----------------
    public function register() {
        $this->load->view('admin/register');
    }

    // Admin::prosesRegister
public function prosesRegister()
{
    $username = $this->input->post('username', true);
    $password = password_hash($this->input->post('password', true), PASSWORD_BCRYPT);

    if ($this->AdminModel->usernameExists($username)) {
        $res = ['status'=>'error','message'=>'Username sudah digunakan!'];
    } else {
        $this->AdminModel->insert(['username'=>$username,'password'=>$password]);
        $res = ['status'=>'success','message'=>'Akun admin berhasil dibuat!','redirect'=>site_url('admin/login')];
    }

    // ===== response handling =====
    if ($this->input->is_ajax_request()) {
        echo json_encode($res);                 // dipakai JS
        return;
    }
    // non‑AJAX
    if ($res['status']==='success'){
        $this->session->set_flashdata('sukses', $res['message']);
        redirect('admin/login');
    } else {
        $this->session->set_flashdata('error', $res['message']);
        redirect('admin/register');
    }
}

    // ---------------- VERIFIKASI BOOKING ----------------
    public function verifikasi() {
        $id = $this->input->post('id_booking');
        $aksi = $this->input->post('aksi');
        $status = ($aksi === 'verifikasi') ? 'diterima' : 'ditolak';

        $this->BookingModel->updateStatusVerifikasi($id, $status);
        $this->session->set_flashdata('sukses', 'Status verifikasi diperbarui.');
        redirect('admin/dashboard');
    }

    // ---------------- MESIN ----------------
    public function jadwalMesin() {
        $tanggal = $this->input->get('tanggal');
        $mesin   = $this->input->get('mesin');
        $status  = $this->input->get('status');

        $data['jadwal'] = $this->JadwalMesinModel->filterJadwal($tanggal, $mesin, $status);
        $this->load->view('admin/jadwalmesin', $data);
    }

    public function tambahKeteranganMesin() {
        $data = [
            'mesin' => $this->input->post('mesin'),
            'status' => $this->input->post('status'),
            'waktu' => date('Y-m-d H:i:s')
        ];

        $result = $this->JadwalMesinModel->insert($data);

        echo json_encode([
            'status' => $result ? 'success' : 'error',
            'message' => $result ? 'Status mesin berhasil disimpan.' : 'Gagal menyimpan status mesin.'
        ]);
    }

    public function ubahStatusMesin($id) {
        $data = [
            'mesin' => $this->input->post('mesin'),
            'status' => $this->input->post('status'),
            'waktu' => date('Y-m-d H:i:s')
        ];

        $result = $this->JadwalMesinModel->update($id, $data);

        echo json_encode([
            'status' => $result ? 'success' : 'error',
            'message' => $result ? 'Status mesin berhasil diperbarui.' : 'Gagal memperbarui status mesin.'
        ]);
    }

    public function ubahStatusMesinRedirect($id, $status) {
        $this->JadwalMesinModel->updateStatusMesin($id, $status);
        $this->session->set_flashdata('sukses', 'Status mesin diperbarui.');
        redirect('admin/jadwalMesin');
    }

    public function mesin() {
        $data['jadwal'] = $this->JadwalMesinModel->getLatestStatusPerMesin();
        $this->load->view('admin/mesin_admin', $data);
    }

    public function editBooking($id) {
        $this->load->model('BookingModel');
        $data['booking'] = $this->BookingModel->getById($id);
        $data['mesin_list'] = $this->JadwalMesinModel->getMesinReady();
        $this->load->view('admin/form_edit_booking', $data);
    }

    public function updateBooking($id) {
        $update = [
            'tanggal' => $this->input->post('tanggal', true),
            'jam'     => $this->input->post('jam', true),
            'mesin'   => $this->input->post('mesin', true)
        ];

        $this->BookingModel->updateBooking($id, $update);
        $this->session->set_flashdata('sukses_update', 'Data booking berhasil diperbarui.');
        redirect('admin/dashboard'); // langsung ke dashboard
    }


}
