<?php $var = $this->session->userdata('usr_profile'); ?>
<div class="col-12">
    <div class="card card-warning card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-search"></i>
                Filter
            </h3>
        </div>
        <form action="<?php echo base_url().'Task/new_task'?>" method="get">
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
        <div class="table-responsive-md">
            <table class="table table-bordered" id="new_task_table" style="margin-top: 1em">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th>Task Name</th>
                        <th>Project</th>
                        <th>Due Date</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        if(isset($new_task) && sizeof($new_task) > 0){
                            $page_limit = having_value($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
                            $x = 1 + $page_limit;
                            ?>
                        <?php foreach ($new_task as $key=>$val) {?>
                            <tr>
                                <td><?php echo $x; ?></td>
                                <td><?php echo $val['project_name']; ?></td>
                                <td><?php echo $val['task_name']; ?></td>

                                <?php $today = get_date(); 
                                if($val['end_date'] < $today && $val['phase_id'] < 7){ ?>
                                <td style="color: red"><?php echo date('M d',strtotime($val['start_date'])); ?> - <?php echo date('M d',strtotime($val['end_date'])); ?></td>
                                <?php }else{ ?> 
                                    <td><?php echo date('M d',strtotime($val['start_date'])); ?> - <?php echo date('M d',strtotime($val['end_date'])); ?></td>

                                <?php } ?>
                                <td>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-success btn-xs btn-outline btn-1d view_new_task" data="<?php echo $val['task_id']; ?>" title="View Task"><i class="fas fa-eye"></i></a>
                                    <a href="javascript:;" style="font-size: 14px; padding:3px 6px" class="btn btn-primary btn-xs btn-outline btn-1d claim_new_task" data="<?php echo $val['task_id']; ?>" title="Claim Task"><i class="fas fa-anchor"></i></a>
                                </td>
                            </tr>
                            <?php $x++;}?>
                            <?php }else{?>
                            <tr>
                                <td colspan="5">No Data</td>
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

<div class="modal fade" id="view_new_task" style="display: none">
    <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">NEW TASK DETAIL</h4>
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
                                        <input name="new_start_date" id="new_start_date" type="text" class="form-control datetimepicker-input" disabled>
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
                                        <input name="new_end_date" id="new_end_date" type="text" class="form-control datetimepicker-input" data-target="#end_date" disabled/>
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
                                <textarea class="form-control form-control-sm" placeholder="" id="task_description" name="task_description" style="height:200px" readonly></textarea>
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

<script>

    $('#new_task_table').on('click','.view_new_task',function(){

        var task_id=$(this).attr('data');
        $('#view_new_task').modal('show');

        $.ajax({

            type: 'ajax',
            method:'get',
            url   :'<?php echo base_url().'Task/get_task'?>',
            data  : {task_id:task_id},
            async : false,
            dataType:'json',
            success: function(data){
            
            $('input[name=new_start_date]').val(data.start_date);
            $('input[name=project_name]').val(data.project_name);
            $('input[name=new_end_date]').val(data.end_date);
            $('input[name=task_name]').val(data.task_name);
            $("textarea#task_description").val(data.task_description);
                
            }

        });// end ajax

    });

    $('#new_task_table').on('click','.claim_new_task',function(){
    event.preventDefault();
            Swal.fire({
                title: 'Claim this new task?',
                text: "This task will be assigned to you once submitted",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Submit'
            }).then((result) => {
                if (result.value) {
                    var task_id=$(this).attr('data');

                    $.ajax({
                        url: '<?php echo base_url().'Task/claim_new_task'?>',
                        type: 'POST',
                        data: {
                            task_id: task_id
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response == true) {
                                Swal.fire(
                                    'Claimed!',
                                    'The task successfully assigned to you',
                                    'success'
                                ).then((result) => {
                                location.reload();
                            });

                            } else {

                                Swal.fire(
                                    'Error!',
                                    'Failed to claim new task.',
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