<?php
	class M_dosen extends CI_Model
	{
		public function ambil_semua_data()
		{
			return $this->db->get('dosen')->result();
		}
		
		public function ambil_data($nidn)
		{
			return $this->db->get_where('dosen',['nidn' => $nidn])->row();
		}
		
		public function tambah_data($data)
		{
			return $this->db->insert('dosen',$data);
		}
		
		public function update_data($nidn,$data)
		{
			$this->db->where('nidn',$nidn);
			return $this->db->update('dosen',$data);
		}
		
		public function hapus_data($nidn)
		{
			return $this->db->delete('dosen', ['nidn' => $nidn]);
		}
	}

?>
