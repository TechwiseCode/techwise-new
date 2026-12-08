<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class WiseTags extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->helper(array('captcha', 'url'));
        $this->load->library('session');
    }

    function index() {
        $data['a'] = 'WiseTags';
        $data['page_title']       = 'WiseTags — NFC Store Platform | Techwise IT Services';
        $data['meta_description'] = 'WiseTags by Techwise is an NFC-powered store platform. Shoppers tap a tag to browse products and save wishlists, while store teams manage catalogs and product tags from one dashboard.';
        $data['canonical_url']    = site_url('wisetags');
        $data['og_title']         = 'WiseTags — NFC Store Platform | Techwise IT Services';
        $data['og_description']   = $data['meta_description'];
        $data['og_image']         = base_url('assets/images/products/wisetags.png');

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"WiseTags","item":"https://techwise.co.in/wisetags"}
          ]
        }
        </script>
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "SoftwareApplication",
          "name": "WiseTags",
          "applicationCategory": "BusinessApplication",
          "operatingSystem": "Web",
          "url": "https://techwise.co.in/wisetags",
          "description": "NFC-powered store engagement platform by Techwise IT Services.",
          "provider": {
            "@type": "Organization",
            "name": "Techwise IT Services",
            "url": "https://techwise.co.in"
          }
        }
        </script>
        ';

        $this->load->view('wisetags-intro', $data);
    }

}

/* End of file WiseTags.php */
/* Location: ./application/controllers/WiseTags.php */
