<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('file');
        if(!$this->session->userdata('masuk') || $this->session->userdata('masuk') !== TRUE){
            // require admin login to run migration
            show_error('Unauthorized. Login required.', 401);
        }
    }

    // Move menu images from assets/upload/ -> assets/upload/menu/
    public function menu_images()
    {
        $srcDir = FCPATH.'assets/upload/';
        $dstDir = FCPATH.'assets/upload/menu/';

        if (!is_dir($dstDir)) {
            if (!mkdir($dstDir, 0755, true)) {
                show_error('Failed to create destination folder: '.$dstDir, 500);
            }
        }

        $moved = 0;
        $skipped = 0;
        $errors = array();

        $files = scandir($srcDir);
        foreach ($files as $f) {
            if ($f === '.' || $f === '..') continue;
            if ($f === 'gallery') continue; // skip gallery folder
            $full = $srcDir.$f;
            if (!is_file($full)) continue;

            // check if this filename appears in menu table
            $row = $this->db->get_where('menu', array('picture' => $f))->row();
            if ($row) {
                $dst = $dstDir.$f;
                if (file_exists($dst)) {
                    $skipped++;
                    continue;
                }
                if (@rename($full, $dst)) {
                    $moved++;
                } else {
                    $errors[] = "Failed to move $f";
                }
            }
        }

        header('Content-Type: application/json');
        echo json_encode(array(
            'moved' => $moved,
            'skipped' => $skipped,
            'errors' => $errors
        ));
    }

}
