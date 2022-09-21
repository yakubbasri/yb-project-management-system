<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task extends CI_Controller {

	public function __construct()
    {
            parent::__construct();
			$this->load->model('project_m');
            $this->load->model('task_m');
			$this->load->model('staff_m');
            check_login_status();
    }

	public function index()
	{
		$this->getProjectTask();
	}

    public function getProjectTask(){
        $rs_data= $this->task_m->getTaskLists();

		$project_name = get_project_name($_GET['project_id']);
		$rs_data['staff_list']= $this->staff_m->get_staff();
		$rs_data['team_list']= $this->project_m->get_team();
        $rs_data['phase_list']= $this->project_m->get_phase();
        $rs_data['team_pic_list']= $this->task_m->get_team_pic_list();

		$data=array(

			'modul'=>$project_name,
			'subModul' => "List of Tasks",
			'content' => $this->load->view("task/task_v",$rs_data,true),

		);

		$this->load->view('template/main',$data);
    }

    public function add_task(){

		$result=$this->task_m->addNewTask();

        $project_id = $this->input->post('project_id'); 

		if($result){

			$this->session->set_flashdata('task',1);
			redirect('task/getProjectTask?project_id='.$project_id);
		}else{
			$this->session->set_flashdata('task',2);
			redirect('task/getProjectTask?project_id='.$project_id);
		}
	}

	public function admin_edit_task_overall(){
		$result=$this->task_m->admin_update_task();

		if($result){

			$this->session->set_flashdata('task',3);
			redirect('task/display_all_task');
		}else{
			$this->session->set_flashdata('task',4);
			redirect('task/display_all_task');
		}
	}

	public function display_all_task(){
        $rs_data= $this->task_m->getTaskLists();
		$rs_data['staff_list']= $this->staff_m->get_staff();
		$rs_data['project_list']= $this->project_m->get_project();
		$rs_data['phase_list']= $this->project_m->get_phase();

		$var = $this->session->userdata('usr_profile');
		$role = $var['role'];

		if($role == 1){
			$title = 'Overall Tasks';
		}else{
			$title = 'My Tasks';
		}

		$data=array(

			'modul'=>$title,
			'subModul' => "List of Tasks",
			'content' => $this->load->view("task/overall_task_v",$rs_data,true),

		);

		$this->load->view('template/main',$data);
    }

	public function get_task(){	

		$get_task=$this->task_m->getTask();
	
		echo json_encode($get_task);
	
	}

	public function edit_task(){

		$result=$this->task_m->update_task();

		$project_id = $this->input->post('project_id'); 

		if($result){

			$this->session->set_flashdata('task',3);
			redirect('task/getProjectTask?project_id='.$project_id);
		}else{
			$this->session->set_flashdata('task',4);
			redirect('task/getProjectTask?project_id='.$project_id);
		}		

	}

	public function staff_edit_task(){

		$result=$this->task_m->staff_update_task();

		if($result){

			$this->session->set_flashdata('task',3);
			redirect('task/display_all_task');
		}else{
			$this->session->set_flashdata('task',4);
			redirect('task/display_all_task');
		}		

	}

	public function new_task(){
		$rs_data= $this->task_m->staff_view_new_task();
		$rs_data['project_list']= $this->project_m->get_project();

		$data=array(

			'modul'=>'New Task',
			'subModul' => "List of New Task",
			'content' => $this->load->view("task/new_task_v",$rs_data,true),

		);

		$this->load->view('template/main',$data);
	}

	public function claim_new_task(){

		$claim_task=$this->task_m->claim_new_task();
	
		echo json_encode($claim_task);
	}

	public function delete_task(){

		$result=$this->task_m->deleteTask();
		echo json_encode($result);	
}
	
}