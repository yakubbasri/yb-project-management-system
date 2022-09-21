<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_m extends CI_Model {

	public function getTaskLists(){

        $res = [];

        if ($_GET && isset($_GET['s_start_date']) && having_value($_GET['s_start_date'])) {
            $this->db->where('a.start_date >= ',convert_date_american_to_europe_format($_GET['s_start_date']));
        }

        if ($_GET && isset($_GET['s_end_date']) && having_value($_GET['s_end_date'])) {
            $this->db->where('a.end_date <= ',convert_date_american_to_europe_format($_GET['s_end_date']).' 23:59:59');
        }

        if($_GET && isset($_GET['project_id']) && having_value($_GET['project_id'])){
			$project_id = $_GET['project_id'];
            $this->db->where('a.project_id',$project_id);
		}

        if($_GET && isset($_GET['s_pic']) && having_value($_GET['s_pic'])){
            $this->db->where('a.staff_id',$_GET['s_pic']);
        }
        
        if($_GET && isset($_GET['s_project']) && having_value($_GET['s_project'])){
            $this->db->where('a.project_id',$_GET['s_project']);
        }

        if($_GET && isset($_GET['s_team']) && having_value($_GET['s_team'])){
            $this->db->where('a.team_id',$_GET['s_team']);
        }

        if($_GET && isset($_GET['s_phase']) && having_value($_GET['s_phase'])){
            $this->db->where('a.phase_id',$_GET['s_phase']);
        }

        if(get_usr_profile_session('role') == 2){
            $this->db->where('a.staff_id',get_usr_profile_session('staff_id'));
            // $this->db->where('a.phase_id IN (2,3,6)');
        }

        if(get_usr_profile_session('role') == 3){
            $this->db->where('a.phase_id',4);
        }

        if(get_usr_profile_session('role') == 4){
            $this->db->where('a.phase_id',7);
        }

		$this->db->select('b.project_id,a.phase_id,a.task_id,a.task_name,a.project_id,b.project_name,c.staff_name,d.phase_name,a.start_date, a.end_date, a.dt_complete');
        $this->db->from('task a');
        $this->db->join('project b','a.project_id=b.project_id','left');
        $this->db->join('staff_main c','a.staff_id=c.staff_id','left');
        $this->db->join('phase d','d.phase_id=a.phase_id','left');
        $this->db->where('task_status',1);
        // $this->db->order_by('a.end_date','ASC');
        $this->db->order_by('(CASE WHEN a.phase_id < 7 THEN a.end_date ELSE a.phase_id END)ASC');
        $this->db->order_by('a.phase_id','ASC');

        $query = $this->db->get();

        $res = $query->result_array();
        $last_query = $this->db->last_query($res);
        $query = $this->db->query($last_query);

        if($query->num_rows() > 0)
            {
                $page = $this->uri->segment(3) ? $this->uri->segment(3) : '0';

                $data['total_row'] = $query->num_rows();
                $config["total_rows"] = $data['total_row'];
                $config["per_page"] = 10;

                if($this->uri->segment(2) == 'display_all_task'){
                $config["base_url"] = base_url() . "task/display_all_task";
                }else{
                    $config["base_url"] = base_url() . "task/getProjectTask";
                }
                $config["uri_segment"] = 3;

                if ($_GET) 
				{
					$config['suffix'] = '?' . http_build_query($_GET, '', "&");
					$config['first_url'] = $config['base_url'].'?'.http_build_query($_GET);
				}

                $this->pagination->initialize($config);
                $data["pagination"] = $this->pagination->create_links();

                $result = $this->data_paginate($last_query, $data['total_row']);
                $data['task'] = $result;
                return $data;
            
        }
	}

    public function data_paginate($last_query,$total_row)
    {
        $config['uri_segment'] = 3;
        $config['per_page'] = 10;
        $sub_sql = "";
        if ($total_row != '' AND $total_row > 0) {
            if ($this->uri->segment($config['uri_segment']) AND is_numeric($this->uri->segment($config['uri_segment']))) {
                $sub_sql = " LIMIT " . $this->uri->segment($config['uri_segment']) . ", " . $config['per_page'];   
            } else {
                $sub_sql = " LIMIT 0, " . $config['per_page'];
            }
            
            $query2 = $this->db->query($last_query.$sub_sql);
            if ($query2->num_rows() > 0) {
                $data = $query2->result_array();

                // ad($data);die;
                return $data;
            }
            
        }
    }

    public function get_team_pic_list(){

        $res = [];

        if($_GET && isset($_GET['project_id']) && having_value($_GET['project_id'])){
			$project_id = $_GET['project_id'];
            $this->db->where('a.project_id',$project_id);
		}

		$this->db->select('b.team_list,a.team_id');
        $this->db->from('project a');
        $this->db->join('team b','a.team_id=b.team_id','left');

        $query = $this->db->get();

        if ($query->num_rows()>0) {
            $temp_res = $query->result_array();

            $this->db->select('staff_id,staff_name');
            $this->db->where('staff_id IN ('.$temp_res[0]['team_list'].')');
            $sql = $this->db->get('staff_main');

            if ($sql->num_rows()>0) {
                $res = $sql->result_array();
            }
        }
        return $res;
	}

    public function addNewTask(){

        $start_date = convert_date_american_to_europe_format($this->input->post('start_date')).' '.'00:00:00';
        $end_date = convert_date_american_to_europe_format($this->input->post('end_date')).' '.'23:59:59';

		$data=array(

			'start_date'=>$start_date,
            'end_date'=>$end_date,
            'project_id'=>$this->input->post('project_id'),
            'task_name'=>$this->input->post('task_name'),
            'task_description'=>$this->input->post('task_description'),
            'phase_id'=>$this->input->post('phase'),
            'staff_id'=>$this->input->post('pic'),
            'date_created'=> get_date().' '.get_time(),
            'created_by'=>$this->input->post('created_by'),
		);
		
		$this->db->insert('task',$data); 

		if($this->db->affected_rows() > 0){

			return true;
		}else{

			return false;
		}
	}

    public function admin_update_task(){

        $start_date = convert_date_american_to_europe_format($this->input->post('start_date')).' '.'00:00:00';
        $end_date = convert_date_american_to_europe_format($this->input->post('end_date')).' '.'23:59:59';

        $data=array(

			'start_date'=>$start_date,
            'end_date'=>$end_date,
            'project_id'=>$this->input->post('edit_project_filter'),
            'task_name'=>$this->input->post('task_name'),
            'task_description'=>$this->input->post('task_description'),
            'phase_id'=>$this->input->post('edit_phase'),
            'staff_id'=>$this->input->post('edit_pic_filter'),
            'dt_updated'=> get_date().' '.get_time(),
		);

        $phase_id = $this->input->post('edit_phase');
        if($phase_id == 8){
            $data['dt_complete'] = get_date().' '.get_time();
        }

        $this->db->where('task_id',$this->input->post('task_id'));
		$this->db->update('task',$data);

		if($this->db->affected_rows()>0){

			return true;
		}else{

			return false;
		}
    }

    public function getTask(){

		$task_id=$this->input->get('task_id');

        $this->db->select('b.project_id,a.task_id,a.task_description,a.task_name,a.project_id,b.project_name,c.staff_name,a.phase_id,a.staff_id,d.phase_name,DATE(a.start_date) as start_date, DATE(a.end_date) as end_date');
        $this->db->from('task a');
        $this->db->join('project b','a.project_id=b.project_id','left');
        $this->db->join('staff_main c','a.staff_id=c.staff_id','left');
        $this->db->join('phase d','d.phase_id=a.phase_id','left');
        $this->db->where('a.task_id',$task_id);
		$query=$this->db->get();

		if($query->num_rows()>0){

			return $query->row();
		}else{

			return false;
		}
	}

    public function update_task(){

        $var = $this->session->userdata('usr_profile');

        if($var['role'] == 1){
		$start_date = convert_date_american_to_europe_format($this->input->post('start_date')).' '.'00:00:00';
        $end_date = convert_date_american_to_europe_format($this->input->post('end_date')).' '.'23:59:59';

		$data=array(

			'start_date'=>$start_date,
            'end_date'=>$end_date,
            'project_id'=>$this->input->post('project_id'),
            'task_name'=>$this->input->post('task_name'),
            'task_description'=>$this->input->post('task_description'),
            'phase_id'=>$this->input->post('phase'),
            'staff_id'=>$this->input->post('pic'),
            'dt_updated'=> get_date().' '.get_time(),
            'created_by'=>$this->input->post('created_by'),
		);

        $phase_id = $this->input->post('phase');
        if($phase_id == 8){
            $data['dt_complete'] = get_date().' '.get_time();
        }

        }else{
            $data=array(
                'task_name'=>$this->input->post('task_name'),
                'task_description'=>$this->input->post('task_description'),
                'phase_id'=>$this->input->post('phase_s'),
                'dt_updated'=> get_date().' '.get_time(),
            );

            $phase_id = $this->input->post('phase_s');
            if($phase_id == 7){
                $data['dt_complete'] = get_date().' '.get_time();
            }
        }

		$this->db->where('task_id',$this->input->post('task_id'));
		$this->db->update('task',$data);

		if($this->db->affected_rows()>0){

			return true;
		}else{

			return false;
		}

	}

    public function getTotalNewTask(){

        $res = [];

        $var = $this->session->userdata('usr_profile');

        $this->db->select('COUNT(a.task_id) AS totalNewtask');
        $this->db->where('a.phase_id',1);
        $this->db->where('a.task_status',1);

        if($var['role'] != 1){
            $staff_id = $var['staff_id'];

            $this->db->join('project b', 'b.project_id = a.project_id', 'left');
            $this->db->join('team c', 'c.team_id = b.team_id', 'left');

            $where = "FIND_IN_SET('".$staff_id."', c.team_list)";
            $this->db->where($where);
        }
        
        $query = $this->db->get('task a');
		
        if ($query->num_rows()>0) {
            $res = $query->result_array();
        }

        return $res;
    }


    public function staff_update_task(){

		$data=array(
            'task_name'=>$this->input->post('task_name'),
            'task_description'=>$this->input->post('task_description'),
            'phase_id'=>$this->input->post('phase_s'),
            'dt_updated'=> get_date().' '.get_time(),
		);

        $phase_id = $this->input->post('phase_s');
        if($phase_id == 8){
            $data['dt_complete'] = get_date().' '.get_time();
        }

		$this->db->where('task_id',$this->input->post('task_id'));
		$this->db->update('task',$data);

		if($this->db->affected_rows()>0){

			return true;
		}else{

			return false;
		}

	}
    
	public function getInProgressTask(){

        $res = [];

        if(get_usr_profile_session('role') == 2){

            $staff_id = get_usr_profile_session('staff_id');
            $this->db->where('a.phase_id',3);
            $this->db->where('a.staff_id',$staff_id);
        }

        if(get_usr_profile_session('role') == 4){
            $today = get_date();
            $this->db->where('a.phase_id',7);
            $this->db->where('DATE(a.end_date) >= ',$today);
        }

        $this->db->select('*');

        if(get_usr_profile_session('role') == 1){
            $this->db->join('staff_main b', 'b.staff_id = a.staff_id','left');
            $this->db->where('a.phase_id',3);
            $this->db->order_by('b.staff_name','ASC');
        }

        $this->db->order_by('a.end_date','ASC');
        $query = $this->db->get('task a');

        if ($query->num_rows()>0) {
            $res = $query->result_array();
        }

        return $res;

    }

    public function getOverdueTask(){

        $res = [];

        $today = get_date();

        $var = $this->session->userdata('usr_profile');
        $staff_id = $var['staff_id'];

        if($var['role'] == 2){
            $this->db->where('staff_id',$staff_id);
        }

        if($var['role'] == 3){
            $today = get_date();
            $this->db->where('phase_id',4);
            $this->db->where('DATE(end_date) <= ',$today);
        }

        if($var['role'] == 4){
            $this->db->where('phase_id',7);
        }

        $this->db->select('*');
        $this->db->where('end_date < ',convert_date_american_to_europe_format($today).' 23:59:59');
        $this->db->where('phase_id <',8);
        $this->db->order_by('staff_id');
        $this->db->order_by('end_date','ASC');
        $query = $this->db->get('task');

        if ($query->num_rows()>0) {
            $res = $query->result_array();
        }

        return $res;

    }

    public function staff_view_new_task(){

        if ($_GET && isset($_GET['s_start_date']) && having_value($_GET['s_start_date'])) {
            $this->db->where('a.start_date >= ',convert_date_american_to_europe_format($_GET['s_start_date']));
        }

        if ($_GET && isset($_GET['s_end_date']) && having_value($_GET['s_end_date'])) {
            $this->db->where('a.end_date <= ',convert_date_american_to_europe_format($_GET['s_end_date']).' 23:59:59');
        }

        if($_GET && isset($_GET['s_project']) && having_value($_GET['s_project'])){
			$project_id = $_GET['s_project'];
            $this->db->where('a.project_id',$project_id);
		}

        $staff_id = get_usr_profile_session('staff_id');
        $where = "FIND_IN_SET('".$staff_id."', c.team_list)"; 

        $this->db->select('b.project_id,a.phase_id,a.task_id,a.task_name,a.project_id,b.project_name,a.start_date, a.end_date');
        $this->db->from('task a');
        $this->db->join('project b','a.project_id=b.project_id','left');
        $this->db->join('team c', 'b.team_id=c.team_id','left');
        $this->db->where('a.phase_id',1);
        $this->db->where($where);
        $this->db->order_by('a.end_date','ASC');

        $query = $this->db->get();

        $res = $query->result_array();
        $last_query = $this->db->last_query($res);
        $query = $this->db->query($last_query);

        if($query->num_rows() > 0)
            {
                $page = $this->uri->segment(3) ? $this->uri->segment(3) : '0';

                $data['total_row'] = $query->num_rows();
                $config["total_rows"] = $data['total_row'];
                $config["per_page"] = 8;

                $config["base_url"] = base_url() . "task/new_task";
                $config["uri_segment"] = 3;

                if ($_GET) 
				{
					$config['suffix'] = '?' . http_build_query($_GET, '', "&");
					$config['first_url'] = $config['base_url'].'?'.http_build_query($_GET);
				}

                $this->pagination->initialize($config);
                $data["pagination"] = $this->pagination->create_links();

                $result = $this->data_paginate($last_query, $data['total_row']);
                $data['new_task'] = $result;
                return $data;
            
        }
    }

    public function claim_new_task(){

        $data['phase_id'] = 2;
        $data['staff_id'] = get_usr_profile_session('staff_id');

        $this->db->where('task_id',$this->input->post('task_id'));
		$this->db->update('task',$data);

		if($this->db->affected_rows()>0){

			return true;
		}else{

			return false;
		}

    }

    public function getTotalMyTask(){
        $res = [];

        $staff_id = get_usr_profile_session('staff_id');

        $this->db->select('COUNT(task_id) AS totalMyTask');
        $this->db->where('task_status',1);

        if(get_usr_profile_session('role') == 2){
            $this->db->where('staff_id',$staff_id);
            }

        if(get_usr_profile_session('role') == 3){
            $this->db->where('phase_id',4);
        }

        if(get_usr_profile_session('role') == 4){
            $this->db->where('phase_id',7);
        }
        
        
        $query = $this->db->get('task');
		
        if ($query->num_rows()>0) {
            $res = $query->result_array();
        }

        return $res;
    }

    public function deleteTask(){

		$data['task_status']=0;
        $task_id = $this->input->post('task_id');

		$this->db->where('task_id',$task_id);
		$this->db->update('task',$data);

		if($this->db->affected_rows()>0){
			return true;
		}else{

			return false;
		}
	}

}