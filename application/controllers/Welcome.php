<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index()
    {

        $this->load->view('web/grocery-details');
    }

    public function products()
    {
        $data['product'] = $this->db->get('product')->result_array();
        $this->load->view('web/products', $data);
    }

    public function signup()
    {
        $this->load->view('web/sign-up');
    }

    public function submit()
    {
        $post = $this->input->post();
        if (empty($post)) {
            echo "No data received";
            return;
        }

        $data = [
            'name'     => $post['name'],
            'email'    => $post['email'],
            'password' => md5($post['password'])
        ];

        if ($this->db->insert('user', $data)) {
            redirect('/');
        } else {
            show_error('Insert failed');
        }
    }

    public function login()
    {
        $this->load->view('web/login');
    }

    public function login_submit()
    {
        $post = $this->input->post();
        if (empty($post['email']) || empty($post['password'])) {
            redirect('login');
        }

        $email = $post['email'];
        $password = md5($post['password']);

        $user_data = $this->db
            ->get_where('user', ['email' => $email, 'password' => $password])->row_array();

        if (!$user_data) {
            redirect('login');
        } else {
            $this->session->set_userdata('log_inUser', $user_data);
            redirect('/');
        }
    }

    public function logout()
    {
        $this->session->unset_userdata('log_inUser');
        redirect('/');
    }

    public function details_products($product_id)
    {
        $data['product'] = $this->db->get_where('product',['id'=>$product_id])->row_array();
        $this->load->view('web/product-details', $data);
    }




    ////////////////////// Admin///////////////////////////////

    public function admin_login()
    {
        $this->load->view('admin/admin_login');
    }

    public function login_process()
    {
        $post = $this->input->post();

        if (empty($post['email']) || empty($post['password'])) {
            redirect('Welcome/admin_login');
        }

        $email    = $post['email'];
        $password = md5($post['password']);

        $admin = $this->db->get_where('admin', ['email' => $email, 'password' => $password])->row_array();

        if (!$admin) {
            redirect('Welcome/admin_login');
        } else {
            $this->session->set_userdata('admin_login', $admin);
            redirect('admin/dashboard');
        }
    }



    ////////////////////// Admin End ///////////////////////////////


    // payment
    public function payment()
    {
        $this->load->view('web/pament', $data);
    }

    // user
    public function user()
    {
        $this->load->view('web/user-page');
    }

    // cart
    public function cart()
    {
        $this->load->view('web/cart');
    }
}
