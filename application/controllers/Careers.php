<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Careers extends CI_Controller {
     

    function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('form');
        $this->load->helper('url');
        $this->load->model('tabledata');
    }
   
    public function index() {

        $data['page_title'] = 'Careers at Techwise IT Services | Join Our Team';
        $data['meta_description'] = 'Explore exciting career opportunities at Techwise IT Services. Join our team of innovators, developers, and designers shaping the future of technology.';
        $data['canonical_url'] = base_url('careers');
        $data['og_title'] = 'Careers at Techwise IT Services';
        $data['og_description'] = 'Be part of Techwise — where innovation meets opportunity. Check out our current openings and apply today.';
        $data['structured_data'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {"@type":"ListItem","position":1,"name":"Home","item":"https://techwise.co.in/"},
            {"@type":"ListItem","position":2,"name":"Careers","item":"https://techwise.co.in/careers"}
          ]
        }
        </script>
        ';

        $data['a'] = 'careers';
        
        $this->load->view('careers',$data);
    }

    public function resume_post() {
        $captcha_response = trim($this->input->post('g-recaptcha-response'));

        if($captcha_response != '') {
            $keySecret = '6LeKYh4gAAAAAL4iTDRS2N_6pdPXToZ4ZjTvvZQI';

            $check = array(
                'secret'        =>  $keySecret,
                'response'      =>  $this->input->post('g-recaptcha-response')
            );

            $startProcess = curl_init();

            curl_setopt($startProcess, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");

            curl_setopt($startProcess, CURLOPT_POST, true);

            curl_setopt($startProcess, CURLOPT_POSTFIELDS, http_build_query($check));

            curl_setopt($startProcess, CURLOPT_SSL_VERIFYPEER, false);

            curl_setopt($startProcess, CURLOPT_RETURNTRANSFER, true);

            $receiveData = curl_exec($startProcess);

            $finalResponse = json_decode($receiveData, true);
            
            if($finalResponse['success'] == 1) {
                


                $temp=time().rand();
                $config['upload_path']   = './uploads/resume'; 
                $config['allowed_types'] = 'pdf';
                $config['file_name'] = $temp.'.pdf'; 
                $config['overwrite'] = TRUE;
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                $this->upload->overwrite = true;
                $filename1=$config['file_name'] ;
                 if ( ! $this->upload->do_upload('file')) {
                    $error = array('error' => $this->upload->display_errors());
                    //print_r($error);exit;
                    $filename1="";
                 }
                    
                 else { 
                    $data = array('upload_data' => $this->upload->data());
                    //print_r($data);exit;
                 }

                 $collection[]= array(
                'name'=>$this->input->post('name'),
                'ph_no'=>$this->input->post('phone'),
                'email_id'=>$this->input->post('email'),
                'profile'=>$this->input->post('profile'),
                'resume'=>$filename1);


                $id=$this->tabledata->insertTableData($collection,"resumes");
                
                $this->session->set_flashdata('message_success', 'Your form has been Submitted. Our team will get to you as soon as possible');
                redirect(BASE_URL().'careers');exit();     

            }
            else
            {                
                $this->session->set_flashdata('message_success', 'Please Accept The Capcha Response');
                redirect(BASE_URL().'careers');exit();    
            }
        }
        else
        {
            $this->session->set_flashdata('message_success', 'Validation Fail Try Again');
            redirect(BASE_URL().'careers');exit();
        }

    }
 
}
