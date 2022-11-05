<?php $var = $this->session->userdata('usr_profile'); ?>
<div class="col-12">
    <div class="card card-warning card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-search"></i>
                Filter
            </h3>
        </div>
        <form action="<?php echo base_url().'Task/display_all_task'?>" method="get">
        <div class="card-body">
            <div class="row">
            <div class="col-xs-12 col-md-3">
                    <div class="form-group">
                        <label>Start Date:</label>
                        <div class="input-group date" id="s_start_date" data-target-input="nearest">
                            <input name="s_start_date" id="s_start_date" type="text" class="form-control datetimepicker-input" data-target="#s_start_date" value="<?= isset($_GET['s_start_date']) && having_value($_GET['s_start_date']) ? $_GET['s_start_date'] : '' ?>"/>
                            <div class="input-group-append" data-target="#s_start_date" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-md-3">
                    <div class="form-group">
                        <label>End Date:</label>
                        <div class="input-group date" id="s_end_date" data-target-input="nearest">
                            <input name="s_end_date" id="s_end_date" type="text" class="form-control datetimepicker-input" data-target="#s_end_date" value="<?= isset($_GET['s_end_date']) && having_value($_GET['s_end_date']) ? $_GET['s_end_date'] : '' ?>"/>
                            <div class="input-group-append" data-target="#s_end_date" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-md-3">
                    <div class="form-group">
                        <label for="search_project">Project Name</label>
                        <select name="s_project" class="form-control select2">
                            <option value="">Nothing selected</option>
                            <?php if(isset($project_list) && having_value($project_list)): ?>
                                <?php foreach($project_list as $projects): ?>
                                    <option value="<?= $projects['project_id'] ?>" <?= isset($_GET['s_project']) && having_value($_GET['s_project']) && $_GET['s_project'] == $projects['project_id'] ? 'selected' : '' ?>><?= $projects['project_name'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <?php if($var['role'] != 2){ ?>
                <div class="col-xs-12 col-md-3">
                    <div class="form-group">
                        <label for="inputStatus">PIC</label>
                        <select name="s_pic" class="form-control select2">
                            <option value="">Nothing selected</option>
                            <?php if(isset($staff_list) && having_value($staff_list)): ?>
                                <?php foreach($staff_list as $pic): ?>
                                    <option value="<?= $pic['staff_id'] ?>" <?= isset($_GET['s_pic']) && having_value($_GET['s_pic']) && $_GET['s_pic'] == $pic['staff_id'] ? 'selected' : '' ?>><?= $pic['staff_name'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <?php } ?>

                <?php if($var['role'] == 1 || $var['role'] == 2){ ?>
                <div class="col-xs-12 col-md-3">
                    <div class="form-group">
                        <label for="inputStatus">Phase</label>
                        <select name="s_phase" class="form-control select2">
                            <option value="">Nothing selected</option>
                            <?php if(isset($phase_list) && having_value($phase_list)): ?>
                                <?php foreach($phase_list as $phases): ?>
                                    <option value="<?= $phases['phase_id'] ?>" <?= isset($_GET['s_phase']) && having_value($_GET['s_phase']) && $_GET['s_phase'] == $phases['phase_id'] ? 'selected' : '' ?>><?= $phases['phase_name'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <?php } ?>
            </div>
            <div class="row">
                <div class="col-xs-12 col-md-11">
                    
                </div>
                <div class="col-xs-12 col-md-1">
                    <button type="submit" class="btn btn-block bg-gradient-primary btn-sm">Search</button>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>

<div class="col-12">
    <div class="card card-primary">
        <div class="card-header project">
        </div>

        <!-- /.card-header -->
        <div class="card-body">
            <?php if($var['role'] == 1){ ?>
        	<div class="row" style="padding-bottom: 5px;">
	            <div class="col-sm-10">
	            	<button title="Add Task" class="fcbtn btn btn-outline btn-info btn-1e btn-md" style="border-radius: 0.60rem;" data-toggle="modal" data-target="#add_task_overall" style="font-size: 16px; padding: 6px"><i class="nav-icon fas fa-plus"></i> TASK</button>
	            </div>
	            <div class="col-sm-2">
	            </div>  
	        </div>
            <?php } ?>

            <?php if($this->session->flashdata('task')==1&&$this->session->flashdata('task')!=""){ ?>
                <div class="alert alert-success"><?php echo "New task added"; ?></div>
            <?php } else if($this->session->flashdata('task')==2&&$this->session->flashdata('task')!=""){ ?>
                <div class="alert alert-danger"><?php echo "Failed to add new task"; ?></div>
            <?php }else if($this->session->flashdata('task')==3&&$this->session->flashdata('task')!=""){ ?>
                <div class="alert alert-success"><?php echo "Task successfully update"; ?></div>
            <?php }else if($this->session->flashdata('task')==4&&$this->session->flashdata('task')!=""){ ?>
                <div class="alert alert-danger"><?php echo "Failed to update task"; ?></div>
            <?php } ?>
            <div class="table-responsive-md">
            <table class="table table-bordered" id="overall_task_table" style="margin-top: 1em">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th>Task Name</th>
                        <th width="12%">Phase</th>
                        <th>PIC</th>
                        <th>Due Date</th>
                        <th>Project</th>  
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        if(isset($task) && sizeof($task) > 0){
                            $page_limit = having_value($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
                            $x = 1 + $page_limit;
                            ?>
                        <?php foreach ($task as $key=>$val) {?>
                            <tr>
                                <td><?php echo $x; ?></td>
                                <td><?php echo $val['task_name']; ?></td>
                                <td>
                                    <!-- <?php echo $val['phase_name']; ?> -->
                                    <button type="button" class="btn phase btn-block btn-outline-<?php echo display_phase_color($val['phase_id']); ?>" style="border-radius: 0.9rem;border: 1px solid <?php echo display_new_task_color($val['phase_id']);?>;color: <?php echo display_new_task_color($val['phase_id']);?>;"><b><?php echo $val['phase_name']; ?></b></button>
                                </td>
                                <td><?php echo $val['staff_name']; ?></td>
                                <?php $today = get_date(); 
                                if($val['end_date'] < $today && $val['phase_id'] < 8){ ?>
                                    <td style="color: red"><?php echo date('M d',strtotime($val['start_date'])); ?> - <?php echo date('M d',strtotime($val['end_date'])); ?></td>
                                    <?php }else if($val['end_date'] > $today && $val['phase_id'] < 8){ ?> 
                                        <td><?php echo date('M d',strtotime($val['start_date'])); ?> - <?php echo date('M d',strtotime($val['end_date'])); ?></td>
    
                                    <?php }else{ ?> 
                                        <td>-</td>
    
                                    <?php } ?>
                                <td><?php echo $val['project_name']; ?></td>
                                <td>
                                    <a href="<?php echo base_url().'Comment/getComment?task_id='.$val['task_id']; ?>" style="font-size: 14px; padding:3px 6px" class="btn btn-primary btn-xs btn-outline btn-1d" title="Add Comment"><i class="fas fa-comment"></i></a>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-success btn-xs btn-outline btn-1d view_overall_task" data="<?php echo $val['task_id']; ?>" title="View Task"><i class="fas fa-eye"></i></a>

                                    <?php if($var['role'] == 1){ ?>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-warning btn-xs btn-outline btn-1d edit_overall_task" data="<?php echo $val['task_id']; ?>"><i class="fas fa-edit" title="Edit Project"></i></a>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-danger btn-xs btn-outline btn-1d delete_task_overall_page" data="<?php echo $val['task_id']; ?>"><i class="fas fa-trash-alt" title="Delete Task"></i></a>
                                    <?php } ?>

                                    <?php if($var['role'] != 1){ ?>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-warning btn-xs btn-outline btn-1d staff-edit_task" data="<?php echo $val['task_id']; ?>"><i class="fas fa-edit" title="Edit Project"></i></a>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php $x++;}?>
                            <?php }else{?>
                            <tr>
                                <td colspan="7">No Data</td>
                            <tr>
                        <?php } ?>
                </tbody>
            </table>
            </div>
            <div style="margin-top: 1em;" class="pagination"><?= isset($pagination) ? $pagination : '' ?></div>
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>

<form method="post" action="<?php echo base_url().'Task/add_task'?>">
	<div class="modal fade" id="add_task_overall">
        <div class="modal-dialog modal-md">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">CREATE NEW TASK</h4>
              				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                			<span aria-hidden="true">&times;</span>
             				</button>
            		</div>
		            <div class="modal-body">
                            <div class="row">
                                <div class="col-xs-12 col-md-6">
                                    <div class="form-group">
                                        <label>Start Date:</label>
                                        <div class="input-group date" id="start_date" data-target-input="nearest">
                                            <input name="start_date" id="start_date" type="text" class="form-control datetimepicker-input" data-target="#start_date">
                                            <div class="input-group-append" data-target="#start_date" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-md-6">
                                    <div class="form-group">
                                        <label>End Date:</label>
                                        <div class="input-group date" id="end_date" data-target-input="nearest">
                                            <input name="end_date" id="end_date" type="text" class="form-control datetimepicker-input" data-target="#end_date"/>
                                            <div class="input-group-append" data-target="#end_date" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="created_by" value="<?= $var['staff_id'] ?>">

                            <div class="form-group">
                                <label for="search_project">Project Name</label>
                                <select name="project_id" class="form-control select2" id="project_filter" onchange="checking_pic()">
                                    <option value="">Nothing selected</option>
                                    <?php if(isset($project_list) && having_value($project_list)): ?>
                                        <?php foreach($project_list as $projects): ?>
                                            <option value="<?= $projects['project_id'] ?>" <?= isset($_GET['project']) && having_value($_GET['project']) && $_GET['project'] == $projects['project_id'] ? 'selected' : '' ?>><?= $projects['project_name'] ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

			              	<div class="form-group">
			                    <label>Task Name</label>
			                        <input type="text" class="form-control" name="task_name" required>
			                </div>

                            <div class="form-group">
			                    <label>Description</label>
                                    <textarea class="form-control form-control-sm" placeholder="" id="task_description" name="task_description" style="height:150px"></textarea>
			                </div>
                            <div class="row">
                                <div class="col-xs-12 col-md-6">
                                    <div class="form-group">
                                        <label for="inputStatus">Phase</label>
                                        <select name="phase" class="form-control select2">
                                            <option value="">Nothing selected</option>
                                            <?php if(isset($phase_list) && having_value($phase_list)): ?>
                                                <?php foreach($phase_list as $phase): ?>
                                                    <option value="<?= $phase['phase_id'] ?>" <?= isset($_GET['phase']) && having_value($_GET['phase']) && $_GET['phase'] == $phase['phase_id'] ? 'selected' : '' ?>><?= $phase['phase_name'] ?></option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-md-6">
                                    <div class="form-group">
                                        <label for="inputStatus">PIC</label>
                                            <select name="pic" class="form-control select2" id="pic_filter">
                                        </select>
                                    </div>
                                </div>
                            </div>
		            </div>
		            <div class="modal-footer justify-content-between">
		              <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
		              <button type="submit" class="btn btn-success">Submit</button>
		            </div>
		          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
</form>

<div class="modal fade" id="view_task_overall" style="display: none">
    <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">TASK DETAIL</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                </div>
                <div class="modal-body">
                        <div class="row">
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label>Start Date:</label>
                                    <div class="input-group date" id="start_date" data-target-input="nearest">
                                        <input name="start_date" id="start_date" type="text" class="form-control datetimepicker-input" data-target="#start_date" readonly>
                                        <div class="input-group-append" data-target="#start_date" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label>End Date:</label>
                                    <div class="input-group date" id="end_date" data-target-input="nearest">
                                        <input name="end_date" id="end_date" type="text" class="form-control datetimepicker-input" data-target="#end_date" readonly/>
                                        <div class="input-group-append" data-target="#end_date" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="search_project">Project Name</label>
                            <input type="text" class="form-control" name="project_name" readonly>
                        </div>

                        <div class="form-group">
                            <label>Task Name</label>
                                <input type="text" class="form-control" name="task_name" readonly>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                                <textarea class="form-control form-control-sm" placeholder="" id="task_description" name="task_description" style="height:150px" readonly></textarea>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label for="inputStatus">Phase</label>
                                    <input type="text" class="form-control" name="phase_name" readonly>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label for="inputStatus">PIC</label>
                                    <input type="text" class="form-control" name="staff_name" readonly>
                                    </select>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer justify-content-right">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
                </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
<form method="post" action="<?php echo base_url().'Task/admin_edit_task_overall'?>">
    <div class="modal fade" id="edit_task_overall" style="display: none">
    <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">EDIT TASK</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                </div>
                <div class="modal-body">
                        <div class="row">
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label>Start Date:</label>
                                    <div class="input-group date" id="edit_start_date" data-target-input="nearest">
                                        <input name="start_date" id="start_date" type="text" class="form-control datetimepicker-input" data-target="#edit_start_date">
                                        <div class="input-group-append" data-target="#edit_start_date" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label>End Date:</label>
                                    <div class="input-group date" id="edit_end_date" data-target-input="nearest">
                                        <input name="end_date" id="end_date" type="text" class="form-control datetimepicker-input" data-target="#edit_end_date"/>
                                        <div class="input-group-append" data-target="#edit_end_date" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="task_id">

                        <div class="form-group">
                                <label for="search_project">Project Name</label>
                                <select name="edit_project_filter" class="form-control select2" id="edit_project_filter" onchange="checking_pic()">
                                    <option value="">Nothing selected</option>
                                    <?php if(isset($project_list) && having_value($project_list)): ?>
                                        <?php foreach($project_list as $projects): ?>
                                            <option value="<?= $projects['project_id'] ?>" <?= isset($_GET['edit_project_filter']) && having_value($_GET['edit_project_filter']) && $_GET['edit_project_filter'] == $projects['project_id'] ? 'selected' : '' ?>><?= $projects['project_name'] ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                        <div class="form-group">
                            <label>Task Name</label>
                                <input type="text" class="form-control" name="task_name">
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                                <textarea class="form-control form-control-sm" placeholder="" id="task_description" name="task_description" style="height:150px"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label for="inputStatus">Phase</label>
                                    <select name="edit_phase" id="edit_phase" class="form-control select2">
                                        <option value="">Nothing selected</option>
                                        <?php if(isset($phase_list) && having_value($phase_list)): ?>
                                            <?php foreach($phase_list as $phase): ?>
                                                <option value="<?= $phase['phase_id'] ?>" <?= isset($_GET['edit_phase']) && having_value($_GET['edit_phase']) && $_GET['edit_phase'] == $phase['phase_id'] ? 'selected' : '' ?>><?= $phase['phase_name'] ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label for="inputStatus">PIC</label>
                                        <select name="edit_pic_filter" id="edit_pic_filter" class="form-control select2">
                                            <option value="">Nothing selected</option>
                                            <?php if(isset($staff_list) && having_value($staff_list)): ?>
                                                <?php foreach($staff_list as $pic): ?>
                                                    <option value="<?= $pic['staff_id'] ?>" <?= isset($_GET['s_pic']) && having_value($_GET['s_pic']) && $_GET['s_pic'] == $pic['staff_id'] ? 'selected' : '' ?>><?= $pic['staff_name'] ?></option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
                </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
</form>

    <form method="post" action="<?php echo base_url().'Task/staff_edit_task'?>">
	<div class="modal fade" id="edit_task_staff">
        <div class="modal-dialog modal-md">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">UPDATE YOUR TASK</h4>
              				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                			<span aria-hidden="true">&times;</span>
             				</button>
            		</div>
		            <div class="modal-body">
                        <div class="form-group">
                            <label>Task Name</label>
                                <input type="text" class="form-control" name="task_name" readonly>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                                <textarea class="form-control form-control-sm" placeholder="" id="task_description" name="task_description" style="height:180px"></textarea>
                        </div>

                        <input type="hidden" name="task_id">

                        <div class="form-group">
                            <label for="inputStatus">Phase</label>
                            <select name="phase_s" id="phase_s" class="form-control select2">
                                <option value="">Nothing selected</option>
                                <?php if(isset($phase_list) && having_value($phase_list)): ?>
                                    <?php foreach($phase_list as $phase): ?>
                                        <option value="<?= $phase['phase_id'] ?>" <?= isset($_GET['phase']) && having_value($_GET['phase']) && $_GET['phase'] == $phase['phase_id'] ? 'selected' : '' ?>><?= $phase['phase_name'] ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
		            </div>
		            <div class="modal-footer justify-content-between">
		              <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
		              <button type="submit" class="btn btn-success">Submit</button>
		            </div>
		          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
</form>

<script>

$(document).ready(function() {
        $("#pic_filter").val('');
        $("#project_filter").val('');

        $("#edit_pic_filter").val('');
        $("#edit_project_filter").val('');
    });

    function checking_pic() {
        var project_id = $("#project_filter").val();
        var edit_project_id = $("#edit_project_filter").val();

        $.ajax({
            url: "<?php echo base_url().'Project/get_project_pic'?>",
            type: "POST",
            data: {
                project_id: project_id,
                edit_project_id: edit_project_id
            },
            dataType: "json",
            success: function(response) {
                var len = response.length;

                $("#pic_filter").empty();
                for (var i = 0; i < len; i++) {
                    var staff_id = response[i]['staff_id'];
                    var staff_name = response[i]['staff_name'];


                    $("#pic_filter").append("<option value='" + staff_id + "'>" + staff_name + "</option>");
                    $("#edit_pic_filter").append("<option value='" + staff_id + "'>" + staff_name + "</option>");

                }
            }
        });

    }

    $('#overall_task_table').on('click','.view_overall_task',function(){

        var task_id=$(this).attr('data');
        $('#view_task_overall').modal('show');

        $.ajax({

            type: 'ajax',
            method:'get',
            url   :'<?php echo base_url().'Task/get_task'?>',
            data  : {task_id:task_id},
            async : false,
            dataType:'json',
            success: function(data){
            
            $('input[name=start_date]').val(data.start_date);
            $('input[name=project_name]').val(data.project_name);
            $('input[name=task_id]').val(data.task_id);
            $('input[name=end_date]').val(data.end_date);
            $('input[name=task_name]').val(data.task_name);
            $('input[name=phase_name]').val(data.phase_name);
            $('input[name=staff_name]').val(data.staff_name);
            $("textarea#task_description").val(data.task_description);
            // $('#phase option[value="' + data.phase_id + '"]').prop('selected', true);            
            // $('#pic option[value="' + data.staff_id + '"]').prop('selected', true);
                
            }

        });// end ajax

    });

    $('#overall_task_table').on('click','.edit_overall_task',function(){

    var task_id=$(this).attr('data');
    $('#edit_task_overall').modal('show');

    $.ajax({

        type: 'ajax',
        method:'get',
        url   :'<?php echo base_url().'Task/get_task'?>',
        data  : {task_id:task_id},
        async : false,
        dataType:'json',
        success: function(data){
        
        $('input[name=start_date]').val(data.start_date);
        $('#edit_project_filter option[value="' + data.project_id + '"]').prop('selected', true); 
        $('input[name=task_id]').val(data.task_id);
        $('input[name=end_date]').val(data.end_date);
        $('input[name=task_name]').val(data.task_name);
        $("textarea#task_description").val(data.task_description);
        $('#edit_phase option[value="' + data.phase_id + '"]').prop('selected', true);            
        $('#edit_pic_filter option[value="' + data.staff_id + '"]').prop('selected', true);
            
        }

    });// end ajax

    });

    $('#overall_task_table').on('click','.staff-edit_task',function(){

        var task_id=$(this).attr('data');
        $('#edit_task_staff').modal('show');

        $.ajax({

            type: 'ajax',
            method:'get',
            url   :'<?php echo base_url().'Task/get_task'?>',
            data  : {task_id:task_id},
            async : false,
            dataType:'json',
            success: function(data){
            let a = data.phase_id;
            $('input[name=task_name]').val(data.task_name);
            $('input[name=task_id]').val(data.task_id);
            $("textarea#task_description").val(data.task_description);
            // document.querySelector(`#phase_s>option[value="5"]`).setAttribute('selected')

            $('#phase_s option[value="' + data.phase_id + '"]').prop('selected', true); 
            }

        });

    });

    $('#overall_task_table').on('click','.delete_task_overall_page',function(){
    event.preventDefault();
            Swal.fire({
                title: 'Are you sure to delete this task?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Submit'
            }).then((result) => {
                if (result.value) {
                    debugger
                    var task_id=$(this).attr('data');
                    console.log(task_id)

                    $.ajax({
                        url: '<?php echo base_url().'Task/delete_task'?>',
                        type: 'POST',
                        data: {
                            task_id: task_id
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response == true) {
                                Swal.fire(
                                    'Deleted!',
                                    'The task is deleted',
                                    'success'
                                ).then((result) => {
                                location.reload();
                            });

                            } else {

                                Swal.fire(
                                    'Error!',
                                    'Failed to remove task.',
                                    'warning'
                                ).then((result) => {
                                location.reload();
                            });
                            }
                        }
                    });

                }
            });
    
    });
</script>