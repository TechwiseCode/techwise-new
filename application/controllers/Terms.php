<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Terms extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Load helpers or models here if needed
    }

    public function index()
    {
        $data['a'] = ''; // Optional: used to highlight active menu, leave empty if not needed

        $data['page_title'] = 'Terms & Conditions | Techwise IT Services';
        $data['meta_description'] = 'Read the terms and conditions that govern the use of services provided by Techwise IT Services.';
        $data['canonical_url'] = base_url('terms');
        $data['og_title'] = 'Terms & Conditions - Techwise IT Services';
        $data['og_description'] = 'Explore the legal terms and policies related to the use of Techwise IT Services.';

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"Terms & Conditions","item":"https://techwise.co.in/terms"}
          ]
        }
        </script>
        ';

        $this->load->view('termsandconditions',$data);
    }

    public function privacy()
    {
        $data['a'] = ''; // Optional for active menu

        $data['page_title'] = 'Privacy Policy | Techwise IT Services';
        $data['meta_description'] = 'Understand how Techwise IT Services collects, uses, and protects your personal information.';
        $data['canonical_url'] = base_url('privacy');
        $data['og_title'] = 'Privacy Policy - Techwise IT Services';
        $data['og_description'] = 'Read our privacy policy to know how we handle your data with utmost security and transparency.';

        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"Privacy Policy","item":"https://techwise.co.in/terms/privacy"}
          ]
        }
        </script>
        ';
        
        $this->load->view('privacy',$data);
    }
}
