<?php $var = $this->session->userdata('usr_profile'); ?>
<div class="col-12">
    <div class="card card-warning card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-search"></i>
                Filter
            </h3>
        </div>
        <form action="<?php echo base_url().'Task/getProjectTask'?>" method="get">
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
                <?php if($var['role'] != 2 ){ ?>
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
                <input type="hidden" name="project_id" value="<?php echo $_GET['project_id'] ?>">
                <div class="col-xs-12 col-md-3">
                    
                </div>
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
        	<div class="row" style="padding-bottom: 5px;">
	            <div class="col-sm-10">
	            	<button title="Add Task" class="fcbtn btn btn-outline btn-info btn-1e btn-md" style="border-radius: 0.60rem;" data-toggle="modal" data-target="#add_task" style="font-size: 16px; padding: 6px"><i class="nav-icon fas fa-plus"></i> TASK</button>
	            </div>
	            <div class="col-sm-2">
	            </div>  
	        </div>

            <?php if($this->session->flashdata('task')==1&&$this->session->flashdata('task')!=""){ ?>
                <div class="alert alert-success"><?php echo "New task added"; ?></div>
            <?php } else if($this->session->flashdata('task')==2&&$this->session->flashdata('task')!=""){ ?>
                <div class="alert alert-danger"><?php echo "Failed to add new task"; ?></div>
            <?php }else if($this->session->flashdata('task')==3&&$this->session->flashdata('task')!=""){ ?>
                <div class="alert alert-success"><?php echo "Task successfully updated"; ?></div>
            <?php }if($this->session->flashdata('task')==4&&$this->session->flashdata('task')!=""){ ?>
                <div class="alert alert-danger"><?php echo "Failed to update task"; ?></div>
            <?php } ?>
            <div class="table-responsive-md">
            <table class="table table-bordered" id="task_table" style="margin-top: 1em">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th>Task Name</th>
                        <th width="12%">Phase</th>
                        <th>PIC</th>
                        <th>Due Date</th> 
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $bil=1; 
                        if(isset($task)){?>
                        <?php foreach ($task as $key=>$val) {?>
                            <tr>
                                <td><?php echo $bil; ?></td>
                                <td><?php echo $val['task_name']; ?></td>
                                <td>
                                    <!-- <?php echo $val['phase_name']; ?> -->
                                    <button type="button" class="btn phase btn-block btn-outline-<?php echo display_phase_color($val['phase_id']); ?>" style="border-radius: 0.9rem;border: 1px solid <?php echo display_new_task_color($val['phase_id']);?>;color: <?php echo display_new_task_color($val['phase_id']);?>;"><b><?php echo $val['phase_name']; ?></b></button>
                                </td>
                                <td><?php echo $val['staff_name']; ?></td>
                                <?php $today = get_date(); 
                                if($val['end_date'] < $today && $val['phase_id'] < 8){ ?>
                                    <td style="color: red"><?php echo date('M d',strtotime($val['start_date'])); ?> - <?php echo date('M d',strtotime($val['end_date'])); ?></td>
                                    <?php }else if(($val['end_date'] > $today && $val['phase_id'] < 8)){ ?> 
                                        <td><?php echo date('M d',strtotime($val['start_date'])); ?> - <?php echo date('M d',strtotime($val['end_date'])); ?></td>
    
                                    <?php }else{ ?> 
                                        <td>-</td>
    
                                    <?php } ?>
                                <td>
                                    <a href="<?php echo base_url().'Comment/getComment?task_id='.$val['task_id']; ?>" style="font-size: 14px; padding:3px 6px" class="btn btn-primary btn-xs btn-outline btn-1d" title="Add Comment"><i class="fas fa-comment"></i></a>
                                    <a href="javascript:;" data="<?php echo $val['task_id']; ?>" style="font-size: 14px; padding:3px 6px" class="btn btn-success btn-xs btn-outline btn-1d view_task" title="View Task"><i class="fas fa-eye"></i></a>

                                    <?php if($var['role'] == 1){ ?>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-warning btn-xs btn-outline btn-1d edit_task" data="<?php echo $val['task_id']; ?>"><i class="fas fa-edit" title="Edit Task"></i></a>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-danger btn-xs btn-outline btn-1d delete_task" data="<?php echo $val['task_id']; ?>"><i class="fas fa-trash-alt" title="Delete Task"></i></a>
                                    <?php } ?>

                                    <?php if($var['role'] != 1){ ?>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-warning btn-xs btn-outline btn-1d staff_edit_task" data="<?php echo $val['task_id']; ?>"><i class="fas fa-edit" title="Edit Project"></i></a>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php $bil++;}?>
                            <?php }else{?>
                            <tr>
                                <td colspan="6">No Data</td>
                            <tr>
                        <?php } ?>
                </tbody>
            </table>
            </div>
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>

<form method="post" action="<?php echo base_url().'Task/add_task'?>">
	<div class="modal fade" id="add_task">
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
			                    <label>Task Name</label>
			                        <input type="text" class="form-control" name="task_name" required>
			                </div>

                            <input type="hidden" name="project_id" value="<?php echo $_GET['project_id'];?>">

                            <div class="form-group">
			                    <label>Description</label>
                                    <textarea class="form-control form-control-sm" placeholder="" id="task_description" name="task_description" style="height:150px"></textarea>
			                </div>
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
                            <div class="form-group">
                                <label for="inputStatus">PIC</label>
                                <select name="pic" class="form-control select2">
                                    <option value="">Nothing selected</option>
                                    <?php if(isset($team_pic_list) && having_value($team_pic_list)): ?>
                                        <?php foreach($team_pic_list as $pic): ?>
                                            <option value="<?= $pic['staff_id'] ?>" <?= isset($_GET['pic']) && having_value($_GET['pic']) && $_GET['pic'] == $pic['staff_id'] ? 'selected' : '' ?>><?= $pic['staff_name'] ?></option>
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

<form method="post" action="<?php echo base_url().'Task/edit_task'?>">
	<div class="modal fade" id="modal-task-edit" style="display: none;">
        <div class="modal-dialog modal-md">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">UPDATE TASK</h4>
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

                            <input type="hidden" name="created_by" value="<?= $var['staff_id'] ?>">

			              	<div class="form-group">
			                    <label>Task Name</label>
			                        <input type="text" class="form-control" name="task_name" required>
			                </div>

                            <input type="hidden" name="project_id" value="<?php echo $_GET['project_id'];?>">

                            <input type="hidden" name="task_id">

                            <div class="form-group">
			                    <label>Description</label>
                                    <textarea class="form-control form-control-sm" placeholder="" id="task_description" name="task_description" style="height:150px"></textarea>
			                </div>
                            <div class="form-group">
                                <label for="inputStatus">Phase</label>
                                <select name="phase" id="phase" class="form-control select2">
                                    <option value="">Nothing selected</option>
                                    <?php if(isset($phase_list) && having_value($phase_list)): ?>
                                        <?php foreach($phase_list as $phase): ?>
                                            <option value="<?= $phase['phase_id'] ?>"><?= $phase['phase_name'] ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="inputStatus">PIC</label>
                                <select name="pic" id="pic" class="form-control select2">
                                    <option value="">Nothing selected</option>
                                    <?php if(isset($team_pic_list) && having_value($team_pic_list)): ?>
                                    <?php foreach($team_pic_list as $pic): ?>
                                        <option value="<?= $pic['staff_id'] ?>"><?= $pic['staff_name'] ?></option>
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

<form method="post" action="<?php echo base_url().'Task/edit_task'?>">
	<div class="modal fade" id="task_staff_edit">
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
                                <textarea class="form-control form-control-sm" placeholder="" id="task_description" name="task_description" style="height:200px"></textarea>
                        </div>

                        <input type="hidden" name="task_id">
                        <input type="hidden" name="project_id" value="<?php echo $_GET['project_id'];?>">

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

<div class="modal fade" id="modal-task-view" style="display: none;">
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
			                    <label>Task Name</label>
			                        <input type="text" class="form-control" name="task_name" readonly>
			                </div>

                            <div class="form-group">
			                    <label>Description</label>
                                    <textarea class="form-control form-control-sm" placeholder="" id="task_description" name="task_description" style="height: 180px" readonly></textarea>
			                </div>
                            <div class="form-group">
			                    <label>Phase</label>
			                        <input type="text" class="form-control" name="phase" readonly>
			                </div>
                            <div class="form-group">
			                    <label>PIC</label>
			                        <input type="text" class="form-control" name="pic" readonly>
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

<script>

    $('#task_table').on('click','.edit_task',function(){

        var task_id=$(this).attr('data');
        $('#modal-task-edit').modal('show');

        $.ajax({

            type: 'ajax',
            method:'get',
            url   :'<?php echo base_url().'Task/get_task'?>',
            data  : {task_id:task_id},
            async : false,
            dataType:'json',
            success: function(data){

            $('input[name=start_date]').val(data.start_date);
            $('input[name=project_id]').val(data.project_id);
            $('input[name=task_id]').val(data.task_id);
            $('input[name=end_date]').val(data.end_date);
            $('input[name=task_name]').val(data.task_name);
            $("textarea#task_description").val(data.task_description);
            $('#phase option[value="' + data.phase_id + '"]').prop('selected', true);
            // $(".phase").val(data.phase_id).attr('selected','selected');
            // $("#phase2").val(data.phase_id);
            
            $('#pic option[value="' + data.staff_id + '"]').prop('selected', true);
                
            }

        });


    });

    $('#task_table').on('click','.staff_edit_task',function(){

    var task_id=$(this).attr('data');
    $('#task_staff_edit').modal('show');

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

    $('#task_table').on('click','.view_task',function(){

    var task_id=$(this).attr('data');
    $('#modal-task-view').modal('show');

    $.ajax({

        type: 'ajax',
        method:'get',
        url   :'<?php echo base_url().'Task/get_task'?>',
        data  : {task_id:task_id},
        async : false,
        dataType:'json',
        success: function(data){

        $('input[name=start_date]').val(data.start_date);
        $('input[name=end_date]').val(data.end_date);
        $('input[name=task_name]').val(data.task_name);
        $('input[name=phase]').val(data.phase_name);
        $('input[name=pic]').val(data.staff_name);
        $("textarea#task_description").val(data.task_description);
            
        }

    });
});

$('#task_table').on('click','.delete_task',function(){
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
                    var task_id=$(this).attr('data');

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