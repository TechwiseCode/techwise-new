<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Common extends CI_Model {

    function __construct() {
        parent::__construct();
    }

    function index() {
       echo "string";
    }        
    
}
