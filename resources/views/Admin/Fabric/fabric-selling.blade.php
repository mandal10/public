@extends('layouts.main')
@section('title', 'Fabric Selling')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Fabric Selling</h1>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    {{-- <th scope="col">Profile Image</th> --}}
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Customer Phone</th>
                                                    <th scope="col">Total Item</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">Salesman Name</th>
                                                    <th scope="col">Payment Status</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody"></tbody>
                                            {{-- <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                        </div>
                                                    </td>
                                                    <td>Piyush Singh</td>
                                                    <td>2</td>
                                                    <td>₹5000</td>
                                                    <td>Praveen</td>
                                                    <td>
                                                        <p class="panding_status">Pending</p>
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('fabric-selling-view') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                        </div>
                                                    </td>
                                                    <td>Manish Sharma</td>
                                                    <td>2</td>
                                                    <td>₹5000</td>
                                                    <td>Praveen</td>
                                                    <td>
                                                        <p class="panding_status">Pending</p>
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('fabric-selling-view') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                        </div>
                                                    </td>
                                                    <td>Piyush Singh</td>
                                                    <td>2</td>
                                                    <td>₹5000</td>
                                                    <td>Praveen</td>
                                                    <td>
                                                        <p class="paid_status">Paid</p>
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('fabric-selling-view') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                        </div>
                                                    </td>
                                                    <td>Piyush Singh</td>
                                                    <td>2</td>
                                                    <td>₹5000</td>
                                                    <td>Praveen</td>
                                                    <td>
                                                        <p class="paid_status">Paid</p>
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('fabric-selling-view') }}">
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
    <script>
        var table;
       $(document).ready(function() {
           table = new $('.data-table').DataTable({
               "processing": true,
               "serverSide": true,
               "ordering": false,
               "bLengthChange": true,
               "searching": false, 
               "stateSave": true,
               "info": true,
               "language": {
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: "{{ route('fabric-selling') }}",
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                      {
                       return meta.settings._iDisplayStart + meta.row + 1;
                      }
                   },
                   {
                       "data": "customer_name"
                   },
                   {
                       "data": "contact"
                   },
                   {
                       "data": "total_item"
                   },
                   {
                       "data": "total_amount"
                   },
                   {
                       "data": "added_by"
                   },
                   {
                       "data": "payment_status"
                   },
                   {
                       "data": "action",
                   },
               ]
           });
       });
   </script>
@endsection
