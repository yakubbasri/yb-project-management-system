<?php $var = $this->session->userdata('usr_profile'); ?>
<div class="col-12">
    <div class="card card-warning card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-search"></i>
                Filter
            </h3>
        </div>
        <form action="<?php echo base_url().'Project/display_project'?>" method="get">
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

                <?php if($var['role']==1){ ?>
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
                <?php } ?>

                <div class="col-xs-12 col-md-3">
                    <div class="form-group">
                        <label for="search_team">Team Name</label>
                        <select name="s_team" class="form-control select2">
                            <option value="">Nothing selected</option>
                            <?php if(isset($team_list) && having_value($team_list)): ?>
                                <?php foreach($team_list as $teams): ?>
                                    <option value="<?= $teams['team_id'] ?>" <?= isset($_GET['s_team']) && having_value($_GET['s_team']) && $_GET['s_team'] == $teams['team_id'] ? 'selected' : '' ?>><?= $teams['team_name'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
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
            <?php if($var['role'] == 1){ ?>
        	<div class="row" style="padding-bottom: 5px;">
	            <div class="col-sm-10">
	            	<button title="Add Project" class="fcbtn btn btn-outline btn-info btn-1e btn-md" style="border-radius: 0.60rem;" data-toggle="modal" data-target="#add_project" style="font-size: 16px; padding: 6px"><i class="nav-icon fas fa-plus"></i> PROJECT</button>
	            </div>
	            <div class="col-sm-2">
	            </div>  
	        </div>

            <?php } ?>

            <?php if($this->session->flashdata('project')==1&&$this->session->flashdata('project')!=""){ ?>
                <div class="alert alert-success"><?php echo "New project added"; ?></div>
            <?php } else if($this->session->flashdata('project')==2&&$this->session->flashdata('project')!=""){ ?>
                <div class="alert alert-danger"><?php echo "Failed to add new project"; ?></div>
            <?php }else if($this->session->flashdata('project')==3&&$this->session->flashdata('project')!=""){ ?>
                <div class="alert alert-success"><?php echo "Project details successfully update"; ?></div>
            <?php }else if($this->session->flashdata('project')==4&&$this->session->flashdata('project')!=""){ ?>
                <div class="alert alert-danger"><?php echo "Failed to update project details"; ?></div>
            <?php }else if($this->session->flashdata('project')==5&&$this->session->flashdata('project')!=""){ ?>
                <div class="alert alert-success"><?php echo "Project successfully deleted"; ?></div>
            <?php }else if($this->session->flashdata('project')==6&&$this->session->flashdata('project')!=""){ ?>
                <div class="alert alert-danger"><?php echo "Failed to delete project"; ?></div>
            <?php } ?>
            <div class="table-responsive-md">
            <table class="table table-bordered" id="project_table" style="margin-top: 1em">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th>Project Name</th>
                        <th width="12%">Phase</th>
                        <th>Team</th> 
                        <th>Due Date</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $bil=1; 
                        if(isset($project) && sizeof($project) > 0){
                            $page_limit = having_value($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
                            $x = 1 + $page_limit;
                            ?>
                        <?php foreach ($project as $key=>$val) {?>
                            <tr>
                                <td><?php echo $x; ?></td>
                                <td><?php echo $val['project_name']; ?></td>
                                <td><!-- <?php echo $val['phase_name']; ?> -->
                                <button type="button" class="btn phase btn-block btn-outline-<?php echo display_phase_color($val['phase_id']); ?>" style="border-radius: 0.9rem; border: 1px solid <?php echo display_new_task_color($val['phase_id']);?>;color: <?php echo display_new_task_color($val['phase_id']);?>;"><b><?php echo $val['phase_name']; ?></b></button>
                                </td>
                                <td><?php echo $val['team_name']; ?></td>

                                <?php $today = get_date(); 
                                if($val['end_date'] < $today && $val['phase_id'] < 8){ ?>
                                <td style="color: red"><?php echo date('M d',strtotime($val['start_date'])); ?> - <?php echo date('M d',strtotime($val['end_date'])); ?></td>
                                <?php }else if($val['end_date'] > $today && $val['phase_id'] < 8){ ?> 
                                    <td><?php echo date('M d',strtotime($val['start_date'])); ?> - <?php echo date('M d',strtotime($val['end_date'])); ?></td>

                                <?php }else{ ?> 
                                    <td>-</td>

                                <?php } ?>
                                <td>
                                    <a href="<?php echo base_url().'Task/getProjectTask?project_id='.$val['project_id']; ?>" style="font-size: 14px; padding:3px 6px" class="btn btn-primary btn-xs btn-outline btn-1d" title="Manage Task"><i class="fas fa-tasks"></i></a>
                                
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-success btn-xs btn-outline btn-1d view" title="View Project" data="<?php echo $val['project_id']; ?>"><i class="fas fa-eye"></i></a>

                                    <?php if($var['role'] == 1){ ?>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-warning btn-xs btn-outline btn-1d edit" data="<?php echo $val['project_id']; ?>"><i class="fas fa-edit" title="Edit Project"></i></a>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-danger btn-xs btn-outline btn-1d delete_project" data="<?php echo $val['project_id']; ?>"><i class="fas fa-trash-alt" title="DeleteProject"></i></a>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php $x++;}?>
                            <?php }else{?>
                            <tr>
                                <td colspan="6">No Data</td>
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

<form method="post" action="<?php echo base_url().'Project/add_project'?>">
	<div class="modal fade" id="add_project">
        <div class="modal-dialog modal-md">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">CREATE NEW PROJECT</h4>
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
			                    <label>Project Name</label>
			                        <input type="text" class="form-control" name="project_name" required>
			                </div>
                            <div class="form-group">
			                    <label>Description</label>
                                    <textarea class="form-control form-control-sm" placeholder="" id="project_description" name="project_description" style="height:160px"></textarea>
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
                                <label for="inputStatus">Team</label>
                                <select name="team" class="form-control select2">
                                    <option value="">Nothing selected</option>
                                    <?php if(isset($team_list) && having_value($team_list)): ?>
                                        <?php foreach($team_list as $team): ?>
                                            <option value="<?= $team['team_id'] ?>" <?= isset($_GET['team']) && having_value($_GET['team']) && $_GET['team'] == $team['team_id'] ? 'selected' : '' ?>><?= $team['team_name'] ?></option>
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

<form method="post" action="<?php echo base_url().'Project/edit_project'?>">
	<div class="modal fade" id="modal-project-edit" style="display: none;">
        <div class="modal-dialog">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">UPDATE PROJECT</h4>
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
                            <label>Project Name</label>
                                <input type="text" class="form-control" name="project_name" required>
                        </div>

                        <input type="hidden" name="project_id">

                        <div class="form-group">
                            <label>Description</label>
                                <textarea class="form-control form-control-sm" placeholder="" id="project_description" name="project_description" style="height:160px"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="inputStatus">Phase</label>
                            <select name="phase" id="phase" class="form-control select2">
                                <option value="">Nothing selected</option>
                                <?php if(isset($phase_list) && having_value($phase_list)): ?>
                                    <?php foreach($phase_list as $phase): ?>
                                        <option value="<?= $phase['phase_id'] ?>" <?= isset($_GET['phase_id']) && having_value($_GET['phase_id']) && $_GET['phase_id'] == $phase['phase_id'] ? 'selected' : '' ?>><?= $phase['phase_name'] ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="inputStatus">Team</label>
                            <select name="team" id="team" class="form-control select2">
                                <option value="">Nothing selected</option>
                                <?php if(isset($team_list) && having_value($team_list)): ?>
                                    <?php foreach($team_list as $team): ?>
                                        <option value="<?= $team['team_id'] ?>" <?= isset($_GET['team']) && having_value($_GET['team']) && $_GET['team'] == $team['team_id'] ? 'selected' : '' ?>><?= $team['team_name'] ?></option>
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

<div class="modal fade" id="modal-project-view" style="display: none;">
        <div class="modal-dialog">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">PROJECT DETAILS</h4>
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
                            <label>Project Name</label>
                                <input type="text" class="form-control" name="project" readonly>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                                <textarea class="form-control form-control-sm" placeholder="" id="description" name="description" style="height:160px" readonly></textarea>
                        </div>
                        <div class="form-group">
                            <label>Phase</label>
                                <input type="text" class="form-control" name="phase_name" readonly>
                        </div>
                        <div class="form-group">
                            <label>Team</label>
                                <input type="text" class="form-control" name="team_name" readonly>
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

<form method="post" action="<?php echo base_url().'Project/delete_project'?>">
<div class="modal fade" id="modalDelete">
        <div class="modal-dialog">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">DELETE PROJECT</h4>
              				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                			<span aria-hidden="true">&times;</span>
             				</button>
            		</div>
		            <div class="modal-body">
		            	<h5 style="color: red">Are you sure to delete this project? </h5>
		            	<input type="hidden" name="project_id_del" id="project_id_del">
		            </div>
		            <div class="modal-footer justify-content-between">
		              <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
		              <button type="submit" id="btnDelete" class="btn btn-success">Confirm</button>
		            </div>
		          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
</form>

<script>

    $('#project_table').on('click','.edit',function(){

        var project_id=$(this).attr('data');
        $('#modal-project-edit').modal('show');

        $.ajax({

            type: 'ajax',
            method:'get',
            url   :'<?php echo base_url().'Project/get_project'?>',
            data  : {project_id:project_id},
            async : false,
            dataType:'json',
            success: function(data){
            
            $('input[name=start_date]').val(data.start_date);
            $('input[name=project_id]').val(data.project_id);
            $('input[name=end_date]').val(data.end_date);
            $('input[name=project_name]').val(data.project_name);
            $("textarea#project_description").val(data.project_description);
            $('#phase option[value="' + data.phase_id + '"]').prop('selected', true);
            $('#team option[value="' + data.team_id + '"]').prop('selected', true);
                
            }

        });// end ajax


        });

        $('#project_table').on('click','.view',function(){

        var project_id=$(this).attr('data');
        $('#modal-project-view').modal('show');

        $.ajax({

            type: 'ajax',
            method:'get',
            url   :'<?php echo base_url().'Project/get_project'?>',
            data  : {project_id:project_id},
            async : false,
            dataType:'json',
            success: function(data){
            
            $('input[name=start_date]').val(data.start_date);
            $('input[name=project_id]').val(data.project_id);
            $('input[name=end_date]').val(data.end_date);
            $('input[name=project]').val(data.project_name);
            $('input[name=phase_name]').val(data.phase_name);
            $('input[name=team_name]').val(data.team_name);
            $("textarea#description").val(data.project_description);
                
            }

        });// end ajax

});

$('#project_table').on('click','.delete_project',function(){
    event.preventDefault();
            Swal.fire({
                title: 'Are you sure to delete this project?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Submit'
            }).then((result) => {
                if (result.value) {
                    var project_id=$(this).attr('data');

                    $.ajax({
                        url: '<?php echo base_url().'Project/delete_project'?>',
                        type: 'POST',
                        data: {
                            project_id: project_id
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response == true) {
                                Swal.fire(
                                    'Deleted!',
                                    'The project is deleted',
                                    'success'
                                ).then((result) => {
                                location.reload();
                            });

                            } else {

                                Swal.fire(
                                    'Error!',
                                    'Failed to remove project.',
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