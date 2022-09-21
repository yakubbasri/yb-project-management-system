<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url()?>/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="<?php echo base_url()?>/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url()?>/dist/css/adminlte.min.css">

    <!-- SweetAlert 2.0 -->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>

<style>
  body {
  background-image: url('<?php echo base_url()?>/images/bg-image.jpg');
  background-repeat: no-repeat;
  background-attachment: fixed;
  background-size: 100% 100%;
  background-position: center;
}

@media screen and (max-width: 768px) {
  body{
    background-size: auto 100%;
  }
}

#login-form.validation input#username,
        #login-form.validation input#password {
            border-color: red;
            animation: bzz .3s ease 2 forwards
        }

        #login-form.validation:after {
            content: "Invalid username or password!";
            position: absolute;
            color: red;
            font-size: 13px;
            top: 45%;
            white-space: nowrap;
            right: 46%;
            z-index: 99999;
            width: 100px;
            height: 100px;
        }
</style>
<body class="hold-transition login-page">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary" style="opacity: 90%;background: linear-gradient(to bottom, #003366 0%, #00ccff 100%);color:white;border:solid 5px #204060">
    <div class="card-header text-center">
      <h2><b>ESANA</b></h2>
    </div>
    <div class="card-body">
    <div align="center"><i class="fas fa-user-circle" style="font-size:50px;padding-bottom: 3px;color:white"></i></div>
      <p class="login-box-msg">Login to your account</p>
      <form id="login-form">
        <div class="input-group mb-3">
          <input name="username" type="text" class="form-control" placeholder="Username" id="username">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input name="password" type="password" class="form-control" placeholder="Password" id="password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
      </form>
    </div>
    <!-- /.card-body -->
    <div class="card-footer">
      <button type="button" class="btn btn-primary btn-block submit-btn">Sign In</button>
    </div>
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->

<script>

var baseURL = "<?php echo base_url(); ?>";

$(document).ready(function(){
    $(".submit-btn").on("click", function(event){

        event.preventDefault(); // avoid to execute the actual submit of the form.

        var formValues= $("#login-form").serialize();

        $.ajax({
            type: "POST",
            url: baseURL + "login",
            data: formValues,
            dataType: 'json',
            success: function(data) {
                if (data.status == 'error') {
                  document.getElementById("login-form").classList.add("validation");
                        setTimeout(() => {
                            document.getElementById("login-form").classList.remove("validation");
                        }, 800)
                } else {
                    window.location = `${data.message}`;
                }
            }
        });

    });

});
</script>

</body>

</html>
