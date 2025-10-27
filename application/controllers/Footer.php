<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Footer extends CI_Controller {

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     *         http://example.com/index.php/welcome
     *    - or -
     *         http://example.com/index.php/welcome/index
     *    - or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see https://codeigniter.com/user_guide/general/urls.html
     */
     function __construct()
    {
    // this is your constructor
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('form');
        $this->load->helper('url');
        $this->load->model('tabledata');
    }
   
    public function index()
    {
        $this->load->view('footer');
    }

    public function subscribe() {

    	// print_r($_FILES);
    	// print_r($_POST);
    	// exit();
        if($this->input->post()){
            $mail=$this->input->post('email_id');
             $collection[]= array(
                'email_id'=>$this->input->post('email_id'),
             );
             
             //$this->session->set_flashdata('message_success', 'Mail Id Have been registered');
            $to = $this->input->post('email_id');
            $subject = "Successfully Registered to Techwise:";
            $message = "<html>
                            <head>
                                <title>Welcome to Techwise IT Services.</title>
                            </head>
                            <body>
                                <p>We have noted your presence and we will keep you updated. Our team will contact you as soon as possible.</p>
                            </body>
                        </html>";

            //Always set content-type when sending HTML email
            $headers .= "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            // More headers
            $headers .= "To:". $mail."\r\n";
            $headers .= 'From: <noreply@techwise.co.in>' . "\r\n";
            
            mail($to,$subject,$message,$headers);
            $id=$this->tabledata->insertTableData($collection,"subscribe");
            redirect(BASE_URL().'about');exit();
                          
        }

    }
 
}
