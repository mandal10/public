@extends('layouts.main')
@section('title', 'Delayed Order')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Delayed Order</h1>
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Salesmen Name</th>
                                                    <th scope="col">Order Status</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">

                                            </tbody>
                                            {{-- <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>#0002</td>
                                                    <td>Piyu_0001</td>
                                                    <td>Piyush Singh</td>
                                                    <td>Avneesh Kumar</td>
                                                    <td>Fabric Cutter</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('delayed-order-view') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>#0003</td>
                                                    <td>Piyu_0001</td>
                                                    <td>Piyush Singh</td>
                                                    <td>Avneesh Kumar</td>
                                                    <td>Fabric Cutter</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('delayed-order-view') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>#0004</td>
                                                    <td>Piyu_0001</td>
                                                    <td>Piyush Singh</td>
                                                    <td>Avneesh Kumar</td>
                                                    <td>Fabric Cutter</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('delayed-order-view') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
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
           table = new $('.data-table').DataTable({
               "processing": true,
               "serverSide": true,
               "ordering": false,
               "bLengthChange": true,
               "stateSave": true,
               "searching": false, 
               "info": true,
               "language": {
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: "{{ route('delayed-order') }}",
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                      {
                       return meta.settings._iDisplayStart + meta.row + 1;
                      }
                   },
                   {
                       "data": "order_no"
                   },
                   {
                       "data": "customer_id"
                   },
                   {
                       "data": "customer_name"
                   },
                   {
                       "data": "salesman_name"
                   },
                   {
                       "data": "status"
                   },
                   {
                       "data": "action"
                   },
               ],  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    title: 'Delayed Order Report',
                    filename: 'Delayed Order Report'
                }, {
                    extend: 'excel',
                    title: 'Delayed Order Report',
                    filename: 'Delayed Order Report'
                }, {
                    extend: 'csv',
                    filename: 'Delayed Order Report'
                }],
           });
       });
   </script>
@endsection
