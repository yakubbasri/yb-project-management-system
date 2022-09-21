<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff extends CI_Controller {

	public function __construct()
    {
            parent::__construct();
            check_login_status();
            $this->load->model('staff_m'); 
    }

	public function index()
	{
        $this->display_staff();
	}

    public function add_staff()
    {

        $result=$this->staff_m->addNewStaff();

        if($result){

			$this->session->set_flashdata('staff',1);
			redirect('staff/display_staff');
		}else{
			$this->session->set_flashdata('staff',2);
			redirect('staff/display_staff');
		}
    }

    public function display_staff(){

        $rs_data = $this->staff_m->getstaffLists();
        $rs_data['staff_list']= $this->staff_m->get_staff();

		$data=array(

			'modul'=>'Staff',
			'subModul' => "List of staff",
			'content' => $this->load->view("staff/staff_v",$rs_data,true),

		);

		$this->load->view('template/main',$data);
    }

    public function get_staff(){	

		$get_staff=$this->staff_m->getstaff();
	
		echo json_encode($get_staff);
	
	}

    public function edit_staff(){

		$result=$this->staff_m->update_staff();

		if($result){

			$this->session->set_flashdata('staff',3);
			redirect('staff/display_staff');
		}else{
			$this->session->set_flashdata('staff',4);
			redirect('staff/display_staff');
		}	

	}

    public function delete_staff(){

		$result=$this->staff_m->deleteStaff();
		echo json_encode($result);	
}

}