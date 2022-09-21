<?php $var = $this->session->userdata('usr_profile'); ?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="#" class="brand-link">
    <h5 class="brand-text font-weight-light">ESANA</h5>
  </a>

  <div class="sidebar">
  <!-- Sidebar user panel (optional) -->

  <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
      <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-user-circle"></i>
              <p> <?= $var['username'] ?>
                <i class="fas fa-angle-left right"></i>
              </p>
          </a>
          <ul class="nav nav-treeview">
            <!-- <li class="nav-item">
              <a href="" class="nav-link">
                <i class="nav-icon fas fa-user"></i>
                  <p>Profile</p>
              </a>
            </li> -->
            <li class="nav-item">
              <a href="<?php echo base_url().'login/logout' ?>" class="nav-link">
                <i class="nav-icon fas fa-sign-out-alt"></i>
                  <p>Logout</p>
              </a>
            </li>
          </ul>
        </li>
        <!-- <li class="nav-header">--MAIN MENU</li> -->
          <li class="nav-item">
            <a href="<?php echo base_url().'dashboard' ?>" class="nav-link <?= $this->uri->segment(1) == 'dashboard' && $this->uri->segment(2) == '' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo base_url().'project/display_project' ?>" class="nav-link <?= $this->uri->segment(1) == 'project' && $this->uri->segment(2) == 'display_project' ? 'active' : '' ?>">
              <i class="fas fa-project-diagram nav-icon"></i>
              <p>Project List</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo base_url().'task/display_all_task' ?>" class="nav-link <?= $this->uri->segment(1) == 'task' && $this->uri->segment(2) == 'display_all_task' ? 'active' : '' ?>">
              <i class="fas fa-tasks nav-icon"></i>
              <?php if($var['role'] ==1){ ?>
              <p>Task List</p>
              <?php } else{?>
              <p>My Task</p>
              <?php } ?>
            </a>
          </li> 
          
          <?php if($var['role'] ==1): ?>
          <li class="nav-item">
            <a href="<?php echo base_url().'comment/inbox' ?>" class="nav-link <?= $this->uri->segment(1) == 'comment' && $this->uri->segment(2) == 'inbox' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-bell"></i>
              <p>
                Inbox
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo base_url().'project/display_team' ?>" class="nav-link <?= $this->uri->segment(1) == 'project' && $this->uri->segment(2) == 'display_team' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Team
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo base_url().'staff/display_staff' ?>" class="nav-link <?= $this->uri->segment(1) == 'staff' && $this->uri->segment(2) == 'display_staff' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-user"></i>
              <p>
                Staff
              </p>
            </a>
          </li>
          <?php endif; ?>
          
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>