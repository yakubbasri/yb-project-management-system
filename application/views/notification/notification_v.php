<div class="col-md-12">
    <div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title"></h3>
    
        <div class="card-tools">
        <form action="<?php echo base_url().'comment/inbox'?>" method="get">
            <div class="input-group input-group-sm">
                <input type="text" name="search_main" class="form-control" placeholder="Search..." value="<?php echo isset($_GET['search_main']) ? trim($_GET['search_main']) : ''; ?>">
                <div class="input-group-append">
                <button type="submit" class="btn btn-block bg-gradient-primary btn-sm">
                    <i class="fas fa-search"></i>
                </button>
                </div>
            </div>
            </form>
        </div>
        <!-- /.card-tools -->
    </div>
    <!-- /.card-header -->
    <!-- <div class="mailbox-controls">
        <div class="float-right">
        <div style="margin-top: 1em;" class="pagination"><?= isset($pagination) ? $pagination : '' ?></div>
        </div>
    </div> -->
    <div class="card-body p-0">
        <!-- /.float-right -->
        </div>
        <div class="table-responsive mailbox-messages">
        <table class="table table-hover notification">
            <tbody>
            <?php if(isset($notification)){?>
                <?php foreach ($notification as $key=>$val) {?>

                <?php if($val['read_status'] == 0){ ?>
                <tr style="background-color: rgba(0,0,0,.05)" class="clickable" onclick="update_read_status('<?= $val['comment_id'] ?>','<?= $val['task_id'] ?>')">
                <?php } else{ ?>
                <tr class="clickable" onclick="update_read_status('<?= $val['comment_id'] ?>','<?= $val['task_id'] ?>')">
                <?php } ?>
                    <td width="20%"><?php echo get_staff_name($val['staff_id']); ?></td>
                    <td><i class="far fa-clipboard"></i><b> <?php echo get_project_name($val['project_id']); ?> | <?php echo get_task_name($val['task_id']); ?></b><br> <?php echo $val['comment']; ?>
                    </td>
                    <td class="Ndate" width="15%"><?php echo date('d-m-Y',strtotime($val['dt_added'])); ?> <?php echo date('h:iA',strtotime($val['dt_added'])); ?> </td>
                </tr>
                <?php }?>
            <?php }else{?>
                <tr>
                    <td colspan="3">No Inbox</td>
                <tr>
            <?php } ?>
            </tbody>
        </table>
        <div style="margin-top: 1em;" class="pagination"><?= isset($pagination) ? $pagination : '' ?></div>
        <!-- /.table -->
        </div>
        <!-- /.mail-box-messages -->
    </div>
    <!-- /.card-body -->
</div>


<script>
    function update_read_status(comment,task) {
        event.preventDefault();

        var comment_id = comment;
        var task_id = task;

        $.ajax({

            type: 'ajax',
            method:'get',
            url   :'<?php echo base_url().'Comment/update_read_comment'?>',
            data  : {comment_id:comment_id},
            async : false,
            dataType:'json',
            success: function(response){
                if (response == 1) {
                    console.log('1')
                }else{
                    console.log('2')
                }

                window.location = "<?php echo base_url().'Comment/getComment/?task_id=';?>"+task_id;
            }

            });// end ajax

    }
</script>