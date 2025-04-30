<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MF Darzi - @yield('title')</title>
    <link rel="shortcut icon" type="image/png" href="{{ url('/assets/images/fav-Icon.png') }}" />
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.6.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" rel="stylesheet">
    <script>
        var base_url = '{{ url('/') }}';
        var csrf_token = "{{ csrf_token() }}";
    </script>
</head>

<body>
    <header class="main_header_section">
        <div class="web-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-6">
                        {{-- <div class="header_search_box">
                            <input type="search" id="search" name="search" placeholder="Search">
                            <img class="input_search" src="{{ url('/assets/images/search-icon.svg') }}"
                                alt="search-icon">
                        </div> --}}
                    </div>
                    <div class="col-md-6 col-sm-6 col-6 text-right">
                        <div class="header_right_box">
                            <div class="dropdown">
                                <button class="header_drop_btn dropdown-toggle" type="button" data-toggle="dropdown">
                                    {{-- <img src="{{ url('/assets/images/profile.jpg') }}" alt="user-icon" /> Hi {{Auth::user()->name ?? "User"}}
                                     --}}
                                    @if (Auth::user()->avtar == null || Auth::user()->avtar == '')
                                        <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" /> Hi
                                        {{ Auth::user()->name ?? 'User' }}
                                    @else
                                        <img src="{{ App\Services\UploadImage::getExistsSignedUrl(Auth::user()->avtar) }}"
                                            alt="user-icon" /> Hi {{ Auth::user()->name ?? 'User' }}
                                    @endif
                                </button>
                                <div class="dropdown-menu header_admin_drop">
                                    <div class="admin_profile_box">
                                        {{-- <img src="{{ url('/assets/images/profile.jpg') }}" alt="user-icon" />
                                         --}}
                                        @if (Auth::user()->avtar == null || Auth::user()->avtar == '')
                                            <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                        @else
                                            <img src="{{ App\Services\UploadImage::getExistsSignedUrl(Auth::user()->avtar) }}"
                                                alt="user-icon" />
                                        @endif
                                        <div>
                                            <h3>{{ Auth::user()->name ?? 'Admin' }}</h3>
                                            <a href="#">{{ Auth::user()->email ?? 'admin@gmail.com' }}</a>
                                        </div>
                                    </div>
                                    <div class="profile_logout_btn">
                                        <a class="dropdown-item Profile_bor" @if(Auth::user()->id == 1) href="{{ route('admin-profile') }}" @else href="{{ route('profile') }}" @endif>Profile</a>
                                        <a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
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
                        <div class="menu-icon">
                            <img id="mob-menu"  src="{{ url('/assets/images/menu.png') }}"
                                alt="Menu" />
                        </div>
                        {{-- <div class="header_search_box">
                            <input type="search" id="searchh" name="searchh" placeholder="Search">
                            <img class="input_search" src="{{ url('/assets/images/search-icon.svg') }}"
                                alt="search-icon">
                        </div> --}}
                    </div>
                    <div class="col-md-6 col-sm-6 col-6 text-right">
                     

                        <div class="header_right_box">
                            <div class="dropdown">
                                <button class="header_drop_btn dropdown-toggle" type="button" data-toggle="dropdown">
                                    {{-- <img src="{{ url('/assets/images/profile.jpg') }}" alt="user-icon" /> Hi {{Auth::user()->name ?? "User"}}
                                         --}}
                                    @if (Auth::user()->avtar == null || Auth::user()->avtar == '')
                                        <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" /> Hi
                                        {{ Auth::user()->name ?? 'User' }}
                                    @else
                                        <img src="{{ App\Services\UploadImage::getExistsSignedUrl(Auth::user()->avtar) }}"
                                            alt="user-icon" /> Hi {{ Auth::user()->name ?? 'User' }}
                                    @endif
                                </button>
                                <div class="dropdown-menu header_admin_drop">
                                    <div class="admin_profile_box">
                                        {{-- <img src="{{ url('/assets/images/profile.jpg') }}" alt="user-icon" />
                                             --}}
                                        @if (Auth::user()->avtar == null || Auth::user()->avtar == '')
                                            <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                        @else
                                            <img src="{{ App\Services\UploadImage::getExistsSignedUrl(Auth::user()->avtar) }}"
                                                alt="user-icon" />
                                        @endif
                                        <div>
                                            <h3>{{ Auth::user()->name ?? 'Admin' }}</h3>
                                            <a href="#">{{ Auth::user()->email ?? 'admin@gmail.com' }}</a>
                                        </div>
                                    </div>
                                    <div class="profile_logout_btn">
                                        <a class="dropdown-item Profile_bor" href="{{ route('profile') }}">Profile</a>
                                        <a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.8/js/jquery.dataTables.min.js" defer="defer"></script>
    <script>
        @if (Session::has('message'))
            var type = "{{ Session::get('alert-type', 'info') }}"
            switch (type) {
                case 'info':

                    toastr.options.timeOut = 1000;
                    toastr.info("{{ Session::get('message') }}");
                    break;
                case 'success':

                    toastr.options.timeOut = 1000;
                    toastr.success("{{ Session::get('message') }}");

                    break;
                case 'warning':

                    toastr.options.timeOut = 1000;
                    toastr.warning("{{ Session::get('message') }}");
                    break;
                case 'error':

                    toastr.options.timeOut = 1000;
                    toastr.error("{{ Session::get('message') }}");
                    break;
            }
        @endif
    </script>

    <script>
        $("#mob-menu").on("click", function() {
            $(".main_sidebar_section").addClass("addsidebar");
        });
    </script>
</body>

</html>
