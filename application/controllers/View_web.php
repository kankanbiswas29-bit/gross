<?php
defined('BASEPATH') or exit('No direct script access allowed');

class View_web extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Load required libraries
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->database();

        // Login check
        $user_data = $this->session->userdata('log_inUser');
        if (!$user_data) {
            redirect('login');
        }
    }

    public function view_pages()
    {
        $data['banner'] = $this->db->get_where('banner')->result_array();
        $data['offer_banner'] = $this->db->get_where('offer_banner')->result_array();
        $data['product'] = $this->db->get_where('product')->result_array();
        $this->load->view('web/grocery-details',$data);
    }

    
}
