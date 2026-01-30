<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DebugLogin extends CI_Controller {

	public function index()
	{
		$this->load->database();
		$this->load->library('session');
		
		echo "<h2>Login Debug</h2>";
		
		// Get user from database
		$user = $this->db->get_where('user', ['username' => 'admin'])->row_array();
		
		if($user) {
			echo "<h3>User Found:</h3>";
			echo "<pre>";
			print_r($user);
			echo "</pre>";
			
			// Test password
			echo "<h3>Password Test:</h3>";
			echo "Testing password 'admin': " . (password_verify('admin', $user['password']) ? '✅ MATCH' : '❌ NO MATCH') . "<br>";
			echo "Testing password 'admin124': " . (password_verify('admin124', $user['password']) ? '✅ MATCH' : '❌ NO MATCH') . "<br>";
			echo "Testing password '1234': " . (password_verify('1234', $user['password']) ? '✅ MATCH' : '❌ NO MATCH') . "<br>";
			
			echo "<h3>Role Check:</h3>";
			echo "role_id value: " . $user['role_id'] . "<br>";
			echo "Is Admin (role_id == '1'): " . ($user['role_id'] == '1' ? 'YES' : 'NO') . "<br>";
			
			echo "<h3>Session Data:</h3>";
			echo "<pre>";
			print_r($this->session->userdata());
			echo "</pre>";
		} else {
			echo "No admin user found!";
		}
	}
}
