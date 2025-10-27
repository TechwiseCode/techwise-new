<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Lifeattechwise extends CI_Controller {

    function __construct() {
        parent::__construct();
    }

    function index() {
        
        $data['a'] = "lifeattechwise";
        $data['page_title'] = 'Life at Techwise | Techwise IT Services';
        $data['meta_description'] = 'Discover the people, culture, celebrations, and stories that make Techwise IT Services a vibrant place to work.';
        $data['canonical_url'] = base_url('lifeattechwise');
        $data['og_title'] = 'Inside Life at Techwise IT Services';
        $data['og_description'] = 'Take a look behind the scenes at the culture, team bonding, and events that power Techwise IT Services.';

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"Life at Techwise","item":"https://techwise.co.in/lifeattechwise"}
          ]
        }
        </script>
        ';

        $this->load->view('lifeattechwise',$data);
    }
}