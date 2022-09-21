<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function __construct()
    {
            parent::__construct();
            // Your own constructor code
            
    }

	public function index()
	{
		$this->login_page();
	}

	public function login_page()
	{
		$var = $this->session->userdata('usr_profile');

        if(isset($var['logged_in']) && $var['logged_in'] == TRUE)
        {
            redirect('dashboard', 'refresh');
        }
        else if (isset($_GET) && !empty($_GET['username']) && !empty($_GET['password'])) 
        {
            $username = $_GET['username'];
            $password =$_GET['password'];
            $rs = $this->validate_input_link($username,$password);
        }
        else if ($_POST) 
        {
            $username = $this->input->post('username');
            $password =$this->input->post('password');
            $rs = $this->validate_input($username,$password);
			echo json_encode($rs);
        } 
        else 
        {
			$this->load->view('login/login_v');
        }
	}

	function validate_input($username='',$password='')
    {
        # validation
        if ($username == '') 
        {
			$data['message'] = "Please enter username";
			$data['status'] = 'error';
            // redirect('login');
        } 
        else if ($password == '') 
        {
			$data['message'] = "Please enter password";
			$data['status'] = 'error';
        }
        else 
        {   
            
            if(isset($_POST)){
                $query_staff = $this->db->query("SELECT * FROM `staff_main` WHERE (`username` = ".$this->db->escape($username).") AND `password` = ".$this->db->escape(sha1($password)));
            }

            if ($query_staff->num_rows() > 0) 
            {
                $data['user'] = $query_staff->row_array();
                $this->get_user($data['user']);
                
				$data['status'] = 'success';
				$data['message'] = $this->config->base_url().'dashboard';
			}else{
                $data['message'] = "Username or password is invalid.";
                $data['status'] = 'error';
            }
        }

		return $data;
    }

    function validate_input_link($username,$password)
    {
            $query_staff = $this->db->query("SELECT * FROM `staff_main` WHERE (`username` = ".$this->db->escape($username).") AND `password` = ".$this->db->escape(($password)));

            if ($query_staff->num_rows() > 0) 
            {
                $data['user'] = $query_staff->row_array();
                $this->get_user($data['user']);
                
				$data['message'] = $this->config->base_url().'dashboard';
			}
            else 
            {
                echo "<script>
                    alert('Invalid username or password!');
                    document.location='login_page';
                    </script>";
                // $this->load->view('login/login_v');
                $data= '';

            }

		return $data;
    }

	public function get_user($data)
    {
        $data['logged_in'] = TRUE;
        $this->session->set_userdata('usr_profile', $data);
    }

    public function logout(){

		$this->session->sess_destroy();
		redirect('login');
	}

}

