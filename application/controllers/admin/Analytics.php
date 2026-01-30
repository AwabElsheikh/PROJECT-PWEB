<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Analytics extends CI_Controller {

	var $section = 'Analytics';
	var $i = 'admin/';

	function __construct(){
		parent::__construct();
		if($this->session->userdata('masuk') !=TRUE){
            redirect('admin/login');
        }
            
		$this->load->model('Transaksi_model');
		$this->load->model('Menu_model');
	}

	public function index()
	{
		$model = $this->Transaksi_model;
		
		// Get transaction statistics
		$all_transactions = $model->get_all_transaksi()->result();
		$total_revenue = 0;
		$transaction_count = count($all_transactions);
		
		foreach($all_transactions as $trans) {
			$total_revenue += $trans->total_transaksi;
		}
		
		// Get today's transactions
		$today = date('Y-m-d');
		$today_transactions = $this->db->where('DATE(tgl_transaksi)', $today)->get('transaksi')->result();
		$today_revenue = 0;
		foreach($today_transactions as $trans) {
			$today_revenue += $trans->total_transaksi;
		}
		
		// Get top selling items
		$top_items = $this->db->select('nama_menu_d, SUM(jumlah_d) as total_sold, SUM(total_d) as total_revenue')
		                      ->from('transaksi_detail')
		                      ->group_by('nama_menu_d')
		                      ->order_by('total_sold', 'DESC')
		                      ->limit(5)
		                      ->get()
		                      ->result();
		
		$data = array(
			'content'	=> 'admin/analytics',
			'section' 	=> $this->section,
			'i'			=> $this->i,
			'title' 	=> 'Sales Analytics',
			'total_revenue' => $total_revenue,
			'transaction_count' => $transaction_count,
			'today_revenue' => $today_revenue,
			'today_count' => count($today_transactions),
			'top_items' => $top_items
		);
		$this->load->view('admin/admin', $data);
	}
}
