<?php 
  require_once ('config.php');
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="icon" href="ducati_id.png" type="image" />
    <link rel="stylesheet" href="Signup-Login.css" />
    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css"
      rel="stylesheet"
    />
  </head>
  <body>
    <video autoplay loop muted playsinline id="bg-video">
      <source
        src="DUCATI_VIDEOHERO1.mp4"
        type="video/mp4"
      />
    </video>

    <div id="video-text">
      <h1>SPEEDMOTO RACING BIKES</h1>
      <br />
      <h5>WONDER. ENGINEERED.</h5>
      <p>Explore SPEEDMOTO's racing bikes built for speed and power.</p>
    </div>

    <div class="wrapper">
      <h1>Log in</h1>
      <p id="error-message"></p>
      <form id="form">
        <div>
          <label for="email-input">
            <span><i class="ri-mail-fill"></i></span>
          </label>
          <input
            type="email"
            name="email"
            id="email-input"
            placeholder="Email..."
          />
        </div>
        <div>
          <label for="password-input">
            <i class="ri-lock-fill"></i>
          </label>
          <input
            type="password"
            name="password"
            id="password-input"
            placeholder="Password..."
          />
        </div>
        <button type="submit" id="log-in" name="log-in">Log in</button>
      </form>
      <p>
        New to SpeedMoto?
        <a href="Sign-up.php">Create an Account</a>
      </p>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
      $(function(){
          $('#log-in').click(function(e){
              e.preventDefault();

              var email =     $('#email-input').val();
              var password =  $('#password-input').val();

              
              if(email === '' || password === '') {
                  Swal.fire({
                      title:  'Error!',
                      text:   'Please fill in all fields.',
                      icon:   'error'
                  });
                  return false;
              }

              $.ajax({
                  type:   'POST',
                  url:    'login-process.php',
                  data: {
                      email: email,
                      password: password
                  },
                  success: function(data){
                      if(data === 'Login successful!') {
                          Swal.fire({
                              title:  'Login Successful!',
                              text:   'Welcome back!',
                              icon:   'success'
                          }).then(() => {
                              
                              window.location.href = '#'; 
                          });
                      } else {
                          Swal.fire({
                              title:  'Login Failed!',
                              text:    data,
                              icon:   'error'
                          });
                      }
                  },
                  error: function(xhr, status, error){
                      Swal.fire({
                          title:   'Error!',
                          text:    'There was an error while logging in: ' + error,
                          icon:    'error'
                      });
                  }
              });
          });

          $('#form').submit(function(e){
              e.preventDefault();
              $('#log-in').click();
          });
      });
    </script>
  </body>
</html>