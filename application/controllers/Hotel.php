<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Hotel extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('hotel_model');
    }

    public function index()
    {
        $data['hotels'] = $this->hotel_model->get_all_hotels();
        $data['title'] = 'Manage Hotels';
        $this->load->view('manage', $data);
    }

    public function create()
    {
        if ($this->input->post()) {
            $this->hotel_model->add($this->input->post());
            set_alert('success', 'Hotel added successfully');
            redirect(admin_url('hotel'));
        }

        $data['title'] = 'Add Hotel';
        $this->load->view('hotel', $data);
    }

    public function delete($id)
    {
        $this->hotel_model->delete($id);
        set_alert('success', 'Hotel deleted');
        redirect(admin_url('hotel'));
    }
}
