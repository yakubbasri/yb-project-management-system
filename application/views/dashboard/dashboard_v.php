<?php $var = $this->session->userdata('usr_profile'); ?>
<div class="col-md-12" style="text-align: center;margin-bottom: 1em;">
    <h4><b><?php echo date("l").', '.date('F').' '.date('d'); ?></b></h4>
    <!-- <h1><b>WELCOME,  <?= $var['username'] ?></b></h1> -->
</div>
<div class="col-lg-3 col-6">
    <!-- small box -->
    <div class="small-box bg-info">
        <div class="inner">
        <?php if(having_value($countProject[0]['totalProject'])){?>
            <h3><?php echo $countProject[0]['totalProject']; ?></h3>
        <?php }else{ ?>
            <h3>0</h3>
        <?php } ?>

        <p>Projects</p>
        </div>
        <div class="icon">
        <i class="ion ion-briefcase"></i>
        </div>
        <a href="<?php echo base_url().'project/display_project' ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
</div>

<?php if($var['role'] == 1 || $var['role'] == 2){ ?>
<!-- ./col -->
<div class="col-lg-3 col-6">
  <!-- small box -->
    <div class="small-box bg-success">
      <div class="inner">
        <?php if(having_value($countNewTask[0]['totalNewtask'])){?>
            <h3><?php echo $countNewTask[0]['totalNewtask']; ?></h3>
        <?php }else{ ?>
            <h3>0</h3>
        <?php } ?>
        <p>New Tasks</p>
      </div>
      <div class="icon">
        <i class="fas fa-tasks"></i>
      </div>
      <?php if($var['role'] == 1){ ?>
        <a href="<?php echo base_url().'Task/display_all_task?s_phase=1' ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
      <?php }else { ?>
        <a href="<?php echo base_url().'Task/new_task' ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        <?php } ?>

    </div>
</div>
<!-- ./col -->
<?php } ?>

<div class="col-lg-3 col-6">
  <!-- small box -->
  <div class="small-box bg-warning">
    <div class="inner">
    <?php if($var['role'] == 1){ ?>
    <?php if(having_value($countStaff[0]['totalStaff'])){?>
        <h3><?php echo $countStaff[0]['totalStaff']; ?></h3>
    <?php }else{ ?>
        <h3>0</h3>
    <?php } ?>

      <p>Staff</p>
      <?php } ?>

      <?php if($var['role'] != 1){ ?>
    <?php if(having_value($countMyTask[0]['totalMyTask'])){?>
        <h3><?php echo $countMyTask[0]['totalMyTask']; ?></h3>
    <?php }else{ ?>
        <h3>0</h3>
    <?php } ?>

      <p>My Tasks</p>
      <?php } ?>

    </div>
    <?php if($var['role'] == 1){ ?>
    <div class="icon">
      <i class="ion ion-person-add"></i>
    </div>
    
    <a href="<?php echo base_url().'staff/display_staff' ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    <?php }else{ ?>
    <div class="icon">
      <i class="far fa-clipboard"></i>
    </div>

    <a href="<?php echo base_url().'task/display_all_task' ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    <?php } ?>
  </div>
</div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>0</h3>

                <p>LAY 4</p>
              </div>
              <div class="icon">
                <i class="ion ion-pie-graph"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->

<div class="container" style="margin-top: 1em">
    <div class="row">
        <div class="col-md-12">
          <div class="card card-primary card-outline">
            <div class="card-body">
              <h4><i class="fas fa-tasks" style="font-size: 18px"></i> Tasks Summary</h4>
                <ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
                  <?php if($var['role'] != 3){ ?>
                  <li class="nav-item">
                    <a class="nav-link task active" id="custom-content-below-home-tab" data-toggle="pill" href="#custom-content-below-home" role="tab" aria-controls="custom-content-below-home" aria-selected="true">
                      <?php if($var['role'] == 1 || $var['role'] == 2){ ?> 
                        <b>In Progress</b>
                      <?php }else if($var['role'] == 4){ ?>
                        <b>Need Monitoring</b>
                      <?php } ?>
                    </a>
                  </li>
                  <?php } ?>
                  <li class="nav-item">
                    <a class="nav-link task" id="custom-content-below-profile-tab" data-toggle="pill" href="#custom-content-below-profile" role="tab" aria-controls="custom-content-below-profile" aria-selected="false"><b>Overdue</b></a>
                  </li>
                </ul>
              <div class="tab-content" id="custom-content-below-tabContent">
                <?php if($var['role'] != 3){ ?>
                <div class="tab-pane fade show active" id="custom-content-below-home" role="tabpanel" aria-labelledby="custom-content-below-home-tab">
                <div class="table-responsive-md">
                  <table style="margin: 1em 0;" class="table table-bordered">
                    <thead>
                      <tr>
                      <?php if($var['role'] ==1 || $var['role'] ==4){ ?>
                        <th>PIC</th>
                      <?php } ?>
                        <th>Project</th>
                        <th>Task</th>
                        <th>Due Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        if(isset($inProgressTask) && sizeof($inProgressTask) > 0){
                            ?>
                        <?php foreach ($inProgressTask as $key=>$val) {?>
                      <tr>
                      <?php if($var['role'] ==1 || $var['role'] ==4){ ?>
                        <td><?php echo get_staff_name($val['staff_id']); ?></td>
                      <?php } ?>
                        <td><?php echo get_project_name($val['project_id']); ?></td>
                        <td><?php echo get_task_name($val['task_id']); ?></td>
                        <?php $today = get_date(); 
                          if($val['end_date'] < $today){ ?>
                          <td style="color: red"><?php echo date('M d',strtotime($val['start_date'])); ?> - <?php echo date('M d',strtotime($val['end_date'])); ?></td>
                          <?php }else{ ?> 
                              <td><?php echo date('M d',strtotime($val['start_date'])); ?> - <?php echo date('M d',strtotime($val['end_date'])); ?></td>

                        <?php } ?>
                      </tr>
                      <?php } ?>
                            <?php }else{?>
                            <tr>
                                <td colspan="4">No Data</td>
                            <tr>
                        <?php } ?>
                    </tbody>
                  </table>
                </div>
                </div>
                <?php } ?>
                <?php if($var['role'] == 3){ ?>
                <div class="tab-pane fade show active" id="custom-content-below-profile" role="tabpanel" aria-labelledby="custom-content-below-profile-tab">
                <?php }else{?>
                <div class="tab-pane fade" id="custom-content-below-profile" role="tabpanel" aria-labelledby="custom-content-below-profile-tab">
                <?php } ?>
                <div class="table-responsive-md">
                <table style="margin: 1em 0;" class="table table-bordered">
                    <thead>
                      <tr>
                        <th>PIC</th>
                        <th>Project</th>
                        <th>Task</th>
                        <?php if($var['role'] == 1){ ?>
                        <th>Phase</th>
                        <?php } ?>
                        <th>Due Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        if(isset($overdueTask) && sizeof($overdueTask) > 0){
                            ?>
                        <?php foreach ($overdueTask as $key=>$val) {?>
                      <tr>
                        <td><?php echo get_staff_name($val['staff_id']); ?></td>
                        <td><?php echo get_project_name($val['project_id']); ?></td>
                        <td><?php echo get_task_name($val['task_id']); ?></td>
                        <?php if($var['role'] == 1){ ?>
                        <td>
                          <!-- <?php echo get_phase_name($val['phase_id']); ?> -->
                          <button type="button" class="btn phase btn-block btn-outline-<?php echo display_phase_color($val['phase_id']); ?>" style="border-radius: 0.9rem;border: 1px solid <?php echo display_new_task_color($val['phase_id']);?>;color: <?php echo display_new_task_color($val['phase_id']);?>;"><b><?php echo get_phase_name($val['phase_id']); ?></b></button>
                        </td>
                        <?php } ?>
                        <?php $today = get_date(); 
                          if($val['end_date'] < $today){ ?>
                          <td style="color: red"><?php echo date('M d',strtotime($val['start_date'])); ?> - <?php echo date('M d',strtotime($val['end_date'])); ?></td>
                          <?php }else{ ?> 
                              <td><?php echo date('M d',strtotime($val['start_date'])); ?> - <?php echo date('M d',strtotime($val['end_date'])); ?></td>

                        <?php } ?>
                      </tr>
                      <?php } ?>
                            <?php }else{?>
                            <tr>
                                <td colspan="4">No Data</td>
                            <tr>
                        <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <!-- /.card -->
          </div>
        </div>
    </div>
</div>