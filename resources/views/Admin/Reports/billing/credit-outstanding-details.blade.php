@extends('layouts.main')
@section('title', 'Credit Outstanding - Details')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ isset($backUrl) ? $backUrl : "#"}}" class="back_arrow">
                            <img src="{{url('/assets/images/back-arrow1.png')}}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Credit Outstanding - Details</h1>

                            <div class="">
                                <div class="heading_box" style="align-items: baseline;">
                                    <ul class="nav nav-tabs running_Order_tab_box mt-4" role="tablist">
                                        <li class="nav-item mr-3" style="cursor: pointer">
                                            {{-- <a class="nav-link active" data-toggle="tab" href="#CompleteTab" id="complete_tab" role="tab">
                                                Complete</a> --}}
                                                <a class="nav-link active" onclick="renderPartialView(this)" id="complete_tab" role="tab">
                                                    Order Detail</a>
                                        </li>
                                        <li class="nav-item" style="cursor: pointer">
                                            <a class="nav-link"  onclick="renderPartialView(this)" id="pending_tab"  role="tab">Fabric Order Detail</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="date_filter_box">
                                <h3>Filter</h3>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="fromDate"
                                        id="fromDate" placeholder="Form Date">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="toDate"
                                          id="toDate" placeholder="To Date">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <button type="button" id="sendDate" class="add_btn">Submit</button>
                                <button title="Reset Filter" type="button" class="add_btn" onclick="resetFilter(event)"
                                style="background-color: #e11b1b !important">Reset</button>
                            </div>

                        </div>

                        <div class="table_main_section">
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
                        url: "{{ route('render-credit-outstanding-partail-views') }}",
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
