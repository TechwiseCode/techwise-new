<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Clientlogin extends CI_Controller {

    function __construct() {

        parent::__construct();
        $this->load->library('session');
        $this->load->helper(array('form','url'));
        $this->load->model('tabledata');
    }

    function index() {
        $data['a'] = 'clientlogin';
        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"Client Login","item":"https://techwise.co.in/clientlogin"}
          ]
        }
        </script>
        ';
        $this->load->view('login.php',$data);
    }

   
}