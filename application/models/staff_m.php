<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff_m extends CI_Model {

    public function get_staff(){
        $res = [];
        $this->db->where('staff_status',1);
        $this->db->where('role >',1);
        $query = $this->db->get('staff_main');

        if ($query->num_rows()>0) {
            $res = $query->result_array();
        }

        return $res;
    }

    public function getTotalStaff(){

        $res = [];

        $this->db->select('COUNT(staff_id) AS totalStaff');
        $this->db->where('staff_status',1); 
        $this->db->where('role !=',1);        
        $query = $this->db->get('staff_main');
		
        if ($query->num_rows()>0) {
            $res = $query->result_array();
        }

        return $res;
    }

    public function addNewStaff(){

        $password=sha1($this->input->post('password'));

		$data=array(

            'staff_name'=>$this->input->post('staff_name'),
            'phone_tel'=>$this->input->post('phone'),
            'role'=>$this->input->post('role'),
            'username'=>$this->input->post('username'),
            'password'=>$password,
            'dt_added'=> get_date().' '.get_time(),
            'created_by'=>$this->input->post('created_by'),
		);
		
		$this->db->insert('staff_main',$data); 

		if($this->db->affected_rows() > 0){

			return true;
		}else{

			return false;
		}
	}

    public function getstaffLists(){
        $res = [];

        if($_GET && having_value($_GET['s_staff'])){
            $this->db->where('staff_id',$_GET['s_staff']);
        }

        $this->db->where('staff_status',1);
        $query = $this->db->get('staff_main');

        $res = $query->result_array();
        $last_query = $this->db->last_query($res);
        $query = $this->db->query($last_query);

        if($query->num_rows() > 0)
            {
                $page = $this->uri->segment(3) ? $this->uri->segment(3) : '0';

                $data['total_row'] = $query->num_rows();
                $config["total_rows"] = $data['total_row'];
                $config["per_page"] = 8;
                $config["base_url"] = base_url() . "staff/display_staff";
                $config["uri_segment"] = 3;

                if ($_GET) 
				{
					$config['suffix'] = '?' . http_build_query($_GET, '', "&");
					$config['first_url'] = $config['base_url'].'?'.http_build_query($_GET);
				}

                $this->pagination->initialize($config);
                $data["pagination"] = $this->pagination->create_links();

                $result = $this->data_paginate($last_query, $data['total_row']);
                $data['staff'] = $result;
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

    public function getStaff(){

		$staff_id=$this->input->get('staff_id');

        $this->db->select('*');
        $this->db->from('staff_main');
        $this->db->where('staff_id',$staff_id);
		$query=$this->db->get();

		if($query->num_rows()>0){

			return $query->row();
		}else{

			return false;
		}
	}

    public function update_staff(){

        $data['staff_name'] = $this->input->post('staff_name');
        $data['phone_tel'] = $this->input->post('phone');
        $data['role'] = $this->input->post('role');
        $data['username'] = $this->input->post('username');

        if(having_value($_POST['password'])){
            $password=sha1($this->input->post('password'));
            $data['password'] = $password;
        }

		$this->db->where('staff_id',$this->input->post('staff_id'));
		$this->db->update('staff_main',$data);

		if($this->db->affected_rows()>0){

			return true;
		}else{

			return false;
		}

	}

    public function deleteStaff(){

		$data['staff_status']=0;
        $staff_id = $this->input->post('staff_id');

		$this->db->where('staff_id',$staff_id);
		$this->db->update('staff_main',$data);

		if($this->db->affected_rows()>0){
			return true;
		}else{

			return false;
		}
	}

}