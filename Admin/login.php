<?php

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
  <meta charset="UTF-8">
  <title>Aaha Decor Events</title>
  <!-- Fontawesome CDN Link -->
  <link rel="stylesheet" href="css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assets/kabali/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/kabali/css/bootstrap-icons.css" />
  <link rel="stylesheet" href="../assets/kabali/css/login-form-style.css">
  <link rel="icon" type="image/x-icon" href="../assests/kabali/images/holycross.png">
</head>

<body>
  <div class="container">
    <input type="checkbox" id="flip">
    <div class="cover">
      <div class="front">
        <img src="../blog/1.jpg" alt="">
        <!-- <div class="text">
          <span class="text-1">Education MANAGEMENT SYSTEM<br></span>
          <span class="text-2">Holycross </span>
        </div> -->
      </div>

    </div>
    <div class="forms">
      <div class="form-content">
        <div class="login-form">

          <div class="title" id='board-title'>Login</div>

          <div class="alert-box">
            <div class="alert alert-danger text-center mt-3" role="alert" id="error-msg">

            </div>
          </div>

          <form id="login_form" method="post">
            <div class="input-boxes">
              <div class="input-box">
                <i class="fas fa-envelope"></i>
                <input type="mobileno" name="mobileno" placeholder="Enter your Mobile no" id='mobileno' required>
              </div>
              <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Enter your password" id="password" required>
                <i class="bi bi-eye-fill" style="margin-left:auto;margin-right: 6px;" id="togglePassword"></i>
              </div>
              <!-- <div class="text"><a id="forgotpassword">Forgot password?</a></div> -->
              <div class="button input-box">
                <button  type="button"  onclick="validatelogin(event)" class="btn">
                  Submit
                </button>
              </div>
            </div>
          </form>

        </div>

      </div>
    </div>
  </div>
  <script src="../assets/kabali/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/kabali/js/index.js"></script>
  <script>
    validatelogin=(event)=>
    {  
        var mobileno=$('#mobileno').val();

        if(mobileno=='')
        {
            alert('Please Enter your username');
            return false;
        }
       
        var formData = $('#login_form').serialize();
        // Send AJAX request to the Laravel controller
        $.ajax({
            url: 'validate_login.php',
            action: 'POST',
            method: 'POST',
            type: 'POST',
            data: formData,
            headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
            success: function(response) {
                // Handle success response from server
                var result=JSON.parse(response);
                console.log(result.status);
                if(result.status==true)
                {
                    window.location.href = "/Admin/myadmin.php";
                    // location.reload="/AdminDashboard";
                }
                else
                {
                    alert(result.msg);
                    $('#mobileno').val('');
                }
            },
            error: function(xhr, status, error) {
                // Handle errors
                console.log(xhr.responseText);
            }
        });
    }
    </script>
    <script src="../assets/kabali/js/jquery-3.2.1.min.js"></script>
</body>

</html>