<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Food_model extends CI_Model{
    //declare constructor
    function __construct() {
    parent::__construct();
    //akses database
    $this->load->database();
    }
    //function utk show data makanan (GET)
    public function getFood(){
    $data = $this->db->get('food');
    return $data->result_array();
    }
}