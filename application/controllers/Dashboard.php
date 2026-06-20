<?php
defined('BASEPATH') or exit('Tidak bisa akses langsung');

class Dashboard extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library(['session', 'form_validation']);
		$this->load->model('M_mahasiswa');
		$this->load->model('M_matkul');
		$this->load->model('M_dosen');
		$this->load->model('M_buku');
		// Proteksi Dasar: Harus Login
		if (!$this->session->userdata('logged_in')) {
			redirect('auth');
		}
	}


	public function index()
	{
		$role_id = $this->session->userdata('role_id');
		if ($role_id == 1) {
			$this->halaman_admin();
		} elseif ($role_id == 2) {
			$this->halaman_baak();
		} else if ($role_id == 3) {
			$this->halaman_mahasiswa();
		} else if ($role_id == 4) {
			$this->halaman_dosen();
		} else {
			redirect('auth');
		}
	}

	private function halaman_admin()
	{
		$data['isi_konten'] = 'admin/view_dashboard';
		$data['title'] = 'Halaman Admin';
		$this->load->view('layout/template', $data);
	}

	private function halaman_baak()
	{
		$data['isi_konten'] = 'baak/view_dashboard';
		$data['title'] = 'Halaman Admin';
		$this->load->view('layout/template', $data);
	}

	private function halaman_mahasiswa()
	{
		$data['isi_konten'] = 'baak/view_dashboard';
		$data['title'] = 'Halaman Admin';
		$this->load->view('layout/template', $data);
	}
	private function halaman_dosen()
	{
		$data['isi_konten'] = 'baak/view_dashboard';
		$data['title'] = 'Halaman Admin';
		$this->load->view('layout/template', $data);
	}

	public function data_mahasiswa()
	{
		$data['mahasiswa'] = $this->M_mahasiswa->ambil_semua_data();
		$data['title'] = 'Kelola Data Mahasiswa';
		$data['isi_konten'] = 'baak/mahasiswa_index';
		$this->load->view('layout/template', $data);
	}

	public function data_matkul()
	{
		$data['matakuliah'] = $this->M_matkul->ambil_semua_data();
		$data['title'] = 'Kelola data Matakuliah';
		$data['isi_konten'] = 'baak/matkul_index';
		$this->load->view('layout/template', $data);
	}
	public function data_dosen()
	{
		$data['dosen'] = $this->M_dosen->ambil_semua_data();
		$data['title'] = 'Kelola data Dosen';
		$data['isi_konten'] = 'baak/dosen_index';
		$this->load->view('layout/template', $data);
	}

	public function tambah_mhs()
	{
		$data['title'] = 'Tambah Mahasiswa';
		$data['isi_konten'] = 'baak/tambah_mahasiswa';
		$this->load->view('layout/template', $data);
	}

	public function tambah_matkul()
	{
		$data['title'] = 'Tambah Matakuliah';
		$data['isi_konten'] = 'baak/tambah_matkul';
		$this->load->view('layout/template', $data);
	}
	public function tambah_dosen()
	{
		$data['title'] = 'Tambah Dosen';
		$data['isi_konten'] = 'baak/tambah_dosen';
		$this->load->view('layout/template', $data);
	}
	public function proses_tambah_mhs()
	{
		if ($this->session->userdata('role_id') != 2) redirect('dashboard');

		$npm  = $this->input->post('npm');
		$nama = $this->input->post('nama');

		// Konfigurasi Upload Gambar
		$config['upload_path']   = './assets/foto/';
		$config['allowed_types'] = 'jpg|png|jpeg';
		$config['max_size']      = 2048; // 2MB
		$config['file_name']     = 'mhs_' . $npm;

		$this->load->library('upload', $config);

		if (!$this->upload->do_upload('foto')) {
			// Jika upload gagal
			$this->session->set_flashdata('error', $this->upload->display_errors());
			redirect('dashboard/tambah_mahasiswa');
		} else {
			// Jika upload berhasil
			$foto_data = $this->upload->data();
			$data = [
				'npm'  => $npm,
				'nama' => $nama,
				'foto' => $foto_data['file_name']
			];

			$this->M_mahasiswa->tambah_data($data);
			$this->session->set_flashdata('success', 'Data Mahasiswa Berhasil Ditambahkan!');
			redirect('dashboard/data_mahasiswa');
		}
	}

	public function proses_tambah_dosen()
	{
		if ($this->session->userdata('role_id') != 2) redirect('dashboard');

		$nidn = $this->input->post('nidn');
		$nama = $this->input->post('nama');

		$data = [
			'nidn' => $nidn,
			'nama' => $nama
		];

		$this->M_dosen->tambah_data($data);
		$this->session->set_flashdata('success', 'Data Dosen Berhasil Ditambahkan!');
		redirect('dashboard/data_dosen');
	}
	public function proses_tambah_matkul()
	{
		if ($this->session->userdata('role_id') != 2) redirect('dashboard');

		$kode_matkul = $this->input->post('kode_matkul');
		$nama_matkul = $this->input->post('nama_matkul');
		$sks = $this->input->post('sks');
		$semester = $this->input->post('semester');

		$data = [
			'kode_matkul' => $kode_matkul,
			'nama_matkul' => $nama_matkul,
			'sks' => $sks,
			'semester' => $semester
		];

		$this->M_matkul->tambah_data($data);
		$this->session->set_flashdata('success', 'Data Matakuliah Berhasil Ditambahkan!');
		redirect('dashboard/data_matkul');
	}

	public function edit_mhs($npm)
	{
		if ($this->session->userdata('role_id') != 2) redirect('dashboard');

		$data['mhs'] = $this->M_mahasiswa->ambil_data($npm);
		if (!$data['mhs']) {
			$this->session->set_flashdata('error', 'Data mahasiswa tidak ditemukan.');
			redirect('dashboard/data_mahasiswa');
		}

		$data['title'] = 'Edit Mahasiswa';
		$data['isi_konten'] = 'baak/edit_mahasiswa';
		$this->load->view('layout/template', $data);
	}
	public function edit_dosen($nidn)
	{
		if ($this->session->userdata('role_id') != 2) redirect('dashboard');

		$data['dosen'] = $this->M_dosen->ambil_data($nidn);
		if (!$data['dosen']) {
			$this->session->set_flashdata('error', 'Data dosen tidak ditemukan.');
			redirect('dashboard/data_dosen');
		}

		$data['title'] = 'Edit Dosen';
		$data['isi_konten'] = 'baak/edit_dosen';
		$this->load->view('layout/template', $data);
	}
	public function edit_matkul($kode_matkul)
	{
		if ($this->session->userdata('role_id') != 2) redirect('dashboard');

		$data['matkul'] = $this->M_matkul->ambil_data($kode_matkul);
		if (!$data['matkul']) {
			$this->session->set_flashdata('error', 'Data matakuliah tidak ditemukan.');
			redirect('dashboard/data_matkul');
		}

		$data['title'] = 'Edit Matakuliah';
		$data['isi_konten'] = 'baak/edit_matkul';
		$this->load->view('layout/template', $data);
	}

	public function proses_edit_matkul()
	{
		if ($this->session->userdata('role_id') != 2) redirect('dashboard');

		$kode_matkul = $this->input->post('kode_matkul');
		$update_data = [
			'nama_matkul' => $this->input->post('nama_matkul'),
			'sks' => $this->input->post('sks'),
			'semester' => $this->input->post('semester')
		];

		$this->M_matkul->update_data($kode_matkul, $update_data);

		$this->session->set_flashdata('success', 'Data berhasil diupdate!');
		redirect('dashboard/data_matkul');
	}
	public function proses_edit_mhs()
	{
		if ($this->session->userdata('role_id') != 2) redirect('dashboard');

		$npm = $this->input->post('npm');
		$foto_lama = $this->input->post('foto_lama');
		$update_data = ['nama' => $this->input->post('nama')];

		if (!empty($_FILES['foto']['name'])) {
			$config['upload_path']   = './assets/foto/';
			$config['allowed_types'] = 'jpg|png|jpeg';
			$config['max_size']      = 2048;
			$config['file_name']     = 'mhs_' . $npm . '_' . time();

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('foto')) {
				$foto_baru = $this->upload->data('file_name');
				if ($foto_lama != 'default.jpg') {
					unlink(FCPATH . 'assets/foto/' . $foto_lama);
				}
				$this->db->set('foto', $foto_baru);
			}
		}
		$this->M_mahasiswa->update_data($npm, $update_data);

		$this->session->set_flashdata('success', 'Data berhasil diupdate!');
		redirect('dashboard/data_mahasiswa');
	}
	public function proses_edit_dosen()
	{
		if ($this->session->userdata('role_id') != 2) redirect('dashboard');

		$nidn = $this->input->post('nidn');
		$foto_lama = $this->input->post('foto_lama');
		$update_data = ['nama' => $this->input->post('nama')];

		if (!empty($_FILES['foto']['name'])) {
			$config['upload_path']   = './assets/foto/';
			$config['allowed_types'] = 'jpg|png|jpeg';
			$config['max_size']      = 2048;
			$config['file_name']     = 'dosen_' . $nidn . '_' . time();

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('foto')) {
				$foto_baru = $this->upload->data('file_name');
				if ($foto_lama != 'default.jpg') {
					unlink(FCPATH . 'assets/foto/' . $foto_lama);
				}
				$this->db->set('foto', $foto_baru);
			}
		}
		$this->M_dosen->update_data($nidn, $update_data);

		$this->session->set_flashdata('success', 'Data berhasil diupdate!');
		redirect('dashboard/data_dosen');
	}

	public function hapus_mhs($npm)
	{
		if ($this->session->userdata('role_id') != 2) redirect('dashboard');

		$mhs = $this->M_mahasiswa->ambil_data($npm);
		if ($mhs->foto != 'default.jpg') {
			unlink(FCPATH . 'assets/foto/' . $mhs->foto);
		}

		$this->M_mahasiswa->hapus_data($npm);
		$this->session->set_flashdata('success', 'Data berhasil dihapus!');
		redirect('dashboard/data_mahasiswa');
	}

	//ini untuk format Microsoft Excel (.xls)	
	public function export_excel()
	{
		$data['title'] = 'Laporan Data Mahasiswa';
		$data['mahasiswa'] = $this->M_mahasiswa->ambil_semua_data();
		$data['isi_konten'] = 'baak/mahasiswa_index';
		$this->load->view('baak/excel', $data);
	}
	public function export_excel_single($parameter)
	{
		$data['title'] = 'Laporan Data Mahasiswa';
		$data['mahasiswa'] = $this->M_mahasiswa->ambil_data($parameter);
		$data['isi_konten'] = 'baak/mahasiswa_index';
		$this->load->view('baak/excel', $data);
	}

	// ini untuk format Open Document Spreadsheet (ODS atau .ods)
	public function export_spreadsheet()
	{
		$data['title'] = 'Laporan Data Mahasiswa';
		$data['mahasiswa'] = $this->M_mahasiswa->ambil_semua_data();
		$data['isi_konten'] = 'baak/mahasiswa_index';
		$this->load->view('baak/spread', $data);
	}

