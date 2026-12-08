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
        $data['page_title']       = 'DPL-C Digital Paper Labels Cloud | Techwise IT Services';
        $data['meta_description'] = 'Techwise DPL-C is a cloud-based Digital Paper Label solution with centralized multi-store control, e-paper displays, 2.4 GHz base stations, and real-time pricing for retail, premium outlets, exhibitions, hospitals, and warehouses.';
        $data['canonical_url']    = site_url('esl-solution');
        $data['og_title']         = 'DPL-C — Digital Paper Labels Cloud | Techwise IT Services';
        $data['og_description']   = $data['meta_description'];
        $data['og_image']         = base_url('assets/images/ESL/dplc/p7-img1.png');

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"DPL-C","item":"https://techwise.co.in/esl-solution"}
          ]
        }
        </script>
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "WebPage",
          "name": "DPL-C — Digital Paper Labels Cloud",
          "url": "https://techwise.co.in/esl-solution",
          "isPartOf": {"@type":"WebSite","url":"https://techwise.co.in"},
          "description": "Techwise DPL-C delivers cloud-based Digital Paper Labels with centralized multi-store pricing, base-station wireless updates, and scalable operations for retail and industry."
        }
        </script>
        ';

        $this->load->view('esl-intro',$data);
    }

}

/* End of file ESLSolution.php */
/* Location: ./application/controllers/ESLSolution.php */
