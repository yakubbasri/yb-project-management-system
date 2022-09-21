<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_m extends CI_Model {

	public function getProjectLists(){

        $res=[];

        if ($_GET && having_value($_GET['s_start_date'])) {
            $this->db->where('a.start_date >= ',convert_date_american_to_europe_format($_GET['s_start_date']));
        }

        if ($_GET && having_value($_GET['s_end_date'])) {
            $this->db->where('a.end_date <= ',convert_date_american_to_europe_format($_GET['s_end_date']).' 23:59:59');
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

        $var = $this->session->userdata('usr_profile');
        if($var['role'] ==  2){

            $staff_id = $var['staff_id'];
            $where = "FIND_IN_SET('".$staff_id."', c.team_list)"; 
            $this->db->where($where);
        }

		$this->db->select('a.project_name,a.phase_id,a.start_date,a.project_id,a.end_date,b.phase_name,c.team_name,a.dt_complete');
        $this->db->from('project a');
        $this->db->join('phase b','a.phase_id=b.phase_id','left');
        $this->db->join('team c','a.team_id=c.team_id','left');
        $this->db->where('a.project_status',1);
        $this->db->order_by('(CASE WHEN a.phase_id < 7 THEN a.end_date ELSE a.phase_id END)ASC');
        // $this->db->order_by('a.end_date','ASC');
        $this->db->order_by('a.phase_id','ASC');

        $query = $this->db->get();
        // ad($this->db->last_query());die;

        $res = $query->result_array();
        $last_query = $this->db->last_query($res);
        $query = $this->db->query($last_query);

        if($query->num_rows() > 0)
            {
                $page = $this->uri->segment(3) ? $this->uri->segment(3) : '0';

                $data['total_row'] = $query->num_rows();
                $config["total_rows"] = $data['total_row'];
                $config["per_page"] = 8;
                $config["base_url"] = base_url() . "project/display_project";
                $config["uri_segment"] = 3;

                if ($_GET) 
				{
					$config['suffix'] = '?' . http_build_query($_GET, '', "&");
					$config['first_url'] = $config['base_url'].'?'.http_build_query($_GET);
				}

                $this->pagination->initialize($config);
                $data["pagination"] = $this->pagination->create_links();

                $result = $this->data_paginate($last_query, $data['total_row']);
                $data['project'] = $result;
                return $data;
            }
        
	}

    public function get_project(){
        $res = [];

        if(get_usr_profile_session('role') == 2){
            $this->db->join('team b','a.team_id = b.team_id');
            $where = "FIND_IN_SET('".get_usr_profile_session('staff_id')."', b.team_list)"; 
            $this->db->where($where);
        }
        $this->db->where('a.project_status',1);
        $query = $this->db->get('project a');

        if ($query->num_rows()>0) {
            $res = $query->result_array();
        }

        return $res;
    }

    public function get_team(){
        $res = [];

        if(get_usr_profile_session('role') == 2){

            $staff_id = get_usr_profile_session('staff_id');
            $where = "FIND_IN_SET('".$staff_id."', team_list)"; 
            $this->db->where($where);
        }

        $this->db->where('team_status',1);
        $query = $this->db->get('team');

        if ($query->num_rows()>0) {
            $res = $query->result_array();
        }

        return $res;
    }

    public function get_phase(){
        $res = [];

        // if(get_usr_profile_session('role') == 2){
        //     $this->db->where('phase_id <',7);
        // }
        $query = $this->db->get('phase');

        if ($query->num_rows()>0) {
            $res = $query->result_array();
        }

        return $res;
    }

    public function addNewProject(){

        // ad(convert_date_american_to_europe_format($this->input->post('start_date')));die;

        $start_date = convert_date_american_to_europe_format($this->input->post('start_date')).' '.'00:00:00';
        $end_date = convert_date_american_to_europe_format($this->input->post('end_date')).' '.'23:59:59';

		$data=array(

			'start_date'=>$start_date,
            'end_date'=>$end_date,
            'project_name'=>$this->input->post('project_name'),
            'project_description'=>$this->input->post('project_description'),
            'phase_id'=>$this->input->post('phase'),
            'team_id'=>$this->input->post('team'),
            'date_created'=> get_date().' '.get_time(),
            'created_by'=>$this->input->post('created_by'),
		);
		
		$this->db->insert('project',$data); 

		if($this->db->affected_rows() > 0){

			return true;
		}else{

			return false;
		}
	}

    public function getProjec(){

		$project_id=$this->input->get('project_id');

        $this->db->select('a.project_name,DATE(a.start_date) as start_date,a.project_id,DATE(a.end_date) as end_date,b.phase_name,c.team_name,project_description,a.team_id,a.phase_id');
        $this->db->from('project a');
        $this->db->join('phase b','a.phase_id=b.phase_id','left');
        $this->db->join('team c','a.team_id=c.team_id','left');
		$this->db->where('a.project_id',$project_id);
		$query=$this->db->get();

		if($query->num_rows()>0){

			return $query->row();
		}else{

			return false;
		}
	}

    public function deleteProject(){

		$data['project_status']=0;
        $project_id = $this->input->post('project_id');

		$this->db->where('project_id',$project_id);
		$this->db->update('project',$data);

		if($this->db->affected_rows()>0){
			return true;
		}else{

			return false;
		}
	}

    public function deleteTeam(){

		$data['team_status']=0;
        $team_id = $this->input->post('team_id');

		$this->db->where('team_id',$team_id);
		$this->db->update('team',$data);

		if($this->db->affected_rows()>0){
			return true;
		}else{

			return false;
		}
	}

    public function update_project(){

		$start_date = convert_date_american_to_europe_format($this->input->post('start_date')).' '.'00:00:00';
        $end_date = convert_date_american_to_europe_format($this->input->post('end_date')).' '.'23:59:59';

		$data=array(

			'start_date'=>$start_date,
            'end_date'=>$end_date,
            'project_name'=>$this->input->post('project_name'),
            'project_description'=>$this->input->post('project_description'),
            'phase_id'=>$this->input->post('phase'),
            'team_id'=>$this->input->post('team'),
            'dt_update'=> get_date().' '.get_time(),
            'created_by'=>$this->input->post('created_by'),
		);

        $phase_id = $this->input->post('phase');
        if($phase_id == 8){
            $data['dt_complete'] = get_date().' '.get_time();
        }

		$this->db->where('project_id',$this->input->post('project_id'));
		$this->db->update('project',$data);

		if($this->db->affected_rows()>0){

			return true;
		}else{

			return false;
		}

	}

    public function getTeamLists(){

        $res=[];

		$this->db->select('*');
        $this->db->from('team');
        $this->db->where('team_status',1);

        if($_GET && having_value($_GET['s_team'])){
            $this->db->where('team_id',$_GET['s_team']);
        }

        if($_GET && having_value($_GET['s_staff'])){
            $where = "FIND_IN_SET('".$_GET['s_staff']."', team_list)"; 
            $this->db->where($where);
        }

        //pagination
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
                $config["base_url"] = base_url() . "project/display_team";
                $config["uri_segment"] = 3;

                if ($_GET) 
				{
					$config['suffix'] = '?' . http_build_query($_GET, '', "&");
					$config['first_url'] = $config['base_url'].'?'.http_build_query($_GET);
				}

                $this->pagination->initialize($config);
                $data["pagination"] = $this->pagination->create_links();

                $result = $this->data_paginate($last_query, $data['total_row']);
                $data['team'] = $result;
                return $data;
            }
        
	}

    public function data_paginate($last_query,$total_row)
    {
        $config['uri_segment'] = 3;
        $config['per_page'] = 8;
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

    public function addNewTeam(){

		$data=array(
            'team_name'=>$this->input->post('team_name'),
            'created_by'=>$this->input->post('created_by'),
            'team_list'=>implode(',', $this->input->post('staff')),
            'dt_added'=> get_date().' '.get_time(),
		);
		
		$this->db->insert('team',$data); 

		if($this->db->affected_rows() > 0){

			return true;
		}else{

			return false;
		}
	}

    public function getTeam(){

		$team_id=$this->input->get('team_id');

        $this->db->select('*');
        $this->db->from('team');
		$this->db->where('team_id',$team_id);
		$query=$this->db->get();

		if($query->num_rows()>0){

			return $query->row();
		}else{

			return false;
		}
	}

    public function update_team(){

		$data=array(
            'team_name'=>$this->input->post('team_name'),
            'created_by'=>$this->input->post('created_by'),
            'team_list'=>implode(',', $this->input->post('edit_staff')),
            'dt_update'=> get_date().' '.get_time(),
		);

		$this->db->where('team_id',$this->input->post('team_id'));
		$this->db->update('team',$data);

		if($this->db->affected_rows()>0){

			return true;
		}else{

			return false;
		}

	}

    public function get_project_pic()
    {
        $arr_post = $_POST;

        if(having_value($arr_post['project_id']) && empty($arr_post['edit_project_id'])){
            $this->db->where('a.project_id',$arr_post['project_id']);
        }else{
            $this->db->where('a.project_id',$arr_post['edit_project_id']);
        }
        $res = [];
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

    public function getTotalProject(){

        $res = [];

        $this->db->select('COUNT(a.project_id) AS totalProject');
        $this->db->join('team b','a.team_id = b.team_id');
        $this->db->where('a.project_status',1);

        if(get_usr_profile_session('role') == 2){
            $staff_id = get_usr_profile_session('staff_id');
            $where = "FIND_IN_SET('".$staff_id."', b.team_list)";
            $this->db->where($where);
        }
        
        $query = $this->db->get('project a');
		
        if ($query->num_rows()>0) {
            $res = $query->result_array();
        }

        return $res;
    }

}