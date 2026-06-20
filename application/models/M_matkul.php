<?php
	class M_matkul extends CI_Model
	{
		public function ambil_semua_data()
		{
			return $this->db->get('matakuliah')->result();
		}
		
		public function ambil_data($kode_matkul)
		{
			return $this->db->get_where('matakuliah',['kode_matkul' => $kode_matkul])->row();
		}
		
		public function tambah_data($data)
		{
			return $this->db->insert('matakuliah',$data);
		}
		
		public function update_data($kode_matkul,$data)
		{
			$this->db->where('kode_matkul',$kode_matkul);
			return $this->db->update('matakuliah',$data);
		}
		
		public function hapus_data($kode_matkul)
		{
			return $this->db->delete('matakuliah', ['kode_matkul' => $kode_matkul]);
		}
	}

?>
