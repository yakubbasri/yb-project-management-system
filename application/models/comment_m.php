<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Comment_m extends CI_Model {

	public function getCommentLists($task_id){

        $res=[];

        $this->db->select('group_concat(a.comment) as comment, group_concat(a.dt_added) as dt_added, group_concat(a.staff_id) as staff_id,a.task_id,DATE(a.dt_added) as date, `b`.`task_name`, group_concat(c.role) as role');
        $this->db->from('comment a');
        $this->db->join('task b','a.task_id = b.task_id', 'left');
        $this->db->join('staff_main c','c.staff_id = a.staff_id', 'left');
		$this->db->where('a.task_id',$task_id);
        $this->db->group_by('DATE(a.dt_added)');
        $this->db->order_by('a.dt_added');
        
        $query = $this->db->get();
        // ad($this->db->last_query());die;

        if ($query->num_rows()>0) {
            $res['comment'] = $query->result_array();
        }
        return $res;
        
	}

    public function addNewComment(){

		$data=array(
            'task_id'=>$this->input->post('task_id'),
            'staff_id'=>$this->input->post('staff_id'),
            'comment'=>$this->input->post('comment'),
            'dt_added'=> get_date().' '.get_time(),
		);
		
		$this->db->insert('comment',$data); 

		if($this->db->affected_rows() > 0){

			return true;
		}else{

			return false;
		}
	}

    public function getNotification(){

        $res=[];

        $this->db->select('a.*,c.project_id');
        $this->db->from('comment a');
        $this->db->join('task b','a.task_id = b.task_id','left');
        $this->db->join('project c','c.project_id = b.project_id','left');
        $this->db->order_by('a.dt_added','DESC');

        if($_GET && having_value($_GET['search_main'])){
            $this->db->join('staff_main d','a.staff_id = d.staff_id');
            $this->db->like('a.comment', $_GET['search_main']);
            $this->db->or_like('d.staff_name', $_GET['search_main']);
            $this->db->or_like('b.task_name', $_GET['search_main']);
        }
        
        $query = $this->db->get();
        $res = $query->result_array();
        $last_query = $this->db->last_query($res);
        $query = $this->db->query($last_query);

        if($query->num_rows() > 0)
            {
                $page = $this->uri->segment(3) ? $this->uri->segment(3) : '0';

                $data['total_row'] = $query->num_rows();
                $config["total_rows"] = $data['total_row'];
                $config["per_page"] = 15;
                $config["base_url"] = base_url() . "comment/inbox";
                $config["uri_segment"] = 3;

                if ($_GET) 
				{
					$config['suffix'] = '?' . http_build_query($_GET, '', "&");
					$config['first_url'] = $config['base_url'].'?'.http_build_query($_GET);
				}

                $this->pagination->initialize($config);
                $data["pagination"] = $this->pagination->create_links();

                $result = $this->data_paginate($last_query, $data['total_row']);
                $data['notification'] = $result;
                return $data;
            }
        
	}

    public function data_paginate($last_query,$total_row)
    {
        $config['uri_segment'] = 3;
        $config['per_page'] = 15;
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

    public function update_read_status(){

        $data['read_status'] = 1;

		$this->db->where('comment_id',$this->input->get('comment_id'));
		$this->db->update('comment',$data);

		if($this->db->affected_rows()>0){

			return true;
		}else{

			return false;
		}

	}

    public function get_daily_report(){

        $res=[];

        $today = get_date();

        $this->db->select('d.staff_name,group_concat(b.task_name) as task_name');
        $this->db->from('comment a');
        $this->db->join('task b','a.task_id = b.task_id','left');
        $this->db->join('staff_main d','d.staff_id = a.staff_id','left');
        $this->db->where('d.role !=',1);
        $this->db->where('DATE(a.dt_added)',$today);
        $this->db->group_by('a.staff_id');

        $query = $this->db->get();

        if ($query->num_rows()>0) {
            $res['d_report'] = $query->result_array();

        }
        return $res;
    }

}