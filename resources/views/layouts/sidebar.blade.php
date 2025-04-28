<section class="main_sidebar_section" id="sidebarScroll">
    <img id="close-menu" class="close-icon" src="{{ url('/assets/images/close.svg') }}" alt="Close Menu" />


    {{-- Admin Routes --}}
    @if (strtolower(Auth::user()->getRoleName()->name) == 'admin')
        <ul class="sidebar_menu">
            <div class="header_left_box">
                <img class="logo" src="{{ url('/assets/images/logo.png') }}" alt="Website Logo" />
            </div>
            <li class="">
                <a href="{{ url('admin/dashboard') }}"
                    class=" {{ Route::is('dashboard') || Route::is('profile') ? ' active' : '' }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/dashboard.svg') }}"
                        alt="Dashboard-icon" />
                    Dashboard
                </a>
            </li>

            <li class="">
                <a href="{{ route('vendor') }}" class=" {{ route::is('vendor') ? ' active' : '' }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/vendor.svg') }}"
                        alt="Vendor-icon" />
                    Vendor
                </a>
            </li>
            <li class="">
                <a href="{{ route('inventory') }}"
                    class=" {{ route::is('inventory') || route::is('inventory-view') || route::is('inventory-edit') ? ' active' : '' }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/inventory.svg') }}"
                        alt="Inventory-icon" />
                    Inventory
                </a>
            </li>
            <li class="">
                <a href="{{ route('customer') }}"
                    class=" {{ route::is('customer') || route::is('customer-all-order') || route::is('customer-profile') || Route::is('customer-view-order-detail') || Route::is('customer-edit-order-detail') ? ' active' : '' }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/customers.svg') }}"
                        alt="Customers-icon" />
                    Customers
                </a>
            </li>
            <li class="">
                <a href="{{ route('user') }}"
                    class=" {{ route::is('user') || route::is('user-add') || route::is('user-edit') ? ' active' : '' }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/users.svg') }}" alt="Users-icon" />
                    Users
                </a>
            </li>
            <li class="">
                <a href="{{ route('order') }}"
                    class=" {{ route::is('order') || route::is('running-order-view') || route::is('running-order-edit') || route::is('complete-order-view') || route::is('complete-order-edit') ? ' active' : '' }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/Orders.svg') }}"
                        alt="Orders-icon" />
                    Orders
                </a>
            </li>
            <li class="">
                <a href="{{ route('coupon-code') }}"
                    class="{{ route::is('coupon-code') || route::is('coupon-add') || route::is('coupon-edit') || route::is('coupon-used-list') ? 'active' : '' }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/coupon.svg') }}"
                        alt="Orders-icon" />
                    Coupon Code
                </a>
            </li>
            <li class="">
                <a href="{{ route('credit-coupon') }}"
                    class="{{ route::is('credit-coupon') || route::is('credit-coupon-add') || route::is('credit-coupon-edit') ? 'active' : '' }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/coupon.svg') }}"
                        alt="Orders-icon" />
                    Credit Coupon
                </a>
            </li>
            <li class="">
                <a href="{{ url('admin/fabric-selling-index') }}"
                    class="{{ route::is('fabric-selling-index') || route::is('fabric-selling-view') || route::is('fabric-selling-billing-history') ? 'active' : '' }} ">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/fabric.png') }}"
                        alt="Fabric Selling" />
                    Fabric Selling
                </a>
            </li>

            <div id="main">
                <div class="accordion" id="faq">
                    <div class="car">
                        <li class="card_drop" id="ReportTab">
                            <a class="btn btn-header-link" data-toggle="collapse" data-target="#Reports"
                                aria-expanded="true" aria-controls="Reports" id="rep_a">
                                <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/Orders.svg') }}"
                                    alt="Reports-icon" />
                                Reports
                            </a>
                        </li>
                        <div id="Reports" class="collapse" aria-labelledby="ReportTab"  data-parent="#faq">
                            <div class="card-body sidebar_drop_body">
                                <li class="" >
                                    <a href="{{ route('inventory-report') }}" id="reportListing1"
                                        class="{{ route::is('inventory-report') || route::is('inventory-report-list') || route::is('inventory-report-fabric-list') ? 'active' : '' }}">
                                        Inventory
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('salesman-report') }}" id="reportListing2"
                                        class="{{ route::is('salesman-report') || route::is('salesman-report-list') ? 'active' : '' }}">
                                        Salesman
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('salesman-incentive') }}" id="reportListing3"
                                        class="{{ route::is('salesman-incentive') || route::is('salesman-incentive-list') ? 'active' : '' }}">
                                        Salesman Incentive
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('report-garment') }}" id="reportListing4"
                                        class="{{ route::is('report-garment') ? 'active' : '' }}">
                                        Garment
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('pattern-cutter') }}" id="reportListing5"
                                        class="{{ route::is('pattern-cutter') || route::is('pattern-cutter-complete-list') || route::is('pattern-cutter-panding-list') ? 'active' : '' }}">
                                        Pattern Cutter
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('factory-head') }}" id="reportListing6"
                                        class="{{ route::is('factory-head') || route::is('factory-head-tailor-report') || route::is('factory-head-alteration-report') ? 'active' : '' }}">
                                        Factory Head
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('inhouse') }}" id="reportListing7"
                                        class="{{ route::is('inhouse') || route::is('inhouse-non-expiry-view') || route::is('inhouse-expiry-view') ? 'active' : '' }}">
                                        Inhouse
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('delayed-order') }}" id="reportListing8"
                                        class="{{ route::is('delayed-order') || route::is('delayed-order-view') ? 'active' : '' }} ">
                                        Delayed Order
                                    </a>
                                </li>
                                {{-- <li class="">
                                    <a href="#" id="reportListing9">Alteration</a>
                                </li> --}}
                                  <li class="">
                                    <a href="{{route('garments-in-process')}}" class="{{ route::is('garments-in-process') ? 'active' : '' }}" id="reportListing9">
                                        Garments In Process
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('item-track-report') }}" id="reportListing10"
                                        class="{{ route::is('item-track-report') || route::is('item-track-report-order-details') || route::is('item-track-report-history') ? 'active' : '' }}">
                                        Item Track Report
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('alteration-delayed') }}" id="reportListing11"
                                        class="{{ route::is('alteration-delayed') ? 'active' : '' }}">
                                        Alteration Delayed
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('billing-report') }}" id="reportListing12"
                                        class="{{ route::is('billing-report') || route::is('billing-report-cash-listing') ? 'active' : '' }}">
                                        Billing Report
                                    </a>
                                </li>
                            </div>
                        </div>
                    </div>
                    <div class="car">
                        <li class="card_drop" id="Settings">
                            <a href="#" class="btn btn-header-link" data-toggle="collapse"
                                data-target="#settingsDrop" aria-expanded="true" aria-controls="settingsDrop">
                                <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/settings.svg') }}"
                                    alt="settings-icon" />
                                Settings
                            </a>
                        </li>

                        <div id="settingsDrop" class="collapse" aria-labelledby="Settings" data-parent="#faq">
                            <div class="card-body sidebar_drop_body">
                                <li class="">
                                    <a href="{{ route('transport') }}" id="settingListing8"
                                        class=" {{ route::is('transport') || route::is('add-transport') || route::is('edit-transport') ? ' active' : '' }}">
                                     Transport
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('freight-hsn') }}" id="settingListing1"
                                        class=" {{ route::is('freight-hsn') || route::is('add-update')  ? ' active' : '' }}">
                                        Freight Hsn
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('hsn') }}" id="settingListing2"
                                        class=" {{ route::is('hsn') || route::is('add-freight-hsn') || route::is('edit-freight-hsn') ? ' active' : '' }}">
                                         Hsn
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('item') }}" id="settingListing3"
                                        class=" {{ route::is('item') || route::is('item-add') || route::is('item-edit') ? ' active' : '' }}">
                                        Item
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('garment') }}" id="settingListing4"
                                        class=" {{ route::is('garment') || route::is('garment-add') || route::is('garment-edit') ? ' active' : '' }}">
                                        Garment
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('garment-prep-details') }}" id="settingListing5"
                                        class="{{ route::is('garment-prep-details') || route::is('add-garment-prep') || route::is('edit-garment-prep') ? 'active' : '' }}">
                                        Garment Prep. Time
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('measurement') }}" id="settingListing6"
                                        class="{{ route::is('measurement') || route::is('add-measurement') || route::is('edit-measurement') ? 'active' : '' }}">
                                        Measurement Time
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('tailor-list') }}" id="settingListing7"
                                        class="{{ route::is('tailor-list') ? 'active' : '' }}">
                                        Tailor list
                                    </a>
                                </li>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <li class="">
                <a href="{{ route('enquiry') }}" class="{{ route::is('enquiry') ? 'active' : '' }} ">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/search-file.png') }}"
                        alt="search icon" />
                    Enquiry
                </a>
            </li>
            <li class="">
                <a href="{{ route('logout') }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/logout.svg') }}"
                        alt="logout-icon" />
                    Logout
                </a>
            </li>
        </ul>
    @endif
    {{-- end --}}

    {{-- Billing Routes --}}
    @if (strtolower(Auth::user()->getRoleName()->name) == 'billing')
        <ul class="sidebar_menu">
            <div class="header_left_box">
                <img class="logo" src="{{ url('/assets/images/logo.png') }}" alt="Website Logo" />
            </div>
            <li class="">
                <a href="{{ route('dashboard') }}"
                    class=" {{ Route::is('dashboard') || Route::is('cash-listing') ? ' active' : '' }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/dashboard.svg') }}"
                        alt="Dashboard-icon" />
                    Dashboard
                </a>
            </li>
            <li class="">
                <a href="{{route('all-customer')}}"
                    class="{{route::is('all-customer') || Route::is('customer-order-list') || Route::is('customer-order-details') ? 'active' : ''}}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/vendor.svg') }}"
                        alt="Dashboard-icon" />
                        All Customers
                </a>
            </li>
            <li class="">
                <a href="{{ route('advance-customer') }}"
                    class=" {{ Route::is('advance-customer') || Route::is('advance-customer-details') ? ' active' : '' }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/advance-customer.png') }}"
                        alt="Dashboard-icon" />
                        Advance Customers
                </a>
            </li>
            <li class="">
                <a href="{{ route('delivery-customer') }}"
                    class=" {{ Route::is('delivery-customer') || Route::is('delivery-customer-details') ? ' active' : '' }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/customers.svg') }}"
                        alt="Dashboard-icon" />
                        Delivery Customers
                </a>
            </li>
            <li class="">
                <a href="{{ route('fabric-selling') }}"
                    class=" {{ Route::is('fabric-selling') || Route::is('fabric-selling-details') ? ' active' : '' }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/shopping.png') }}"
                        alt="Dashboard-icon" />
                        Fabric Selling
                </a>
            </li>
            <li class="">
                <a href="{{ route('credit-list') }}"
                    class=" {{ Route::is('credit-list') ? ' active' : '' }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/debit.png') }}"
                        alt="Dashboard-icon" />
                        Credit Lists
                </a>
            </li>
            <li class="">
                <a href="{{ route('logout') }}">
                    <img class="show_icon" src="{{ url('/assets/images/sidebar-icon/logout.svg') }}"
                        alt="logout-icon" />
                    Logout
                </a>
            </li>
        </ul>
    @endif
    {{-- end --}}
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
        $('#Reports, .show').trigger('click');
    }
</script>
<script>
    $(document).ready(function() {
        let currentUrl = window.location.href;
        let urlParts   = currentUrl.split("/");
        if(urlParts.includes("admin"))
        {
             checkUrl();
        }else{
            return false;
        }
});
function checkUrl()
{ 
        const arrayOfReports = [ "reportListing1","reportListing2","reportListing3",
                                 "reportListing4","reportListing5","reportListing6",
                                 "reportListing7","reportListing8","reportListing9",
                                 "reportListing10","reportListing11","reportListing12",
                                 "settingListing1","settingListing2","settingListing3",
                                 "settingListing4","settingListing5","settingListing6",
                                 "settingListing7","settingListing8"
                             ];
        
        const result = arrayOfReports.some(element => {
            const arrElement = document.getElementById(element);
            let idIs = arrElement.id;
            
            if (idIs.includes("report") && arrElement.classList.contains("active")) {
                $('#Reports').addClass('show');
                return true; 
            } else if (idIs.includes("setting") && arrElement.classList.contains("active")) {
                $('#settingsDrop').addClass('show');
                return true;
            } else {
                return false;
            }
        });

}
</script>





