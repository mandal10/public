@extends('layouts.main')
@section('title', 'Pattern Cutter Report')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box" style="align-items: baseline;">
                            <div class="pattern_cutter_heading_box">
                                <h1>Pattern Cutter Report</h1>
                                <ul class="nav nav-tabs running_Order_tab_box " role="tablist">
                                    <li class="nav-item mr-3">
                                        {{-- <a class="nav-link active" data-toggle="tab" href="#CompleteTab" id="complete_tab" role="tab">
                                            Complete</a> --}}
                                            <a class="nav-link active" style="cursor: pointer;" onclick="renderPartialView(this)" id="complete_tab" role="tab">
                                                Complete</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" style="cursor: pointer;"  onclick="renderPartialView(this)" id="pending_tab"  role="tab">Pending</a>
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
                                <button title="Reset Filter" type="button" class="add_btn" onclick="resetFilter(event)" style="background-color: #e11b1b !important;">Reset</button>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane active table_main_section" id="CompleteTab" role="tabpanel">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('Admin.Reports.partialScript')  
 
<script>
    $(document).ready(function(){
       let element =  document.getElementById("complete_tab");
       renderPartialView(element);
    })
    function renderPartialView(that)
       {
                toastr.options = {
                                    "timeOut": "1000" 
                                };
                    $.ajax({
                        url: "{{ route('render-partial-view') }}",
                        method: "get",
                        dataType: "json",
                        data: {
                            "_token":  "{{ csrf_token() }}",
                            "id"    : that.id,
                        },
                        success: function(response) {
                            if(response.status && response.id == "pending_tab")
                            {
                                $('#CompleteTab').html('');
                                $('#complete_tab').removeClass('active');
                                $('#pending_tab').addClass('active');
                                $('#CompleteTab').html(response.table_view);
                            }else if(response.status && response.id == "complete_tab")
                            {
                                $('#CompleteTab').html('');
                                $('#complete_tab').addClass('active');
                                $('#pending_tab').removeClass('active');
                                $('#CompleteTab').html(response.table_view);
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
