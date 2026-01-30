<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CheckPassword extends CI_Controller {

	public function index()
	{
		$this->load->database();
		
		echo "<h2>Password Hash Check</h2>";
		
		// Get user from database
		$user = $this->db->get_where('user', ['username' => 'admin'])->row_array();
		
		if($user) {
			echo "<h3>Database Password Hash:</h3>";
			echo "<code>" . $user['password'] . "</code><br><br>";
			
			echo "<h3>Testing Passwords:</h3>";
			$passwords = ['admin', 'admin124', '1234', 'password', 'Admin124', 'ADMIN124'];
			
			foreach($passwords as $pwd) {
				$result = password_verify($pwd, $user['password']);
				echo "Password '<strong>" . $pwd . "</strong>': " . ($result ? '✅ MATCH!' : '❌ No match') . "<br>";
			}
			
			echo "<br><h3>Generate New Hash for 'admin124':</h3>";
			$new_hash = password_hash('admin124', PASSWORD_DEFAULT);
			echo "<code>" . $new_hash . "</code><br>";
			
			echo "<br><h3>Verify new hash works:</h3>";
			echo "Test: " . (password_verify('admin124', $new_hash) ? '✅ Works!' : '❌ Failed') . "<br>";
		}
	}
	
	public function reset()
	{
		$this->load->database();
		
		$new_password = 'admin124';
		$hash = password_hash($new_password, PASSWORD_DEFAULT);
		
		$this->db->where('username', 'admin');
		$this->db->update('user', ['password' => $hash]);
		
		echo "Password reset to: admin124<br>";
		echo "New hash: " . $hash . "<br>";
		echo "<a href='" . base_url('admin/login') . "'>Go to login</a>";
	}
}
