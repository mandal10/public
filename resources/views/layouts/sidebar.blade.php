<section class="main_sidebar_section" id="sidebarScroll">
    <img id="close-menu" class="close-icon" src="{{ url('/assets/images/close.svg') }}" alt="Close Menu" />

    <ul class="sidebar_menu">
        <div class="header_left_box">
            <img class="logo" src="{{ url('/assets/images/logo.png') }}" alt="Website Logo" />
        </div>
        <li class="">
            <a href="{{ route('dashboard') }}"
                class=" {{ Route::is('dashboard') || Route::is('profile') ? ' active' : '' }}">
                <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/dashboard.svg') }}"
                    alt="Dashboard-icon" />
                Dashboard
            </a>
        </li>
        <li class="">
            <a href="{{ route('vendor') }}" class=" {{ Route::is('vendor') ? ' active' : '' }}">
                <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/vendor.svg') }}" alt="Vendor-icon" />
                Vendor
            </a>
        </li>
        <li class="">
            <a href="{{ route('inventory') }}"
                class=" {{ Route::is('inventory') || Route::is('inventory-view') || Route::is('inventory-edit') ? ' active' : '' }}">
                <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/inventory.svg') }}"
                    alt="Inventory-icon" />
                Inventory
            </a>
        </li>
        <li class="">
            <a href="{{ route('customer') }}"
                class=" {{ Route::is('customer') || Route::is('customer-all-order') || Route::is('customer-profile') || Route::is('customer-view-order-detail') || Route::is('customer-edit-order-detail') ? ' active' : '' }}">
                <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/customers.svg') }}"
                    alt="Customers-icon" />
                Customers
            </a>
        </li>
        <li class="">
            <a href="{{ route('user') }}"
                class=" {{ Route::is('user') || Route::is('user-add') || Route::is('user-edit') ? ' active' : '' }}">
                <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/users.svg') }}" alt="Users-icon" />
                Users
            </a>
        </li>
        <li class="">
            <a href="{{ route('order') }}"
                class=" {{ route::is('order') || Route::is('running-order-view') || Route::is('running-order-edit') || Route::is('complete-order-view') || Route::is('complete-order-edit') ? ' active' : '' }}">
                <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/Orders.svg') }}" alt="Orders-icon" />
                Orders
            </a>
        </li>

        <div id="main">
            <div class="accordion" id="faq">
                <div class="car">
                    <li class="card_drop" id="ReportTab">
                        <a href="#" class="btn btn-header-link" data-toggle="collapse" data-target="#Reports"
                            aria-expanded="true" aria-controls="Reports">
                            <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/Orders.svg') }}"
                                alt="Reports-icon" />
                            Reports
                        </a>
                    </li>
                    <div id="Reports" class="collapse" aria-labelledby="ReportTab" data-parent="#faq">
                        <div class="card-body sidebar_drop_body">
                            <li class="">
                                <a href="{{ route('inventory-report') }}" class=" {{ route::is('inventory-report') || Route::is('inventory-report-list') || Route::is('inventory-report-fabric-list') ? ' active' : '' }}">
                                    Inventory
                                </a>
                            </li>
                            <li class="">
                                <a href="#">Salesman</a>
                            </li>
                            <li class="">
                                <a href="#">Salesman Incentive</a>
                            </li>
                            <li class="">
                                <a href="#">Garment</a>
                            </li>
                            <li class="">
                                <a href="#">Pattern Cutter</a>
                            </li>
                            <li class="">
                                <a href="#">Factory Head</a>
                            </li>
                            <li class="">
                                <a href="#">Inhouse</a>
                            </li>
                            <li class="">
                                <a href="#">Delayed Order</a>
                            </li>
                            <li class="">
                                <a href="#">Alteration</a>
                            </li>
                            <li class="">
                                <a href="#">Item Track Report</a>
                            </li>
                        </div>
                    </div>
                </div>
                <div class="car">
                    <li class="card_drop" id="Settings">
                        <a href="#" class="btn btn-header-link" data-toggle="collapse" data-target="#settingsDrop"
                            aria-expanded="true" aria-controls="settingsDrop">
                            <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/settings.svg') }}"
                                alt="settings-icon" />
                            Settings
                        </a>
                    </li>

                    <div id="settingsDrop" class="collapse" aria-labelledby="Settings" data-parent="#faq">
                        <div class="card-body sidebar_drop_body">
                            <li class="">
                                <a href="{{ route('garment') }}"
                                    class=" {{ route::is('garment') ? ' active' : '' }}">
                                    Garment
                                </a>
                            </li>
                            <li class="">
                                <a href="#">Garment Prep. Time</a>
                            </li>
                            <li class="">
                                <a href="#">Measurement Time</a>
                            </li>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <li class="">
            <a href="{{ route('logout') }}">
                <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/logout.svg') }}"
                    alt="logout-icon" />
                Logout
            </a>
        </li>
    </ul>
</section>

@php
    $financialToolList = ['inventory-report', 'inventory-report-list', 'inventory-report-fabric-list'];
    $isFinanacialTool = in_array(request()->segment(1), $financialToolList);
@endphp


<script>
    $("#close-menu").on("click", function() {
        $(".main_sidebar_section").removeClass("addsidebar");
    });

    var isFinActive = '{{ $isFinanacialTool }}';
    if (isFinActive) {
        $('#ReportTab.card_drop').trigger('click');
        $('#Reports .collapse').css({
            "display": "block"
        });
    }
</script>
