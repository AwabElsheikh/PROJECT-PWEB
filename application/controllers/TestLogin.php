<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TestLogin extends CI_Controller {

	public function index()
	{
		$this->load->database();
		$this->load->library('session');
		$this->load->model('User_model', 'model');
		
		echo "<h2>Simulating Login Process</h2>";
		
		// Simulate login
		$username = 'admin';
		$password = 'admin124';
		
		$cek = $this->model->get_by($username)->row_array();
		
		if($cek) {
			echo "<h3>User Found</h3>";
			echo "Username: " . $cek['username'] . "<br>";
			echo "Role ID: " . $cek['role_id'] . "<br>";
			
			if(password_verify($password, $cek['password'])) {
				echo "<h3>✅ Password Verified!</h3>";
				
				$data = [
					'masuk'		=> true,
					'username'	=> $cek['username'],
					'nama'		=> $cek['nama'],
					'level'		=> $cek['role_id']
				];
				
				$this->session->set_userdata($data);
				
				echo "<h3>Session Set:</h3>";
				echo "<pre>";
				print_r($this->session->userdata());
				echo "</pre>";
				
				echo "<h3>Redirect Logic:</h3>";
				if($cek['role_id']=='1'){
					echo "Should redirect to: admin/dashboard<br>";
					echo "<a href='" . base_url('admin/dashboard') . "'>Click here to go to dashboard</a>";
				}else{
					echo "Should redirect to: user<br>";
				}
			} else {
				echo "<h3>❌ Password does NOT match!</h3>";
			}
		} else {
			echo "<h3>❌ User not found!</h3>";
		}
	}
}
