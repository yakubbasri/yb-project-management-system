<?php $var = $this->session->userdata('usr_profile'); ?>
<div class="col-md-12">

    <div class="container">
        <div class="row">
            <div class="col-md-12" align="right">
                <button title="Add Comment" class="fcbtn btn btn-outline btn-info btn-1e btn-md" style="border-radius: 0.60rem;" data-toggle="modal" data-target="#add_comment" style="font-size: 18px;"><i class="nav-icon fas fa-comment-medical" style="font-size: 20px"></i></button>
            </div>
        </div>
    </div>

    <?php if($this->session->flashdata('comment')==1&&$this->session->flashdata('comment')!=""){ ?>
        <div class="alert alert-success"><?php echo "New comment added"; ?></div>
    <?php }else if($this->session->flashdata('comment')==3&&$this->session->flashdata('comment')!=""){ ?>
        <div class="alert alert-danger"><?php echo "New comment added, but failed to update to whatsapp"; ?></div>
    <?php } else if($this->session->flashdata('comment')==2&&$this->session->flashdata('comment')!=""){ ?>
        <div class="alert alert-danger"><?php echo "Failed to add new comment"; ?></div>
    <?php } ?>
    <!-- The time line -->
    <div class="timeline">
        <!-- timeline time label -->
        <?php if(isset($comment)){?>
            <?php foreach ($comment as $key=>$val) {
                $chat = explode(',', $val['comment']);
                $staff_id = explode(',', $val['staff_id']);
                $dt_added = explode(',', $val['dt_added']);
                $role = explode(',', $val['role']);
                ?>
        <div class="time-label">
        <span class="bg-green"><?php echo date('d-m-Y',strtotime($val['date'])); ?></span>
        </div>
        <!-- /.timeline-label -->
        <!-- timeline item -->
        <?php for($i=0; $i<count($staff_id); $i++): ?>
        <div>
        
        <?php if($role[$i] == 1){ ?>
        <i class="fas fa-comments bg-red"></i>
        <?php }else if($role[$i] == 2){ ?>
        <i class="fas fa-comments bg-yellow"></i>   
        <?php }else if($role[$i] == 3){ ?>
        <i class="fas fa-comments bg-blue"></i>   
        <?php }else{ ?>
        <i class="fas fa-user-tie bg-#ff8000"></i>   
        <?php } ?>
        <div class="timeline-item">
            <span class="time"><i class="fas fa-clock"></i> <?php echo date('d/m/Y H:i:s',strtotime($dt_added[$i])); ?></span>
            <h3 class="timeline-header"><a href="#">
            <?php if($var['staff_id'] != $staff_id[$i]){ ?>
                <?php echo get_staff_name($staff_id[$i])?>
            <?php }else{ ?>
                You
            <?php } ?>
            </a></h3>
            <div class="timeline-body">
                <?php echo $chat[$i]?>
            </div>
        </div>
        </div>
        <?php endfor; ?>

        <?php }?>
            <?php }else{?>
                <div class="time-label">
                    <span class="bg-red">No comment / update</span>
                </div>
        <?php } ?>
        <!-- END timeline item -->
        <!-- /.timeline-label -->
        <!-- timeline item -->
        <div>
        <i class="fas fa-clock fa-pulse  bg-gray"></i>
        </div>
    </div>
</div>

<form method="post" action="<?php echo base_url().'Comment/add_comment'?>">
	<div class="modal fade" id="add_comment">
        <div class="modal-dialog modal-lg">
          		<div class="modal-content">
            		<div class="modal-header">
              			<!-- <h4 class="modal-title">Your Comment <i class="fas fa-comment" style="font-size: 18px"></i></h4> -->
                        <h4 class="modal-title">TASK UPDATE</h4>
              				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                			<span aria-hidden="true">&times;</span>
             				</button>
            		</div>
		            <div class="modal-body">
                        <div class="form-group">
                            <!-- <label><i class="fas fa-comment-alt"></i> Insert your comment</label> -->
                                <textarea class="form-control form-control-sm" placeholder="" id="summernote" name="comment" style="height:200px"></textarea>
                        </div>
		            </div>
                    <input type="hidden" name="task_id" value="<?php echo $_GET['task_id']; ?>">
                    <input type="hidden" name="staff_id" value="<?= $var['staff_id'] ?>">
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