<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $user_val = $this->session->userdata('admin_login');
        if (!$user_val) {
            redirect('admin-login');
        }
    }

    // Admin dashboard (protected)
    public function dashboard()
    {
        $this->load->view('admin/dashboard');
    }

    // product
    public function product()
    {
        $data['tabledata'] = $this->db->get('product')->result_array();
        $this->load->view('admin/product-table', $data);
    }


    // Logout
    public function logout()
    {
        $this->session->unset_userdata('admin_login');
        redirect('Welcome/admin_login');
    }

    public function add()
    {
        $post =  $this->input->post();
        $images_name = $this->upload_images('image', 'pr_images');
        $data = [
            'image'     => $images_name['file_name'],
            'name'     => $post['product_name'],
            'about_product'    => $post['about_product'],
            'product_id' => md5(date("h:i:s a") . rand()),
            'price'    => $post['price'],
            'stock'    => $post['stock'],
        ];

        $this->db->insert('product', $data);
        redirect('Admin/product');
    }

    public function upload_images($file, $upload_path)
    {
        if ($_FILES[$file]["size"] > 0) {
            $config['upload_path'] = 'uploads/' . $upload_path;
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0755, true);
            }
            $config['allowed_types'] = '*';
            $config['file_name'] = md5(rand(0000, 9999));
            $this->upload->initialize($config);
            if (!$this->upload->do_upload($file)) {
                echo $this->upload->display_errors();
            } else {
                return $this->upload->data();
            }
        }
    }

    public function edit($id)
    {
        $this->db->where('id', $id);
        $data['editdata'] = $this->db->get('product')->row_array();

        $data['tabledata'] = $this->db->get('product')->result_array();
        $this->load->view('Admin/product-table', $data);
    }


    public function update($id)
    {
        $post =  $this->input->post();
        $images_name = $this->upload_images('image', 'pr_images');
        $data = [
            'image'     => $images_name['file_name'],
            'name'    => $post['name'],
            'about_product' => $post['about_product'],
            'price'   => $post['price'],
            'stock'   => $post['stock'],
        ];
        if (!empty($post['old_image']) && file_exists('uploads/pr_images/' . $post['old_image'])) {
            unlink('uploads/pr_images/' . $post['old_image']);
        }

        $this->db->where('id', $id);
        $this->db->update('product', $data);

        redirect('Admin/product');
    }


    public function delete($id)
    {
        $gat = $this->db->get_where('product', ['id' => $id])->row_array();
        $this->db->where('id', $id);
        $this->db->delete('product');
        unlink('uploads/pr_images/' . $gat['image']);
        redirect('Admin/product');
    }

    // user_list
    public function user_table()
    {
        $this->load->view('Admin/user-list');
    }

    // Order List
    public function orders()
    {
        $this->load->view('admin/order');
    }

    // Banner List
    public function banner()
    {
        $data['tabledata'] = $this->db->get('banner')->result_array();
        $this->load->view('Admin/banner', $data);
    }

    public function bnr_add()
    {
        $post =  $this->input->post();
        $images_name = $this->upload_images('image', 'banner_img');
        $data = [
            'image'     => $images_name['file_name'],
            'text'     => $post['text'],
            'desc'    => $post['desc'],
        ];

        $this->db->insert('banner', $data);
        redirect('Admin/banner');
    }

    public function bnr_upd_img($file, $upload_path)
    {
        if ($_FILES[$file]["size"] > 0) {
            $config['upload_path'] = 'uploads/' . $upload_path;
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0755, true);
            }
            $config['allowed_types'] = '*';
            $config['file_name'] = md5(rand(0000, 9999));
            $this->upload->initialize($config);
            if (!$this->upload->do_upload($file)) {
                echo $this->upload->display_errors();
            } else {
                return $this->upload->data();
            }
        }
    }

    public function bnr_edit($id)
    {
        $this->db->where('id', $id);
        $data['editdata'] = $this->db->get('banner')->row_array();

        $data['tabledata'] = $this->db->get('banner')->result_array();
        $this->load->view('Admin/banner', $data);
    }


    public function bnr_upd($id)
    {
        $post =  $this->input->post();
        $images_name = $this->upload_images('image', 'banner_img');
        $data = [
            'image'     => $images_name['file_name'],
            'text'    => $post['text'],
            'desc' => $post['desc'],
        ];
        if (!empty($post['old_image']) && file_exists('uploads/banner_img/' . $post['old_image'])) {
            unlink('uploads/banner_img/' . $post['old_image']);
        }

        $this->db->where('id', $id);
        $this->db->update('banner', $data);

        redirect('Admin/banner');
    }


    public function bnr_delete($id)
    {
        $gat = $this->db->get_where('banner', ['id' => $id])->row_array();
        $this->db->where('id', $id);
        $this->db->delete('banner');
        unlink('uploads/banner_img/' . $gat['image']);
        redirect('Admin/banner');
    }

    //Offer Banner List
    public function offer_banner()
    {
        $data['tabledata'] = $this->db->get('offer_banner')->result_array();
        $this->load->view('Admin/offer_banner', $data);
    }

    public function ofr_bnr_add()
    {
        $post =  $this->input->post();
        $images_name = $this->upload_images('image', 'offer_banner_img');
        $data = [
            'image'     => $images_name['file_name'],
            'text'     => $post['text'],
            'offer_date'    => $post['offer_date'],
            'offer_end_date'    => $post['offer_end_date'],
        ];

        $this->db->insert('offer_banner', $data);
        redirect('Admin/offer_banner');
    }

    public function ofr_bnr_upd_img($file, $upload_path)
    {
        if ($_FILES[$file]["size"] > 0) {
            $config['upload_path'] = 'uploads/' . $upload_path;
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0755, true);
            }
            $config['allowed_types'] = '*';
            $config['file_name'] = md5(rand(0000, 9999));
            $this->upload->initialize($config);
            if (!$this->upload->do_upload($file)) {
                echo $this->upload->display_errors();
            } else {
                return $this->upload->data();
            }
        }
    }

    public function ofr_bnr_edit($id)
    {
        $this->db->where('id', $id);
        $data['editdata'] = $this->db->get('offer_banner')->row_array();

        $data['tabledata'] = $this->db->get('offer_banner')->result_array();
        $this->load->view('Admin/offer_banner', $data);
    }


    public function ofr_bnr_upd($id)
    {
        $post = $this->input->post();

        if (!empty($_FILES['image']['name'])) {
            $images_name = $this->upload_images('image', 'offer_banner_img');

            if (!empty($post['old_image']) && file_exists('uploads/offer_banner_img/' . $post['old_image'])) {
                unlink('uploads/offer_banner_img/' . $post['old_image']);
            }

            $data['image'] = $images_name['file_name'];
        }

        $data['text'] = $post['text'];
        $data['offer_date'] = $post['offer_date'];
        $data['offer_end_date'] = $post['offer_end_date'];

        $this->db->where('id', $id);
        $this->db->update('offer_banner', $data);

        redirect('Admin/offer_banner');
    }



    public function ofr_bnr_delete($id)
    {
        $gat = $this->db->get_where('offer_banner', ['id' => $id])->row_array();
        $this->db->where('id', $id);
        $this->db->delete('offer_banner');
        unlink('uploads/offer_banner_img/' . $gat['image']);
        redirect('Admin/offer_banner');
    }
}
