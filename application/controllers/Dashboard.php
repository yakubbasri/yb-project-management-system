<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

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
		$dataContent=array(

			'countProject'=>$this->project_m->getTotalProject(),
			'countStaff'=>$this->staff_m->getTotalStaff(),
			'countNewTask'=>$this->task_m->getTotalNewTask(),
			'inProgressTask' =>$this->task_m->getInProgressTask(),
			'overdueTask' =>$this->task_m->getOverdueTask(),
		);

		if(get_usr_profile_session('role') != 1){
			$dataContent['countMyTask'] = $this->task_m->getTotalMyTask();
		}

		$data=array(

			'modul'=>'Dashboard',
			'subModul' => "",
			'content' => $this->load->view("dashboard/dashboard_v",$dataContent,true),

		);

		$this->load->view('template/main',$data);
		
	}
	
}