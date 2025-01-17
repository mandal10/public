<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MF Darzi - @yield('title')</title>
    <link rel="shortcut icon" type="image/png" href="{{ url('/assets/images/fav-Icon.png') }}" />
    <link rel="stylesheet" href="./assets/css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.6.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    
</head>

<body>
    <header class="main_header_section">
        <div class="web-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-6">
                        <div class="header_search_box">
                            <input type="search" id="search" name="search" placeholder="Search">
                            <img class="input_search" src="{{ url('/assets/images/search-icon.svg') }}"
                                alt="search-icon">
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-6 text-right">
                        <div class="header_right_box">
                            <div class="dropdown">
                                <button class="header_drop_btn dropdown-toggle" type="button" data-toggle="dropdown">
                                    <img src="{{ url('/assets/images/profile.jpg') }}" alt="user-icon" /> Hi Admin
                                </button>
                                <div class="dropdown-menu header_admin_drop">
                                    <div class="admin_profile_box">
                                        <img src="{{ url('/assets/images/profile.jpg') }}" alt="user-icon" />
                                        <div>
                                            <h3>Admin</h3>
                                            <a href="#">admin@gmail.com</a>
                                        </div>
                                    </div>
                                    <div class="profile_logout_btn">
                                        <a class="dropdown-item Profile_bor" href="/profile">Profile</a>
                                        <a class="dropdown-item" href="#">Logout</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mob-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-6">
                        <div class="header_search_box">
                            <input type="search" id="search" name="search" placeholder="Search">
                            <img class="input_search" src="{{ url('/assets/images/search-icon.svg') }}"
                                alt="search-icon">
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-6 text-right">
                        <img id="mob-menu" class="menu-icon" src="{{ url('/assets/images/menu-burger.svg') }}"
                            alt="Menu" />
                    </div>
                </div>
            </div>
        </div>
    </header>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $("#mob-menu").on("click", function() {
            $(".main_sidebar_section").addClass("addsidebar");
        });
    </script>
</body>

</html>
