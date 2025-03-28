@extends('layouts.main')
@section('title', 'Credit Outstanding')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('billing-report') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Credit Outstanding</h1>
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
                            </div>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">#S.NO.</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Customer Id</th>
                                                    <th scope="col">Phone Number</th>
                                                    <th scope="col">Total Due Amount</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">

                                            </tbody>
                                            {{-- <tbody class="table_tbody">
                                                <tr>
                                                    <td>Piyush Singh</td>
                                                    <td>piyu_0001</td>
                                                    <td>₹7000</td>
                                                    <td>9501736242</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('credit-outstanding-details') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Piyush Singh</td>
                                                    <td>piyu_0001</td>
                                                    <td>₹7000</td>
                                                    <td>9501736242</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('credit-outstanding-details') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Piyush Singh</td>
                                                    <td>piyu_0001</td>
                                                    <td>₹7000</td>
                                                    <td>9501736242</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('credit-outstanding-details') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody> --}}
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
        table = new $('.data-table').DataTable({
               "processing": true,
               "serverSide": true,
               "ordering": false,
               "stateSave": true,
               "bLengthChange": true,
               "searching": false, 
               "info": true,
               "language": {
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: "{{route('credit-outstanding')}}",
                   data: function(d) {
                        d.fromDate = fromDate;
                        d.toDate   = toDate;
                    },
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                      {
                       return meta.settings._iDisplayStart + meta.row + 1;
                      }
                   },
                   {
                       "data": "name"
                   },
                   {
                       "data": "customer_id"
                   },
                   {
                       "data": "contact"
                   },
                   {
                       "data": "due_amount"
                   },
                   {
                       "data" : "action"
                   }
                  
               ],  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    title: 'Billing Report',
                    filename: 'Billing'
                }, {
                    extend: 'excel',
                    title: 'Billing Report',
                    filename: 'Billing'
                }, {
                    extend: 'csv',
                    filename: 'Billing'
                }],
           });
        });
   </script>
@endsection
