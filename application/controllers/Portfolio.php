<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Portfolio extends CI_Controller {

    function __construct() {
        parent::__construct();
    }

    function index() {
        
        $this->load->view('portfolio');
    }
    
    function gustasi() {
        
        $this->load->view('gustasi');
    }
    
    function softwaretesting() {
        
        $this->load->view('softwaretesting');
    }
    
    function unicode() {
        
        $this->load->view('unicode');
    }

    function ambicacotton() {
        
        $this->load->view('ambicacotton');
    }

    function bandwagon() {
        
        $this->load->view('bandwagon');
    }

    function qaplacements() {
        
        $this->load->view('qaplacements');
    }

    function emaji() {
        
        $this->load->view('emaji');
    }

    function covidtracker() {
        
        $this->load->view('covidtracker');
    }

    function stockmanagement() {
        
        $this->load->view('stockmanager');
    }

    function exceldt() {
        
        $this->load->view('exceldt');
    }

    function a1limo() {
        
        $this->load->view('a1limo');
    }

    function spikeqa() {
        
        $this->load->view('spikeqa');
    }
   
}