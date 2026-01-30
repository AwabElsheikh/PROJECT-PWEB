<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class FinalCheck extends CI_Controller {
	public function index() {
		$this->load->database();
		
		echo "<h2>Final System Check</h2>";
		
		// 1. Check Schema
		$fields = $this->db->list_fields('user');
		echo "<h3>1. Database Schema ('user' table):</h3>";
		echo "<ul>";
		foreach ($fields as $field) {
			echo "<li>$field</li>";
		}
		echo "</ul>";
		
		// 2. Check Admin User
		$user = $this->db->get_where('user', ['username' => 'admin'])->row_array();
		echo "<h3>2. Admin User Status:</h3>";
		if ($user) {
			echo "<pre>";
			print_r($user);
			echo "</pre>";
			
			if (isset($user['level'])) {
				echo "Level value: <strong>" . $user['level'] . "</strong><br>";
				if ($user['level'] == '1') {
					echo "✅ Admin level is correct (1).<br>";
				} else {
					echo "❌ Admin level is WRONG (" . $user['level'] . "). Should be 1.<br>";
					$this->db->where('username', 'admin')->update('user', ['level' => '1']);
					echo "Fixed: Auto-updated level to 1.<br>";
				}
			} else {
				echo "❌ Column 'level' NOT FOUND in user table data.<br>";
			}
		} else {
			echo "❌ Admin user NOT FOUND.<br>";
		}
		
		echo "<br><h3>Check Complete</h3>";
		echo "<p>Please ensure all 'role_id' in code are changed to 'level'.</p>";
		echo "<a href='".base_url('admin/login')."'>Go to Login</a>";
	}
}
