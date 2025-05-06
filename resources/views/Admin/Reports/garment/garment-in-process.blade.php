@extends('layouts.main')
@section('title', 'Garment In Process')


<style>
    @media (max-width: 600px) {
        .table_main_section {
        margin-top: 0px !important;
    }
    }
</style>
@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Garment In Process Report</h1>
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
                                <div class="filter-buttons">
                                    <button type="button" id="sendDate" class="add_btn">Submit</button>
                                    <button title="Reset Filter" type="button" class="add_btn" onclick="resetFilter(event)" style="background-color: #e11b1b !important;">Reset</button>
                                </div>
                            </div>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12 set_mg">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col" style="cursor: pointer;" >Delivery Date <img src="{{ asset('assets/images/up-down.png') }}" alt="Sort Icon" style="width:10px; height:auto;margin-left:2px;"></th>
                                                    <th scope="col" style="cursor: pointer;" >Customer ID <img src="{{ asset('assets/images/up-down.png') }}" alt="Sort Icon" style="width:10px; height:auto;margin-left:2px;"></th>
                                                    <th scope="col" style="cursor: pointer;" >Order No. <img src="{{ asset('assets/images/up-down.png') }}" alt="Sort Icon" style="width:10px; height:auto;margin-left:2px;"></th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col" style="cursor: pointer;" >Garment Name <img src="{{ asset('assets/images/up-down.png') }}" alt="Sort Icon" style="width:10px; height:auto;margin-left:2px;"></th>
                                                    <th scope="col">Current Position</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('Admin.Reports.partialScript')   
    
   <script>
    var table;
    $(document).ready(function() {
        var fromDate;
        var toDate;

        $('#sendDate').on('click', function(e) {
            e.preventDefault();
            fromDate = $("#fromDate").val();
            toDate   = $("#toDate").val();
            table.draw();
        });

        table = $('.data-table').DataTable({
            processing: true,
            serverSide: true,
            ordering: true, // Enable ordering globally
            stateSave: true,
            bLengthChange: true,
            searching: true,
            info: true,
            language: {
                "searchPlaceholder": "Search",
                processing: '<i class="fa fa-spinner" aria-hidden="true"></i>',
            },
            ajax: {
                url: "{{route('garments-in-process')}}",
                data: function(d) {
                    d.fromDate = fromDate;
                    d.toDate   = toDate;
                },
            },
            columns: [
                {
                    data: "id",
                    orderable: true, // sorting enabled
                    render: function(data, type, row, meta) {
                        return meta.settings._iDisplayStart + meta.row + 1;
                    }
                },
                {
                    data: "delivery_date",
                    name : "item.delivery_date",
                    orderable: true 
                },
                {
                    data: "customerId",
                    name : "ordersdetail.getCustomer.customer_id",
                    orderable: true 
                },
                {
                    data: "order_no",
                    name : "ordersdetail.order_no",
                    orderable: true
                },
                {
                    data: "customer_name",
                    name : "ordersdetail.getCustomer.name",
                    orderable: false
                },
                {
                    data: "garment_name",
                    name : "item.getGarments.name",
                    orderable:true
                },
                {
                    data: "current_status",
                    orderable: false
                }
            ],
            dom: 'lBfrtip',
            buttons: [
                {
                    extend: 'pdf',
                    title: function() {
                        if(fromDate && toDate)
                        {
                            return 'Garment In Process For Date Of Delivery From ' + (fromDate.split("-").reverse().join("-") || '____') + ' To ' + (toDate.split("-").reverse().join("-") || '____');
                        }
                        else{
                            return 'Garment In Process Report For All Date of Delivery';
                        }
                    },
                    filename: 'Garment_In_Process_Report'
                },
                {
                    extend: 'excel',
                    title: function() {
                        if(fromDate && toDate)
                        {
                            return 'Garment In Process For Date Of Delivery From ' + (fromDate.split("-").reverse().join("-") || '____') + ' To ' + (toDate.split("-").reverse().join("-") || '____');
                        }
                        else{
                            return 'Garment In Process Report For All Date of Delivery';
                        }
                    },
                    filename: 'Garment_In_Process_Report'
                },
                {
                    extend: 'csv',
                    title: function() {
                        if(fromDate && toDate)
                        {
                            return 'Garment In Process For Date Of Delivery From ' + (fromDate.split("-").reverse().join("-") || '____') + ' To ' + (toDate.split("-").reverse().join("-") || '____');
                        }
                        else{
                            return 'Garment In Process Report For All Date of Delivery';
                        }
                    },
                    filename: 'Garment_In_Process_Report'
                }
            ]
        });
    });
</script>

@endsection
