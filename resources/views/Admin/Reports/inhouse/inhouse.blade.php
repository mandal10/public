@extends('layouts.main')
@section('title', 'Inhouse Report')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box" style="align-items: baseline;">
                            <div class="pattern_cutter_heading_box">
                                <h1>Inhouse Report</h1>
                                <ul class="nav nav-tabs running_Order_tab_box" role="tablist">
                                    <li class="nav-item">
                                        {{-- <a class="nav-link active"  onclick="renderPartialView(this)" data-toggle="tab" href="#Non-ExpiryTab" role="tab">
                                            Non-Expiry Delivery</a> --}}
                                            <a class="nav-link active" style="cursor: pointer;"  onclick="renderPartialView(this)" id="non_expiry"  role="tab">
                                                Non-Expiry Delivery</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a class="nav-link" style="cursor: pointer;" onclick="renderPartialView(this)" id="expiry" role="tab">Expiry
                                            Delivery</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="date_filter_box">
                                <h3>Filter</h3>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="fromDate"
                                            id="fromDate" placeholder="From Date" required>
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="toDate"
                                            id="toDate" placeholder="To Date" required>
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter-buttons">
                                    <button type="button" id="sendDate" class="add_btn">Submit</button>
                                <button title="Reset Filter" type="button" class="add_btn" onclick="resetFilter(event)" style="background-color: #e11b1b !important;margin-right:2px;">Reset</button>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane active table_main_section" id="Non-ExpiryTab" role="tabpanel">
                            </div>
                            {{-- <div class="tab-pane table_main_section" id="ExpiryTab" role="tabpanel">
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('Admin.Reports.partialScript')  
    <script>
        $(document).ready(function(){
           let element =  document.getElementById("non_expiry");
           renderPartialView(element);
        })
        function renderPartialView(that)
           {
                    toastr.options = {
                                        "timeOut": "1000" 
                                    };
                        $.ajax({
                            url: "{{ route('render-inhouse-partial-view') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token":  "{{ csrf_token() }}",
                                "id"    : that.id,
                            },
                            success: function(response) {
                                if(response.status && response.id == "expiry")
                                {
                                    $('#Non-ExpiryTab').html('');
                                    $('#non_expiry').removeClass('active');
                                    $('#expiry').addClass('active');
                                    $('#Non-ExpiryTab').html(response.table_view);
                                }else if(response.status && response.id == "non_expiry")
                                {
                                    $('#Non-ExpiryTab').html('');
                                    $('#non_expiry').addClass('active');
                                    $('#expiry').removeClass('active');
                                    $('#Non-ExpiryTab').html(response.table_view);
                                }
                                else{
                                    toastr.error(response.error || "Something went wrong");
                                }
                            },
                            error: function(xhr, request, status, errorsponse) {
                                toastr.error(xhr.responseText);
                            }
                        });
            }
    </script>
@endsection
