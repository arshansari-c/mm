<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Hotel extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->module_init();
    }

    private function module_init()
    {
        if (!is_admin()) {
            access_denied('hotel');
        }
    }
}
