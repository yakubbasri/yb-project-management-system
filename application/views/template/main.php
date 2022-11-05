<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $subModul; ?></title>

  <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
   <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?php echo base_url()?>/plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>/plugins/jqvmap/jqvmap.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>/plugins/daterangepicker/daterangepicker.css">
    <!-- summernote -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>/plugins/summernote/summernote-bs4.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- SweetAlert 2.0 -->
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- summernote -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>/plugins/summernote/summernote-bs4.min.css">
  <!-- CodeMirror -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>/plugins/codemirror/codemirror.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>/plugins/codemirror/theme/monokai.css">

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

</head>

<style>
thead{
  background-color: #0080ff;
  color: white;
}

.table-responsive-md{
  overflow-x:auto;
}

table th, td
{

  text-align:  center;
  font-size: 16px;
}
.project{
    padding: .05rem 1.1rem;
}

.pagination > li {
    font-size: 0.7rem ;
    
    margin: 0px 3px;
    cursor: pointer;
}

.pagination li a{
    padding: 5px 10px;
    border-radius: 5px;
    border: 1px solid #dedede;
    text-decoration: none;
    /* color: rgba(0, 0, 0, 0.4); */
    color: black;
}
.pagination li:hover a{
    background-color: #66b3ff;
    text-decoration: none;
    color: white;
}
.pagination li.active a{
    background-color: #0073e6;
    text-decoration: none;
    color: white;
    font-weight: 700;
}

.notification td{
  text-align: left;
}

.notification td.Ndate{
  text-align: center;
}

.btn.btn-flat{
  border-width: 0 !important;
}

.btn-group-flat>.btn, .btn-flat{
  padding: .04rem .01rem !important;
}

.phase{
  padding: .04rem .01rem !important;
}
</style>

<body class="hold-transition sidebar-mini layout-navbar-fixed layout-footer-fixed layout-fixed">
<div class="wrapper">

  <!-- Top Navigation -->
  <?php $this->load->view('template/header'); ?>
  <!-- End Top Navigation -->

  <!-- Left navbar-header -->
  <?php $this->load->view('template/sidebar'); ?>
  <!-- Left navbar-header end -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">

   <!-- Content Header (Page header) -->
   <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><?php echo $modul; ?></h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#"><?php echo $modul; ?></a></li>
              <li class="breadcrumb-item"><?php echo $subModul; ?></li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    
    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">

                    <?php echo $content; ?>
            </div>
        </div>
    </div>

    
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
  
  <script>
    $(function () {
        //Date picker
        $('#start_date').datetimepicker({
              format: 'DD/MM/yyyy'
          });

      //Date picker
      $('#end_date').datetimepicker({
              format: 'DD/MM/yyyy'
          });

      $('#edit_start_date').datetimepicker({
              format: 'DD/MM/yyyy'
          });

      //Date picker
      $('#edit_end_date').datetimepicker({
              format: 'DD/MM/yyyy'
          });

          $('#s_start_date').datetimepicker({
              format: 'DD/MM/yyyy'
          });

      //Date picker
      $('#s_end_date').datetimepicker({
              format: 'DD/MM/yyyy'
          });

          $('.select2').select2({
              theme: 'bootstrap4'
          });

      //Summernote
    $('#summernote').summernote();

    //CodeMirror
    // CodeMirror.fromTextArea(document.getElementById("codeMirrorDemo"), {
    //   mode: "htmlmixed",
    //   theme: "monokai"
    // });
    });
  </script>

  <?php $this->load->view('template/footer'); ?>
  <!-- Main Footer -->

</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="<?php echo base_url()?>/plugins/jquery/jquery.min.js"></script>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script> -->
<!-- Bootstrap -->
<script src="<?php echo base_url()?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE -->
<script src="<?php echo base_url()?>/dist/js/adminlte.js"></script>
<!-- Bootstrap 4 -->
<script src="<?php echo base_url()?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Toastr -->
<script src="<?php echo base_url()?>/plugins/toastr/toastr.min.js"></script>

<!-- OPTIONAL SCRIPTS -->
<!-- <script src="<?php echo base_url()?>/plugins/chart.js/Chart.min.js"></script> -->
<!-- AdminLTE for demo purposes -->
<script src="<?php echo base_url()?>/dist/js/demo.js"></script>
<!-- bs-custom-file-input -->
<script src="<?php echo base_url()?>/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<!-- daterangepicker -->
<script src="<?php echo base_url(); ?>/plugins/moment/moment.min.js"></script>
<script src="<?php echo base_url(); ?>/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?php echo base_url(); ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- <script src="<?php echo base_url(); ?>/plugins/chart.js/Chart.min.js"></script> -->
<!-- Select2 -->
<script src="<?php echo base_url(); ?>/plugins/select2/js/select2.full.min.js"></script>
<!-- Summernote -->
<script src="<?php echo base_url(); ?>/plugins/summernote/summernote-bs4.min.js"></script>

<script>
  $(document).ready(function(){

    $(".alert-success").fadeTo(2000, 500).slideUp(500, function() {
      $(".alert-success").slideUp(500);
    });

    $(".alert-danger").fadeTo(2000, 500).slideUp(500, function() {
      $(".alert-danger").slideUp(500);
    });

    $('#project_table').on('click','.btnDel',function(){
        var project_id=$(this).attr('data');
        $('#project_id_del').val(project_id);        
    });

    $('#team_table').on('click','.delTeam',function(){
        var team_id=$(this).attr('data');
        $('#team_id_del').val(team_id);        
    });
  });
</script>
        

</body>
</html>
