<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="./assets/css/style.css" />
    <link rel="shortcut icon" type="image/png" href="{{ url('/assets/images/fav-Icon.png') }}" />
    <title>MF Darzi Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.6.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="login_main_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-lg-6 p-0">
                    <div class="login_left_box">
                        <img src="{{ url('/assets/images/login-image.png') }}" alt="Login banner image">
                    </div>
                </div>
                <div class="col-md-12 col-lg-6 p-0">
                    <div class="login_right_box">
                        <div class="login_form_box">
                            <div class="login_logo_img">
                                <img class="logo" src="{{ url('/assets/images/logo.png') }}" alt="Website Logo" />
                            </div>
                            <form action="">
                                <h3>Welcome Back</h3>
                                <p>Hello there, Log in to continue</p>
                                <div class="login_input_box">
                                    <input type="text" name="name" id="name" placeholder="Enter Username">
                                </div>
                                <div class="login_input_box">
                                    <input type="password" name="password" id="password" placeholder="Enter Password">
                                    <i class="password_eye_icon fa fa-fw fa-eye-slash"></i>
                                </div>
                                <button class="Sign_in_btn" type="button">Sign in</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(".password_eye_icon").click(function() {
            $(this).toggleClass("fa-eye fa-eye-slash");
            input = $(this).parent().find("input");
            if (input.attr("type") == "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });
    </script>
</body>

</html>
