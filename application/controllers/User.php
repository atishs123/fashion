<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {


   public function home(){	
     $this->load->view('user/navbar');
      $this->load->view('user/home');
      $this->load->view('user/footer');


  }
    public function about(){
       $this->load->view('user/navbar');	
      $this->load->view('user/about');
        $this->load->view('user/footer');
  }

   public function portfolio(){	
        $this->load->view('user/navbar');
      $this->load->view('user/portfolio');
        $this->load->view('user/footer');
  }

  public function blog(){	
        $this->load->view('user/navbar');
        $this->load->view('user/blog');
        $this->load->view('user/footer');
  }

  
  public function inquiry(){	
        $this->load->view('user/navbar');
        $this->load->view('user/inquiry');
        $this->load->view('user/footer');
  }
 public function signup() {
    $data['website_info'] = $this->My_model->get_website_info();
        $this->load->view('user/signup',$data);

        

    }  

     function save_account(){

     $insert = $this->My_model->insert('user_account',$_POST);
     redirect(base_url().'user/login',$data);

     }

    public function login() {
    $data['website_info'] = $this->My_model->get_website_info();
        $this->load->view('user/login');
    }

    public function login_process() 
{
    if (isset($_POST["user_email"]) && isset($_POST["user_password"])) {
        $email = $_POST["user_email"];
        $password = $_POST["user_password"];

        $match = $this->My_model->select_where("user_account", ["user_email" => $email]);

        if (isset($match[0])) {
            if ($match[0]['user_password'] == $password) { 
                $_SESSION['user_id'] = $match[0]['user_id']; 

                redirect(base_url());
            } else {
                echo "Incorrect password";
            }
        } else {
            echo "User not found";
        }
    } else {
        echo "Please fill all fields";
    }
}


    
public function callection()
{
       $this->load->view('user/navbar');
      $this->load->view('user/callection');

}


public function bridal_collection()
{
    $this->load->view('user/navbar');
    $this->load->view('user/bridal_collection');
}


public function blog_red()
{
    $this->load->view('user/blog_red.php');
}


 public function  custom_design()
 {
    $this->load->view('user/navbar');
    $this->load->view('user/custom_design');
    $this->load->view('user/footer');
 }



}




?>