<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ResetAdmin extends CI_Controller {

	public function index()
	{
		$this->load->database();
		
		echo "<h2>Resetting Admin Password</h2>";
		
		// Delete old admin and recreate
		$this->db->where('username', 'admin');
		$this->db->delete('user');
		
		// Create new admin with password 'admin124'
		$hash = password_hash('admin124', PASSWORD_DEFAULT);
		
		$data = [
			'nama' => 'Admin',
			'username' => 'admin',
			'password' => $hash,
			'role_id' => '1',
			'created_at' => date('Y-m-d H:i:s')
		];
		
		$this->db->insert('user', $data);
		
		echo "✅ Admin user reset!<br><br>";
		echo "<strong>Username:</strong> admin<br>";
		echo "<strong>Password:</strong> admin124<br><br>";
		
		// Verify
		echo "<h3>Verification:</h3>";
		echo "Password verify test: " . (password_verify('admin124', $hash) ? '✅ SUCCESS' : '❌ FAILED') . "<br><br>";
		
		echo "<a href='" . base_url('admin/login') . "'>Go to Login</a>";
	}
}