// export pdf
	public function export_pdf()
{
$this->load->library('mypdfgenerator');
$data['title'] = "Data Mahasiswa";
$data['mahasiswa'] = $this->M_mahasiswa->ambil_semua_data();
$this->mypdfgenerator->generate('baak/laporan_pdf',$data);
}
public function print_mahasiswa($param)
{
$this->load->library('mypdfgenerator');
$data['title'] = "Detail Mahasiswa";
$data['mahasiswa'] = $this->M_mahasiswa->ambil_data($param);
$this->mypdfgenerator->generate('baak/print_mahasiswa',$data);
}

// ini untuk QR Code
public function qrcode($npm)
{
$data['mahasiswa'] = $this->M_mahasiswa->ambil_data($npm);
$this->load->view('baak/qrcode',$data);
}
	public function hapus_dosen($nidn)
	{
		if ($this->session->userdata('role_id') != 2) redirect('dashboard');

		$dosen = $this->M_dosen->ambil_data($nidn);
		if ($dosen->foto != 'default.jpg') {
			unlink(FCPATH . 'assets/foto/' . $dosen->foto);
		}

		$this->M_dosen->hapus_data($nidn);
		$this->session->set_flashdata('success', 'Data berhasil dihapus!');
		redirect('dashboard/data_dosen');
	}
	public function hapus_matkul($kode_matkul)
	{
		if ($this->session->userdata('role_id') != 2) redirect('dashboard');

		$matkul = $this->M_matkul->ambil_data($kode_matkul);

		$this->M_matkul->hapus_data($kode_matkul);
		$this->session->set_flashdata('success', 'Data berhasil dihapus!');
		redirect('dashboard/data_matkul');
	}

    // FITUR KELOLA DATA BUKU

    // 1. Menampilkan Data Buku
    public function data_buku()
    {
        $data['buku'] = $this->M_buku->ambil_semua_data();
        $data['title'] = 'Kelola Data Buku';
        $data['isi_konten'] = 'baak/buku_index';
        $this->load->view('layout/template', $data);
    }

    // 2. Form Tambah Buku
    public function tambah_buku()
    {
        $data['title'] = 'Tambah Buku';
        $data['isi_konten'] = 'baak/tambah_buku';
        $this->load->view('layout/template', $data);
    }

    // 3. Proses Tambah Buku
    public function proses_tambah_buku()
    {
        if ($this->session->userdata('role_id') != 2) redirect('dashboard');

        $data = [
            'kode_buku' => $this->input->post('kode_buku'),
            'judul'     => $this->input->post('judul'),
            'penulis'   => $this->input->post('penulis'),
            'penerbit'  => $this->input->post('penerbit')
        ];

        $this->M_buku->tambah_data($data);
        $this->session->set_flashdata('success', 'Data Buku Berhasil Ditambahkan!');
        redirect('dashboard/data_buku');
    }

    // 4. Form Edit Buku
    public function edit_buku($kode_buku)
    {
        if ($this->session->userdata('role_id') != 2) redirect('dashboard');

        $data['buku'] = $this->M_buku->ambil_data($kode_buku);
        if (!$data['buku']) {
            $this->session->set_flashdata('error', 'Data buku tidak ditemukan.');
            redirect('dashboard/data_buku');
        }

        $data['title'] = 'Edit Buku';
        $data['isi_konten'] = 'baak/edit_buku';
        $this->load->view('layout/template', $data);
    }

    // 5. Proses Edit Buku
    public function proses_edit_buku()
    {
        if ($this->session->userdata('role_id') != 2) redirect('dashboard');

        $kode_buku = $this->input->post('kode_buku');
        $update_data = [
            'judul'    => $this->input->post('judul'),
            'penulis'  => $this->input->post('penulis'),
            'penerbit' => $this->input->post('penerbit')
        ];

        $this->M_buku->update_data($kode_buku, $update_data);
        $this->session->set_flashdata('success', 'Data buku berhasil diupdate!');
        redirect('dashboard/data_buku');
    }

    // 6. Hapus Data Buku
    public function hapus_buku($kode_buku)
    {
        if ($this->session->userdata('role_id') != 2) redirect('dashboard');

        $this->M_buku->hapus_data($kode_buku);
        $this->session->set_flashdata('success', 'Data buku berhasil dihapus!');
        redirect('dashboard/data_buku');
    }

    // ==========================================
    // BAGIAN EXPORT BUKU (Spreadsheet & PDF)
    // ==========================================

    // 7. Export ke Spreadsheet (ODS)
    public function export_spreadsheet_buku()
    {
        $data['title'] = 'Laporan Data Buku';
        $data['buku'] = $this->M_buku->ambil_semua_data();
        $this->load->view('baak/spread_buku', $data); // arahkan ke view khusus cetak spreadsheet
    }

    // 8. Export ke PDF
    public function export_pdf_buku()
    {
        $this->load->library('mypdfgenerator');
        $data['title'] = "Laporan Data Buku";
        $data['buku'] = $this->M_buku->ambil_semua_data();
        $this->mypdfgenerator->generate('baak/laporan_pdf_buku', $data); // arahkan ke view khusus cetak pdf
    }
}
