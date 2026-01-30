<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CreateAdmin extends CI_Controller {

	public function index()
	{
		$this->load->database();
		
		echo "<h2>Creating New Admin User</h2>";
		
		// Show database info
		echo "<h3>Database Info:</h3>";
		echo "Database: <strong>" . $this->db->database . "</strong><br>";
		echo "Host: <strong>" . $this->db->hostname . "</strong><br><br>";
		
		// Delete old admin
		$this->db->where('username', 'admin');
		$deleted = $this->db->delete('user');
		echo "✅ Old admin user deleted (Rows affected: " . $this->db->affected_rows() . ")<br>";
		
		// Create new admin with password 'admin124'
		$new_password = 'admin124';
		$hash = password_hash($new_password, PASSWORD_DEFAULT);
		
		$data = [
			'nama' => 'Admin',
			'username' => 'admin',
			'password' => $hash,
			'role_id' => '1',
			'created_at' => date('Y-m-d H:i:s')
		];
		
		$this->db->insert('user', $data);
		echo "✅ New admin user created in database: <strong>" . $this->db->database . "</strong><br>";
		echo "Insert ID: " . $this->db->insert_id() . "<br><br>";
		
		echo "<h3>Login Credentials:</h3>";
		echo "Username: <strong>admin</strong><br>";
		echo "Password: <strong>admin124</strong><br>";
		echo "Role: <strong>Admin (role_id = 1)</strong><br><br>";
		
		echo "<h3>Password Hash:</h3>";
		echo "<code>" . $hash . "</code><br><br>";
		
		// Verify it works
		echo "<h3>Verification:</h3>";
		$test = password_verify('admin124', $hash);
		echo "Password verification: " . ($test ? '✅ SUCCESS' : '❌ FAILED') . "<br><br>";
		
		// Show all users in database
		echo "<h3>All Users in Database:</h3>";
		$users = $this->db->get('user')->result();
		echo "<table border='1' cellpadding='5'>";
		echo "<tr><th>ID</th><th>Name</th><th>Username</th><th>Role ID</th></tr>";
		foreach($users as $u) {
			echo "<tr><td>" . $u->id . "</td><td>" . $u->nama . "</td><td>" . $u->username . "</td><td>" . $u->role_id . "</td></tr>";
		}
		echo "</table><br>";
		
		echo "<a href='" . base_url('admin/login') . "' class='btn btn-primary'>Go to Login Page</a>";
	}
}
