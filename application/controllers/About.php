<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class About extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->helper(array('captcha','url'));
        $this->load->library('session');
    }

    function index() {
        
        $data['a'] = "about";
        $data['page_title']       = 'About Techwise IT Services | Trusted Software Development Partner';
        $data['meta_description'] = 'Techwise IT Services is a trusted partner for custom web, mobile, cloud and AI solutions. 10+ years’ experience, 100+ projects across 12+ countries.';
        $data['canonical_url']    = site_url('about'); // ensures https + no index.php
        $data['og_title']         = 'About Techwise IT Services';
        $data['og_description']   = $data['meta_description'];
        $data['og_image']         = base_url('assets/images/og-default.webp'); // update if you have a better banner

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"About Us","item":"https://techwise.co.in/about"}
          ]
        }
        </script>
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "AboutPage",
          "name": "About Techwise IT Services",
          "url": "https://techwise.co.in/about",
          "isPartOf": {"@type":"WebSite","url":"https://techwise.co.in"}
        }
        </script>
        ';


        $this->load->view('aboutus',$data);
    }

   
}


/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */