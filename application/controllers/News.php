<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class News extends CI_Controller {

    function __construct() {
        parent::__construct();
    }

    function index() {
        
        $data['a'] = "news";
        $data['page_title'] = 'News & Updates | Techwise IT Services';
        $data['meta_description'] = 'Stay up to date with the latest announcements, project highlights, and tech insights from Techwise IT Services.';
        $data['canonical_url'] = base_url('news');
        $data['og_title'] = 'Latest News from Techwise IT Services';
        $data['og_description'] = 'Explore our recent updates, achievements, and technology insights. See what’s happening at Techwise IT Services.';

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"News","item":"https://techwise.co.in/news"}
          ]
        }
        </script>
        ';
        
        $this->load->view('news',$data);
    }
}