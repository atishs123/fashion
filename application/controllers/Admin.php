
<?php

class Admin extends CI_Controller{

    public function __construct() {
    parent::__construct();
    $this->load->model('admin_model');  
}

public function index(){

       $this->open_view('navbar');
    }

function open_view($vname='',$data='')
{
    $this->load->view("admin/navbar");
    $this->load->view("admin/$vname",$data);
}
 
function add_slider()
    {   
        $data['slider']=$this->admin_model->select('slider');
        $this->open_view('add_slider',$data);
    }
    
    function save_slider()
    {
  
      $_POST['image'] =  $filename ="assets/images/".rand(0,99999)."image.jpg";
      move_uploaded_file($_FILES['image']['tmp_name'],$filename);
       $this->admin_model->insert('slider',$_POST); 
         redirect('admin/add_slider');
    }

  function add_about(){
   
    $data['about']=$this->admin_model->select('about');
    $this->open_view('add_about',$data);


  }
   
   function save_about(){
     $_POST['about_image']=$filename="assets/images/".rand(1000,9999999)."about_image.jpg";
     move_uploaded_file($_FILES['about_image']['tmp_name'],$filename);
    $this->admin_model->insert('about',$_POST);
    redirect('admin/add_about');


   }



}


?>


