<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Comment extends CI_Controller {

	public function __construct()
    {
            parent::__construct();
            check_login_status();
            $this->load->model('comment_m');
            
    }

	public function index()
	{
        $this->getComment();
	}

    public function getComment(){

        $task_id = $_GET['task_id'];
        $rs_data = $this->comment_m->getCommentLists($task_id);

        $task_name = get_task_name($_GET['task_id']);

		$data=array(

			'modul'=>$task_name,
			'subModul' => "Comment",
			'content' => $this->load->view("comment/comment_v",$rs_data,true),

		);

		$this->load->view('template/main',$data);
    }

    public function add_comment(){

        if($_POST){
            $task_id = $this->input->post('task_id'); 
        }else{
            $task_id = $_GET['task_id'];
        }

		$result=$this->comment_m->addNewComment();

        if($result){
			$this->session->set_flashdata('comment',1);
			redirect('comment/getComment?task_id='.$task_id);
        }else{
            $this->session->set_flashdata('comment',2);
            redirect('comment/getComment?task_id='.$task_id);
        }

		// if($result){
        //     $blast_result=$this->blast_form($_POST);

        //     if($blast_result == 1){
		// 	$this->session->set_flashdata('comment',1);
		// 	redirect('comment/getComment?task_id='.$task_id);
        //     }else{
        //         $this->session->set_flashdata('comment',3);
        //         redirect('comment/getComment?task_id='.$task_id);
        //     }
        // }else{
        //     $this->session->set_flashdata('comment',2);
        //     redirect('comment/getComment?task_id='.$task_id);
        // }
	}

    public function daily_report(){

        $daily_report=$this->comment_m->get_daily_report();

        if(having_value($daily_report)){
            $date = get_date();
            $today = date('d M Y', strtotime($date));
            $message = '*DAILY SUMMARY REPORT* \n*DATE:* '.$today.'\n\n'.'';
            
            $x = 1;
            foreach($daily_report['d_report'] as $val){
                $task = explode(',', $val['task_name']);
                $task_detail = '';
                
                for($i=0; $i<count($task); $i++):
                    $task_detail .= ''.($i+1).'. '.$task[$i].'\n';
                    $x++;
                endfor;
                $message .= '*Name :* '.$val['staff_name'].'\n*Task :* \n'.$task_detail.'\n';
            }

            $blast_result=$this->blast_form($message);
        }
    }

    public function blast_form($post)
    {
        $arr_get = $post;
        
        $res = [];

        $this->db->select('*');
		$this->db->from('access_token');
		$data_token = $this->db->get()->row_array();

        $myPhone='+601162304497';

        $status = $this->api_blasting($myPhone,$data_token,$arr_get);

        if($status['status'] == 'success')
            {
                return 1;
            }
            else
            {
                return 2;
            }

    }

    public function api_blasting($phone_number,$access_token,$arr_get)
    {
        $action = 'send-message';
        $data['is_group'] = false;

        if($this->uri->segment(2) == 'daily_report'){

            $data['message'] = $arr_get;
        }else{
        $staff_name= get_staff_name($arr_get['staff_id']);
        // $comment=  $arr_get['comment'];

        $comment = str_replace(array('<p>', '</p>', '<b>' ,'</b>', '<ol>', '</ol>', '<ul>', '</ul>', '<li>','</li>','<i>','</i>','&nbsp;','<u>','</u>'), array('\n', '', '*', '*','', '', '', '','\n- ','','_','_','','',''), $arr_get['comment']);

        $task_name = get_task_name($arr_get['task_id']);

        $data['message'] = '*From :* '.$staff_name.' \n*Task :* '.$task_name.'\n\n*Message :* \n'.$comment.'';

        }

        $curl = curl_init();
        $ar['phone'] = $phone_number;
        $curl = curl_init();

        if($action  == 'send-message')
        {
            $url = $access_token['api_url'].$access_token['client_id'] .'/send-message';
            curl_setopt_array($curl, array(
                CURLOPT_POSTFIELDS =>'{"message":"'.$data['message'].'","phone":"'.$ar['phone'].'","isGroup":"'.$data['is_group'].'"}',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    "Authorization: Bearer $access_token[access_token]"
                    ),
            ));
        }
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_URL,$url);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        $response = curl_exec($curl);
        curl_close($curl);
        $status = json_decode($response,true);
        $res['status'] = $status['status'];
        return $res;
    }
	
    public function inbox(){
        $rs_data= $this->comment_m->getNotification();

		$data=array(

			'modul'=>'Inbox',
			'subModul' => "",
			'content' => $this->load->view("notification/notification_v",$rs_data,true),

		);

		$this->load->view('template/main',$data);
    }

    public function update_read_comment(){	

		$res_read_status=$this->comment_m->update_read_status();
	
		echo json_encode($res_read_status);
	
		}
}