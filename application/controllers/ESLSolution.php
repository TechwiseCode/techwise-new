<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ESLSolution extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->helper(array('captcha','url'));
        $this->load->library('session');
    }

    function index() {
        
        $data['a'] = "ESLSolution";
        $data['page_title']       = 'Electronic Shelf Labels (ESL) | Techwise IT Services';
        $data['meta_description'] = 'Techwise ESL solutions bring real-time pricing, e-paper displays, and centralized management for retail, pharmacies, warehouses, and smart offices. Accurate, eco-friendly, and efficient.';
        $data['canonical_url']    = site_url('esl-solution'); // ensures https + no index.php
        $data['og_title']         = 'Electronic Shelf Labels (ESL) | Techwise IT Services';
        $data['og_description']   = $data['meta_description'];
        $data['og_image']         = base_url('assets/images/esl-banner.webp'); // add your ESL banner image here

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"ESL Solution","item":"https://techwise.co.in/esl-solution"}
          ]
        }
        </script>
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "WebPage",
          "name": "Electronic Shelf Labels (ESL)",
          "url": "https://techwise.co.in/esl-solution",
          "isPartOf": {"@type":"WebSite","url":"https://techwise.co.in"},
          "description": "Techwise ESL solutions deliver real-time updates, eco-friendly e-paper displays, and centralized pricing management for retail, pharmacies, warehouses, and smart offices."
        }
        </script>
        ';

        $this->load->view('esl-intro',$data);
    }

}

/* End of file ESLSolution.php */
/* Location: ./application/controllers/ESLSolution.php */
