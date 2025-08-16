<?php

class Admin_model extends CI_model
{
	
       function insert($vname,$data)
      {
            $this->db->insert($vname,$data);

      }
   
   function select($vname){

    return $this->db->get($vname)->result_array();
    
   }


    
  
   

	

}

?> 