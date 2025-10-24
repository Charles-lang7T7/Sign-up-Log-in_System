<?php 
  require_once ('config.php');
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Signup</title>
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
      SPEEDMOTO RACING BIKES
      <br />
      <h5>WONDER. ENGINEERED.</h5>
      <p>Explore SPEEDMOTO's racing bikes built for speed and power.</p>
    </div>

    <div class="wrapper">
      <h1>Sign up</h1>
      <p id="error-message"></p>

      <form action="Sign-up.php" id="form" method="POST">
        <div>
          <label for="firstname-input">
            <i class="ri-user-3-fill"></i>
          </label>
          <input
            type="text"
            name="firstname"  
            id="firstname-input"
            placeholder="Username..."
            required
          />
        </div>
        <div>
          <label for="email-input">
            <span><i class="ri-mail-fill"></i></span>
          </label>
          <input
            type="email"
            name="email"  
            id="email-input"
            placeholder="Email..."
            required
          />
        </div>
        <div>
          <label for="phone-input">
            <span><i class="ri-phone-fill"></i></span>
          </label>
          <input
            type="tel"
            name="phone"  
            id="phone-input"
            placeholder="Phone..."
            required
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
            required
          />
        </div>
        <div>
          <label for="repeat-password-input">
            <i class="ri-lock-fill"></i>
          </label>
          <input
            type="password"
            name="repeatPassword"  
            id="repeat-password-input"
            placeholder="Repeat Password..."
            required
          />
        </div>
        <button type="submit" name="sign-up" id="sign-up">Sign up</button>  
      </form>
      <p>
        Already have an account?
        <a href="log-in.php">Log in</a>
      </p>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
      $(function(){
          $('#sign-up').click(function(e){

            var valid = this.form.checkValidity();

            if(valid){
              
              var firstname        = $('#firstname-input').val();
              var email            = $('#email-input').val();  
              var phone            = $('#phone-input').val();
              var password         = $('#password-input').val();
              var repeatPassword   = $('#repeat-password-input').val();

              if(password !== repeatPassword){
                Swal.fire({
                  title:  'Error!',
                  text:   'Passwords do not match.',
                  icon:   'error'
                });
                return false;
              }

              e.preventDefault();

              $.ajax({
                type:  'POST',
                url:   'process.php',
                data: {
                  firstname:        firstname, 
                  email:            email, 
                  phone:            phone, 
                  password:         password, 
                  repeatPassword:   repeatPassword
                },
                success: function(data){
                  if(data === 'Successfully saved.'){
                    Swal.fire({
                      title:  'Signed Up Successfully!',
                      text:    data,
                      icon:   'success'
                    }).then(() => {
                      window.location.href = 'log-in.php';
                    });
                  } else {
                    Swal.fire({
                      title:  'Error!',
                      text:    data,
                      icon:   'error'
                    });
                  }
                },
                error: function(xhr, status, error){
                  Swal.fire({
                    title:  'Error!',
                    text:   'There was an error while signing up: ' + error,
                    icon:   'error'
                  });
                }
              });
            }
          });
      });
    </script>

  </body>
</html>
