<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_model extends CI_Model {

	private $table = 'menu';

	public $id_menu;
	public $kode_menu;
	public $type;
	public $picture;
	public $name_menu;
	public $price;
	public $description;
	public $status;


		public function rule()
		{
			return [
				['field' 	=> 'kode_menu',
				 'label'	=> 'Kode Menu',
				 'rules'	=> 'required',
				 'errors'	=> array(
				 				'required' => '<b>%s</b> tidak boleh kosong!'
				 				)],

				['field' 	=> 'nama_menu',
				 'label'	=> 'Nama Menu',
				 'rules'	=> 'required',
				 'errors'	=> array(
				 				'required' => '<b>%s<b/> tidak boleh kosong!'
				 				)],

				['field' 	=> 'harga',
				 'label'	=> 'Harga',
				 'rules'	=> 'required',
				 'errors'	=> array(
				 				'required' => '<b>%s</b> tidak boleh kosong!'
				 				)], 

				['field' 	=> 'deskripsi',
				 'label'	=> 'Deskripsi',
				 'rules'	=> 'required',
				 'errors' 	=> array(
				 				'required' => '<b>%s</b> tidak boleh kosong!'
				 				)],
			];
		}


		public function get_all_data()
		{
			return $this->db->get($this->table)->result();
		}

		public function get_data_tersedia()
		{
			return $this->db->get_where($this->table, array('status'=> '1'))->result();
		}

		public function get_data_by_id($where)
		{
			return $this->db->get_where($this->table, array('kode_menu'=> $where))->result();
		}

		public function DataById($where)
		{
			return $this->db->get_where($this->table, array('kode_menu'=> $where))->row();
		}

		public function newGetData($where)
		{
			$hsl=$this->db->query("SELECT * FROM menu where kode_menu='$where'");
			return $hsl;
		}

		public function getByType($where)
		{
			return $this->db->get_where($this->table, array('type'=>$where, 'status'=>'1'));
		}

		public function delete($pk)
		{
			$this->db->delete($this->table, array('kode_menu' => $pk));
		}

		public function save()
		{

			$post = $this->input->post();
			$this->id_menu      = null;
			$this->kode_menu 	= $post['kode_menu'];
			$this->type 		= isset($post['jenis']) ? strtolower($post['jenis']) : 'makanan';
			
			$uploaded = $this->upload();
			if ($uploaded == "default.jpg") {
				// Try to find if a file with this code already exists in the menu folder
				$found = $this->findExistingImage($this->kode_menu);
				$this->picture = ($found) ? $found : $uploaded;
			} else {
				$this->picture = $uploaded;
			}

			$this->name_menu	= $post['nama_menu'];
			$this->price 		= $post['harga'];
			$this->description	= $post['deskripsi'];
			$this->status 		= 1;

			$this->db->insert($this->table, $this);
		}

		public function update()
		{
			$post = $this->input->post();
			$this->id_menu	 	= $post['id_menu'];
			$this->kode_menu 	= $post['kode_menu'];
			$this->type 		= isset($post['jenis']) ? strtolower($post['jenis']) : (isset($post['OldType']) ? $post['OldType'] : 'makanan');

			if(!empty($_FILES['image']['name'])){
				$uploaded = $this->upload();
				$this->picture = ($uploaded != "default.jpg") ? $uploaded : $post['OldImage'];
			} else {
				// Check if we can find an image for this code if current is default
				if ($post['OldImage'] == "default.jpg") {
					$found = $this->findExistingImage($this->kode_menu);
					$this->picture = ($found) ? $found : $post['OldImage'];
				} else {
					$this->picture = $post['OldImage'];
				}
			}

			$this->name_menu	= $post['nama_menu'];
			$this->price 		= $post['harga'];
			$this->description	= $post['deskripsi'];
			$this->status 		= $post['status'];

			$this->db->update($this->table, $this, array('kode_menu'=>$post['kode_menu']));
		}

		

		

		private function upload()
		{
			
			$config['upload_path'] 		= './assets/upload/menu/';
			$config['allowed_types'] 	= 'jpeg|jpg|png|webp';
			$config['file_name']		= $this->kode_menu;
			$config['overwrite']		= true;
			$config['max_size']  		= '13032';
			$config['remove_spaces']	= TRUE;
			
			$this->load->library('upload', $config);
			
			if ( $this->upload->do_upload('image')){
				return $this->upload->data('file_name');
			} else {
				$error = $this->upload->display_errors('', '');
				log_message('error', 'Menu upload error: ' . $error);
			}
				return "default.jpg";
		}

		private function findExistingImage($code)
		{
			$extensions = ['jpg', 'jpeg', 'png', 'webp', 'JPG', 'PNG', 'JPEG'];
			$path = FCPATH . 'assets/upload/menu/';
			foreach ($extensions as $ext) {
				if (file_exists($path . $code . '.' . $ext)) {
					return $code . '.' . $ext;
				}
			}
			return false;
		}



		public function object($id_menu, $kode_menu, $type, $picture, $name_menu, $price, $description, $status)
		{
			$data = array(
				'id_menu'		=> $id_menu,
				'kode_menu'		=> $kode_menu,
				'type'			=> $type,
				'picture'		=> $picture,
				'name_menu'		=> $name_menu,
				'price'			=> $price,
				'description'	=> $description,
				'status' 		=> $status

			);
			return $data;
		}



}

/* End of file Menu_model.php */
/* Location: ./application/models/Menu_model.php */