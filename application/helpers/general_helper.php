<?php  if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Array debug
 *
 * @access  public
 * @param   string
 * @return  string
 */ 
function ad($data){
    # Array Debug
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}

/* ==============================================
 * Convert Date From Europe to America Format
 * AND return SQL format Y-m-d
 * STRTOTIME only can read America Format -- m/d/Y
 * FYI, Europe format d/m/Y
 * ==============================================
 */
function convert_date_american_to_europe_format($date,$platform_type=null){
    $american_date_format = str_replace('/', '-', $date);
    if($platform_type == 'shopee'){
        $sql_date_format = date('Y-m-d H:i:s', strtotime($american_date_format));
    }else{
        $sql_date_format = date('Y-m-d', strtotime($american_date_format));
    }
    return $sql_date_format;
}

/*
* SPACE is not empty - Please do trim before using this function for your own purpose
*  var_dump(having_value(0));        // true
   var_dump(having_value(0000));     // true
   var_dump(having_value("    0"));  // true
   var_dump(having_value(""));       // false
   var_dump(having_value("  "));     // true
   var_dump(having_value('\t'));     // true
   var_dump(having_value(''));       // false
   var_dump(having_value('o'));      // true
   var_dump(having_value('O'));      // true
   var_dump(having_value('0'));      //true
   var_dump(having_value(null));     //false
   var_dump(having_value());         //false
*/
function having_value($val='')
{
    if(is_array($val) || is_object($val)):
        $logic_empty = empty($val);
        return !$logic_empty; 
    else:
        $ascii = ord($val);
        if($ascii==48 || $ascii=0 || $ascii==32):
            return true;
        else:
            $logic_empty = empty($val);
            return !$logic_empty;             
        endif;
    endif;
}

/*
 * To check user login status
 * redirect to login page if not login
 */
function check_login_status()
{
    $obj =& get_instance();    
    $usr_profile = $obj->session->userdata('usr_profile');
    $staff_id = $usr_profile['staff_id'];
    if(!having_value($staff_id)){
        // $obj->session->set_userdata('previous_url', current_url());
        redirect('login');
    }
}

/*
 * Get usr_profile session 
 */
function get_usr_profile_session($parameter='')
{
    $obj =& get_instance();    
    $data = $obj->session->userdata('usr_profile');
    if($parameter){
        $data = isset($data[$parameter]) ? $data[$parameter] : NULL;
    }
    return $data;
}

/* =================
 * Date function
 * =================
 */
function get_date(){
    
    $current_date_arr = new DateTime("now", new DateTimeZone('Asia/Kuala_Lumpur'));
    return $current_date_arr->format('Y-m-d');

}

/* ============
 * Get Time
 * ============
 */
function get_time(){
    $current_date_arr = new DateTime("now", new DateTimeZone('Asia/Kuala_Lumpur'));
    return $current_date_arr->format('H:i:s');
}

function get_staff_name($staff_id){
    $dt =& get_instance();
    $dt->db->select('staff_name');
    $dt->db->where('staff_id',$staff_id);
    $query=$dt->db->get('staff_main');
    
    if ($query->num_rows()>0) {
        $res = $query->row_array();
        
        return $res['staff_name'];
    }else{
        return '-';
    }
}

function get_phase_name($phase_id){
    $dt =& get_instance();
    $dt->db->select('phase_name');
    $dt->db->where('phase_id',$phase_id);
    $query=$dt->db->get('phase');
    
    if ($query->num_rows()>0) {
        $res = $query->row_array();
        
        return $res['phase_name'];
    }else{
        return '-';
    }
}

function get_task_name($task_id){
    $dt =& get_instance();
    $dt->db->select('task_name');
    $dt->db->where('task_id',$task_id);
    $query=$dt->db->get('task');
    
    if ($query->num_rows()>0) {
        $res = $query->row_array();
        
        return $res['task_name'];
    }else{
        return '-';
    }
}

function get_project_name($project_id){
    $dt =& get_instance();
    $dt->db->select('project_name');
    $dt->db->where('project_id',$project_id);
    $query=$dt->db->get('project');
    
    if ($query->num_rows()>0) {
        $res = $query->row_array();
        
        return $res['project_name'];
    }else{
        return '-';
    }
}

function display_phase_color($phase_id){
    if ($phase_id == 1) {        
        return 'dark';
    }else if($phase_id ==2){
        return 'primary';
    }else if($phase_id ==3){
        return 'secondary';
    }else if($phase_id ==4){
        return 'danger';
    }else if($phase_id ==5){
        return 'info';
    }else if($phase_id ==6){
        return '';
    }else if($phase_id == 7){
        return '';
    }else{
        return 'success';
    }
}

function display_new_task_color($phase_id){
    if ($phase_id == 6) {        
        return '#6600cc';
    }else if($phase_id == 7){
        return '#cc6600';
    }else{
        return '';
    }
}