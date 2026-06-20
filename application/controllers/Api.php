<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Api extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        header('Content-Type: application/json');
        $allowedOrigin = getenv('API_ALLOWED_ORIGIN') ?: '*';
        header('Access-Control-Allow-Origin: ' . $allowedOrigin);
        header('Access-Control-Allow-Methods: GET, POST');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            $this->output->set_status_header(200);
            exit;
        }
        $this->load->model('M_mahasiswa');
        $this->load->model('M_buku');
        $api_key = getenv('API_KEY');
        if (!$api_key) {
            log_message('error', 'API_KEY environment variable is not configured.');
            $this->output->set_status_header(503);
            echo json_encode([
                'status' => false,
                'message' => 'API belum dikonfigurasi'
            ]);
            exit;
        }
        $headers = $this->input->request_headers();
        $client_key = isset($headers['X-API-KEY']) ? $headers['X-API-KEY'] : (isset($headers['x-api-key']) ? $headers['x-api-key'] : null);
        if (!is_string($client_key) || !hash_equals($api_key, $client_key)) {
            $this->output->set_status_header(401);
            echo json_encode([
                'status' => false,
                'message' => 'Unauthorized: API Key salah atau tidak ditemukan'
            ]);
            exit;
        }
    }
    public function get_data()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->output->set_status_header(405);
            echo json_encode(['status' => false, 'message' => 'Method Not Allowed']);
            return;
        }
        $data = $this->M_mahasiswa->ambil_semua_data();
        echo json_encode([
            'status' => true,
            'message' => 'Data berhasil diambil',
            'data' => $data
        ]);
    }
    public function kirim_data()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->output->set_status_header(405);
            echo json_encode(['status' => false, 'message' => 'Method Not Allowed']);
            return;
        }
        $input = json_decode(file_get_contents('php://input'), true);
        if (!empty($input['npm']) && !empty($input['nama'])) {
            $payload = [
                'npm' => $input['npm'],
                'nama' => $input['nama'],
                'foto' => 'default.jpg'
            ];
            $simpan = $this->M_mahasiswa->tambah_data($payload);
            if ($simpan) {
                echo json_encode(['status' => true, 'message' => 'Data dari pihak luar berhasil disimpan']);
            } else {
                $this->output->set_status_header(500);
                echo json_encode(['status' => false, 'message' => 'Gagal menyimpan data ke database']);
            }
        } else {
            $this->output->set_status_header(400);
            echo json_encode(['status' => false, 'message' => 'Data input tidak lengkap']);
        }
    }


    // Buku API
    public function get_buku()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->output->set_status_header(405);
            echo json_encode(['status' => false, 'message' => 'Method Not Allowed']);
            return;
        }
        $data = $this->M_buku->ambil_semua_data();
        echo json_encode([
            'status' => true,
            'message' => 'Data berhasil diambil',
            'data' => $data
        ]);
    }
    public function kirim_buku()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->output->set_status_header(405);
            echo json_encode(['status' => false, 'message' => 'Method Not Allowed']);
            return;
        }
        $input = json_decode(file_get_contents('php://input'), true);
        if (!empty($input['kode_buku']) && !empty($input['judul'])) {
            $payload = [
                'kode_buku' => $input['kode_buku'],
                'judul' => $input['judul'],
                'penulis' => $input['penulis'],
                'penerbit' => $input['penerbit']
            ];
            $simpan = $this->M_buku->tambah_data($payload);
            if ($simpan) {
                echo json_encode(['status' => true, 'message' => 'Data dari pihak luar berhasil disimpan']);
            } else {
                $this->output->set_status_header(500);
                echo json_encode(['status' => false, 'message' => 'Gagal menyimpan data ke database']);
            }
        } else {
            $this->output->set_status_header(400);
            echo json_encode(['status' => false, 'message' => 'Data input tidak lengkap']);
        }
    }
}
