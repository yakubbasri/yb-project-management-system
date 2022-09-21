<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project extends CI_Controller {

	public function __construct()
    {
            parent::__construct();
			$this->load->model('project_m');
			$this->load->model('staff_m');
			check_login_status();
            
    }

	public function index()
	{
		$this->display_project();
	}

	/* ===============================
        	Manage Project
       ===============================
    */

    public function display_project(){
        $rs_data= $this->project_m->getProjectLists();
		$rs_data['project_list']= $this->project_m->get_project();
		$rs_data['team_list']= $this->project_m->get_team();
		$rs_data['phase_list']= $this->project_m->get_phase();

		$data=array(

			'modul'=>'Project',
			'subModul' => "List of Projects",
			'content' => $this->load->view("project/project_v",$rs_data,true),

		);

		$this->load->view('template/main',$data);
    }

	public function get_project(){	

		$get_project=$this->project_m->getProjec();
	
		echo json_encode($get_project);
	
		}

	public function add_project(){

		$result=$this->project_m->addNewProject();

		if($result){

			$this->session->set_flashdata('project',1);
			redirect('project/display_project');
		}else{
			$this->session->set_flashdata('project',2);
			redirect('project/display_project');
		}
	}

	public function edit_project(){
	
		$result=$this->project_m->update_project();

		if($result){

			// jika berjaya tambah pada model
			$this->session->set_flashdata('project',3);
			redirect('project/display_project');
		}else{
			// jika tidak berjaya ditambah pada model
			$this->session->set_flashdata('project',4);
			redirect('project/display_project');
		}		

	}

	public function delete_team(){

		$result=$this->project_m->deleteTeam();
		echo json_encode($result);	
}

	/* ===============================
        	Manage Team
       ===============================
    */

	public function display_team(){

		$rs_data= $this->project_m->getTeamLists();
		$rs_data['staff_list']= $this->staff_m->get_staff();
		$rs_data['list_team']= $this->project_m->get_team();

		$data=array(

			'modul'=>'Project',
			'subModul' => "Team",
			'content' => $this->load->view("team/team_v",$rs_data,true),

		);

		$this->load->view('template/main',$data);
	}

	public function add_team(){

		$result=$this->project_m->addNewTeam();

		if($result){

			$this->session->set_flashdata('team',1);
			redirect('project/display_team');
		}else{
			$this->session->set_flashdata('team',2);
			redirect('project/display_team');
		}
	}

	public function get_team(){	

		$get_team=$this->project_m->getTeam();
	
		echo json_encode($get_team);
	
	}

	public function edit_team(){
	
		$result=$this->project_m->update_team();

		if($result){

			// jika berjaya tambah pada model
			$this->session->set_flashdata('team',3);
			redirect('project/display_team');
		}else{
			// jika tidak berjaya ditambah pada model
			$this->session->set_flashdata('team',4);
			redirect('project/display_team');
		}		

	}

	public function get_project_pic()
	{
		$rs = $this->project_m->get_project_pic();
		echo json_encode($rs);
	}
	
}