<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Chatbot extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // cek login
        if (!$this->session->userdata('role_id')) {
            redirect('auth');
        }
    }
    public function index()
    {
        $data['title'] = 'Chatbot Wahyu Nur Faizin';
        $data['isi_konten'] = 'chatbot/index';
        $this->load->view('layout/template', $data);
    }
    public function send()
    {
        header('Content-Type: application/json');
        $message = trim($this->input->post('message'));
        if (empty($message)) {
            echo json_encode([
                'status' => false,
                'message' => 'Pesan kosong'
            ]);
            return;
        }
        $apiKey = getenv('OPENROUTER_API_KEY');
        if (!$apiKey) {
            $this->output->set_status_header(503);
            echo json_encode([
                'status' => false,
                'message' => 'Layanan chatbot belum dikonfigurasi'
            ]);
            return;
        }

        $model = getenv('OPENROUTER_MODEL') ?: 'openai/gpt-4o-mini';
        //$model = "meta-llama/llama-3.1-8b-instruct:free";
        $data = [
            "model" => $model,
            "messages" => [
                [
                    "role" => "user",
                    "content" => $message
                ]
            ]
        ];
        $jsonData = json_encode($data);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://openrouter.ai/api/v1/chat/completions");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer " . $apiKey,
            "HTTP-Referer: " . base_url(),
            "X-Title: Chatbot Kampus"
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        $result = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($result === false || $curlError !== '') {
            log_message('error', 'OpenRouter request failed: ' . $curlError);
            $this->output->set_status_header(502);
            echo json_encode(['status' => false, 'message' => 'Layanan chatbot tidak dapat dihubungi']);
            return;
        }

        $decoded = json_decode($result, true);
        if ($httpCode < 200 || $httpCode >= 300 || !isset($decoded['choices'][0]['message']['content'])) {
            log_message('error', 'OpenRouter returned HTTP ' . $httpCode);
            $this->output->set_status_header(502);
            echo json_encode(['status' => false, 'message' => 'Layanan chatbot mengembalikan respons yang tidak valid']);
            return;
        }

        echo json_encode([
            'status' => true,
            'message' => $decoded['choices'][0]['message']['content']
        ]);
    }
}
