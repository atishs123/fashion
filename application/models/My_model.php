<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class My_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // INSERT DATA
    public function insert($table, $data) {
        return $this->db->insert($table, $data);
    }

    // GET ALL DATA
    public function get_website_info() {
        return $this->db->get('user_account')->result_array();
    }

    // SELECT WHERE CONDITION
    public function select_where($table, $where) {
        return $this->db->get_where($table, $where)->result_array();
    }

}
?>
