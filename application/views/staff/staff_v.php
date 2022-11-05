<?php $var = $this->session->userdata('usr_profile'); ?>
<div class="col-12">
    <div class="card card-warning card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-search"></i>
                Filter
            </h3>
        </div>
        <form action="<?php echo base_url().'Staff/display_staff'?>" method="get">
        <div class="card-body">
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
                <button title="Add Team" class="fcbtn btn btn-outline btn-info btn-1e btn-md" style="border-radius: 0.60rem;" data-toggle="modal" data-target="#add_collaborator" style="font-size: 16px; padding: 6px"><i class="nav-icon fas fa-user-plus"></i></button>
	            </div> 
	        </div>

            <?php if($this->session->flashdata('staff')==1&&$this->session->flashdata('staff')!=""){ ?>
                <div class="alert alert-success"><?php echo "New staff successfully added"; ?></div>
            <?php }else if($this->session->flashdata('staff')==2&&$this->session->flashdata('staff')!=""){ ?>
                <div class="alert alert-danger"><?php echo "Failed to add new staff"; ?></div>
            <?php }else if($this->session->flashdata('staff')==3&&$this->session->flashdata('staff')!=""){ ?>
                <div class="alert alert-success"><?php echo "Successfully update staff detail"; ?></div>
            <?php }else if($this->session->flashdata('staff')==4&&$this->session->flashdata('staff')!=""){ ?>
                <div class="alert alert-danger"><?php echo "Failed to update staff detail"; ?></div>
            <?php } ?>
            <div class="table-responsive-md">
            <table class="table table-bordered" id="staff_table" style="margin-top: 1em">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th>Staff Name</th>
                        <th>username</th>
                        <th>Phone Number</th>
                        <th>Role</th> 
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $bil=1; 
                        if(isset($staff) && sizeof($staff) > 0){
                            $page_limit = having_value($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
                            $x = 1 + $page_limit;
                            ?>
                        <?php foreach ($staff as $key=>$val) {?>
                            <tr>
                                <td><?php echo $x; ?></td>
                                <td><?php echo $val['staff_name']; ?></td>
                                <td><?php echo $val['username']; ?></td>
                                <td><?php echo $val['phone_tel']; ?></td>
                                <td><?php if($val['role'] == 1){
                                    echo 'Admin';
                                }else if($val['role'] == 2){
                                    echo 'Collaborator';
                                }else if($val['role'] == 3){
                                    echo 'Tester';
                                }else{
                                    echo 'Support';
                                }; ?></td>
                                <td>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-warning btn-xs btn-outline btn-1d edit_staff" data="<?php echo $val['staff_id']; ?>"><i class="fas fa-edit" title="Edit Staff"></i></a>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-danger btn-xs btn-outline btn-1d delete_staff" data="<?php echo $val['staff_id']; ?>"><i class="fas fa-trash-alt" title="Delete Staff"></i></a>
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

<form onsubmit="return validateForm()" name="addStaff" id="addStaff" method="POST" action="<?php echo base_url().'Staff/add_staff'?>">
	<div class="modal fade" id="add_collaborator">
        <div class="modal-dialog modal-md">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">ADD NEW STAFF</h4>
              				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                			<span aria-hidden="true">&times;</span>
             				</button>
            		</div>
		            <div class="modal-body">
			              	<div class="form-group">
			                    <label>Staff Name</label>
			                        <input type="text" class="form-control" name="staff_name" required>
			                </div>

                            <div class="form-group">
			                    <label>Phone number</label>
			                        <input type="text" class="form-control" name="phone" required>
			                </div>

                            <div class="form-group">
			                    <label>Role</label>
			                    <select name="role" class="form-control select2">
                                    <option value="2">Collaborator</option>
                                    <option value="3">Tester</option>
                                    <option value="4">Support</option>
                                    <option value="1">Admin</option>
                                </select>
			                </div>

                            <div class="form-group">
			                    <label>Username</label>
			                        <input type="text" class="form-control" name="username" required>
			                </div>

                            <div class="form-group">
			                    <label>Password</label>
			                        <input type="password" name="password" class="form-control" required>
			                </div>

                            <div class="form-group">
			                    <label>Re-type Password</label>
			                        <input type="password" name="passwordCheck" class="form-control" required>
			                </div>

                            <input type="hidden" name="created_by" value="<?= $var['staff_id'] ?>">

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

<form onsubmit="return validateForm()" name="addStaff" method="POST" action="<?php echo base_url().'Staff/edit_staff'?>">
	<div class="modal fade" id="modal-staff-edit" style="display: none;">
        <div class="modal-dialog modal-md">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">UPDATE STAFF</h4>
              				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                			<span aria-hidden="true">&times;</span>
             				</button>
            		</div>
		            <div class="modal-body">
			              	<div class="form-group">
			                    <label>Staff Name</label>
			                        <input type="text" class="form-control" name="staff_name" required>
			                </div>

                            <div class="form-group">
			                    <label>Phone number</label>
			                        <input type="text" class="form-control" name="phone" required>
			                </div>

                            <div class="form-group">
			                    <label>Role</label>
			                    <select name="role" id="role" class="form-control select2">
                                <option selected value="">Nothing Selected</option>
                                
                                <option value="1">Admin</option>
                                <option value="2">Collaborator</option>
                                <option value="3">Tester</option>
                                <option value="4">Support</option>
                                </select>
			                </div>

                            <input type="hidden" name="staff_id">

                            <div class="form-group">
			                    <label>Username</label>
			                        <input type="text" class="form-control" name="username" required>
			                </div>

                            <div class="form-group">
			                    <label>Password</label>
			                        <input type="password" name="password" class="form-control">
			                </div>

                            <div class="form-group">
			                    <label>Re-type Password</label>
			                        <input type="password" name="passwordCheck" class="form-control">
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
    function validateForm(){

    var password = document.forms["addStaff"]["password"].value;
    var passwordCheck = document.forms["addStaff"]["passwordCheck"].value;

    if(password != passwordCheck){

        alert("Please make sure re-type password is same with password entered!");
        return false;
    }   
    }

    $('#staff_table').on('click','.edit_staff',function(){

    var staff_id=$(this).attr('data');
    $('#modal-staff-edit').modal('show');

    $.ajax({

        type: 'ajax',
        method:'get',
        url   :'<?php echo base_url().'Staff/get_staff'?>',
        data  : {staff_id:staff_id},
        async : false,
        dataType:'json',
        success: function(data){

        $('input[name=staff_name]').val(data.staff_name);
        $('input[name=staff_id]').val(data.staff_id);
        $('input[name=phone]').val(data.phone_tel);
        $('input[name=username]').val(data.username);
        $('#role option[value="' + data.role + '"]').prop('selected', true);

        }

    });


    });

    $('#staff_table').on('click','.delete_staff',function(){
    event.preventDefault();
            Swal.fire({
                title: 'Are you sure to delete this staff?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Submit'
            }).then((result) => {
                if (result.value) {
                    var staff_id=$(this).attr('data');

                    $.ajax({
                        url: '<?php echo base_url().'Staff/delete_staff'?>',
                        type: 'POST',
                        data: {
                            staff_id: staff_id
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response == true) {
                                Swal.fire(
                                    'Deleted!',
                                    'The staff is removed',
                                    'success'
                                ).then((result) => {
                                location.reload();
                            });

                            } else {

                                Swal.fire(
                                    'Error!',
                                    'Failed to remove staff.',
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