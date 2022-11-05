<?php $var = $this->session->userdata('usr_profile'); ?>
<div class="col-12">
    <div class="card card-warning card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-search"></i>
                Filter
            </h3>
        </div>
        <form action="<?php echo base_url().'Project/display_team'?>" method="get">
        <div class="card-body">
            <div class="row">
                <div class="col-xs-12 col-md-3">
                    <div class="form-group">
                        <label for="inputStatus">Team Name</label>
                        <select name="s_team" class="form-control select2">
                            <option value="">Nothing selected</option>
                            <?php if(isset($list_team) && having_value($list_team)): ?>
                                <?php foreach($list_team as $teams): ?>
                                    <option value="<?= $teams['team_id'] ?>" <?= isset($_GET['s_team']) && having_value($_GET['s_team']) && $_GET['s_team'] == $teams['team_id'] ? 'selected' : '' ?>><?= $teams['team_name'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="col-xs-12 col-md-3">
                    <div class="form-group">
                        <label for="inputStatus">Staff Name</label>
                        <select name="s_staff" class="form-control select2">
                            <option value="">Nothing selected</option>
                            <?php if(isset($staff_list) && having_value($staff_list)): ?>
                                <?php foreach($staff_list as $staffs): ?>
                                    <option value="<?= $staffs['staff_id'] ?>" <?= isset($_GET['s_staff']) && having_value($_GET['s_staff']) && $_GET['s_staff'] == $staffs['staff_id'] ? 'selected' : '' ?>><?= $staffs['staff_name'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="col-xs-12 col-md-3">
                    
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
        	<div class="row" style="padding-bottom: 5px;">
	            <div class="col-sm-12">
	            	<button title="Add Team" class="fcbtn btn btn-outline btn-info btn-1e btn-md" style="border-radius: 0.60rem;" data-toggle="modal" data-target="#add_team" style="font-size: 16px; padding: 6px"><i class="nav-icon fas fa-plus"></i> TEAM</button>
	            </div>
	        </div>

            <?php if($this->session->flashdata('team')==1&&$this->session->flashdata('team')!=""){ ?>
                <div class="alert alert-success"><?php echo "New team added"; ?></div>
            <?php } else if($this->session->flashdata('team')==2&&$this->session->flashdata('team')!=""){ ?>
                <div class="alert alert-danger"><?php echo "Failed to add new team"; ?></div>
            <?php }else if($this->session->flashdata('team')==3&&$this->session->flashdata('team')!=""){ ?>
                <div class="alert alert-success"><?php echo "Team successfully update"; ?></div>
            <?php }else if($this->session->flashdata('team')==4&&$this->session->flashdata('team')!=""){ ?>
                <div class="alert alert-success"><?php echo "Failed to update team"; ?></div>
            <?php }else if($this->session->flashdata('team')==5&&$this->session->flashdata('team')!=""){ ?>
                <div class="alert alert-success"><?php echo "Team successfully deleted"; ?></div>
            <?php }else if($this->session->flashdata('team')==6&&$this->session->flashdata('team')!=""){ ?>
                <div class="alert alert-danger"><?php echo "Failed to delete team"; ?></div>
            <?php } ?>
            <div class="table-responsive-md">
            <table class="table table-bordered" id="team_table" style="margin-top: 1em">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th>Team Name</th>
                        <th>Collaborator</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($team) && sizeof($team) > 0){
                            $page_limit = having_value($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
                            $x = 1 + $page_limit;
                            ?>
                        <?php foreach ($team as $key=>$val) {
                            $staff_id = explode(',', $val['team_list']);
                            ?>
                            <tr>
                                <td><?php echo $x; ?></td>
                                <td><?php echo $val['team_name']; ?></td>
                                <td>
                                <?php for($i=0; $i<count($staff_id); $i++): ?>
                                    <?php echo '<i class="fas fa-user" style="color: #1ABC9C"></i>'.'  '.get_staff_name($staff_id[$i]); ?>
                                    <?php echo '<br>' ?>
                                <?php endfor; ?>
                                </td>
                                <td>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-warning btn-xs btn-outline btn-1d edit_team" data="<?php echo $val['team_id']; ?>"><i class="fas fa-edit" title="Edit Team"></i></a>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-danger btn-xs btn-outline btn-1d delete_team" data="<?php echo $val['team_id']; ?>"><i class="fas fa-trash-alt" title="Delete Team"></i></a>
                                </td>
                            </tr>
                            <?php $x++;}?>
                            <?php }else{?>
                            <tr>
                                <td colspan="4">No Data</td>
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

<form method="post" action="<?php echo base_url().'Project/add_team'?>">
	<div class="modal fade" id="add_team">
        <div class="modal-dialog modal-md">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">CREATE NEW TEAM</h4>
              				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                			<span aria-hidden="true">&times;</span>
             				</button>
            		</div>
		            <div class="modal-body">
			              	<div class="form-group">
			                    <label>Team Name</label>
			                        <input type="text" class="form-control" name="team_name" required>
			                </div>

                            <input type="hidden" name="created_by" value="<?= $var['staff_id'] ?>">

                            <div class="form-group">
                                <label for="inputStatus">Collaborator</label>
                                <select name="staff[]" class="form-control select2" multiple>
                                    <option value="">Nothing selected</option>
                                    <?php if(isset($staff_list) && having_value($staff_list)): ?>
                                        <?php foreach($staff_list as $staff): ?>
                                            <option value="<?= $staff['staff_id'] ?>" <?= isset($_GET['staff']) && count($_GET['staff']) > 0 && in_array($staff['staff_id'],$_GET['staff'])  ? 'selected' : '' ?>><?= $staff['staff_name'] ?></option>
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

<form method="post" action="<?php echo base_url().'Project/edit_team'?>">
	<div class="modal fade" id="modal-team-edit" style="display: none;">
        <div class="modal-dialog">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">UPDATE TEAM</h4>
              				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                			<span aria-hidden="true">&times;</span>
             				</button>
            		</div>
		            <div class="modal-body">
                        <div class="form-group">
                            <label>Team Name</label>
                                <input type="text" class="form-control" name="team_name" required>
                        </div>

                        <input type="hidden" name="team_id">
                        <input type="hidden" name="created_by" value="<?= $var['staff_id'] ?>">
                        <div class="form-group">
                            <label for="inputStatus">Collaborator</label>
                            <select name="edit_staff[]" class="form-control select2" id="edit_staff[]" multiple data-live-search="true">
                                <option value="">Nothing selected</option>
                                <?php if(isset($staff_list) && having_value($staff_list)): ?>
                                    <?php foreach($staff_list as $staff): ?>
                                        <option value="<?= $staff['staff_id'] ?>" <?= isset($_GET['edit_staff[]']) && count($_GET['edit_staff[]']) > 0 && in_array($staff['staff_id'],$_GET['edit_staff[]'])  ? 'selected' : '' ?>><?= $staff['staff_name'] ?></option>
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
    $('#team_table').on('click','.edit_team',function(){

        var team_id=$(this).attr('data');
        $('#modal-team-edit').modal('show');

        $.ajax({

            type: 'ajax',
            method:'get',
            url   :'<?php echo base_url().'Project/get_team'?>',
            data  : {team_id:team_id},
            async : false,
            dataType:'json',
            success: function(data){
        
            $('input[name=team_name]').val(data.team_name);
            $('input[name=team_id]').val(data.team_id);
            $('#edit_staff[] option[value="' + data.team_list + '"]').prop('selected', true);
                
            }

        });


    });

    $('#team_table').on('click','.delete_team',function(){
    event.preventDefault();
            Swal.fire({
                title: 'Are you sure to delete this team?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Submit'
            }).then((result) => {
                if (result.value) {
                    var team_id=$(this).attr('data');

                    $.ajax({
                        url: '<?php echo base_url().'Project/delete_team'?>',
                        type: 'POST',
                        data: {
                            team_id: team_id
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response == true) {
                                Swal.fire(
                                    'Deleted!',
                                    'The team is removed',
                                    'success'
                                ).then((result) => {
                                location.reload();
                            });

                            } else {

                                Swal.fire(
                                    'Error!',
                                    'Failed to remove team.',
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