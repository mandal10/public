@extends('layouts.main')
@section('title', 'Customers')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <h1>Customers</h1>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Profile Image</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Customer M. No.</th>
                                                    <th scope="col">Created at</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                            </tbody>
                                            {{-- <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>
                                                        <div class="td_Customer_image">
                                                            <img src="{{ url('/assets/images/profile.jpg') }}"
                                                                alt="Customer Image">
                                                        </div>
                                                    </td>
                                                    <td>Piyush Singh</td>
                                                    <td>piyu_0001</td>
                                                    <td>+91-9858585896</td>
                                                    <td>15/10/2024</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('customer-all-order') }}"> <img
                                                                    src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                            <a href="{{ route('customer-profile') }}"> <img
                                                                    src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>
                                                        <div class="td_Customer_image">
                                                            <img src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Customer Image">
                                                        </div>
                                                    </td>
                                                    <td>Manish Sharma</td>
                                                    <td>mani_0001</td>
                                                    <td>+91-9858585896</td>
                                                    <td>15/10/2024</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('customer-all-order') }}"> <img
                                                                    src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                            <a href="{{ route('customer-profile') }}"> <img
                                                                    src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>
                                                        <div class="td_Customer_image">
                                                            <img src="{{ url('/assets/images/profile1.jpg') }}"
                                                                alt="Customer Image">
                                                        </div>
                                                    </td>
                                                    <td>Shubham</td>
                                                    <td>shub_0001</td>
                                                    <td>+91-9858585896</td>
                                                    <td>15/10/2024</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('customer-all-order') }}"> <img
                                                                    src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                            <a href="{{ route('customer-profile') }}"> <img
                                                                    src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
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
               "stateSave": true,
               "searching": false, 
               "info": true,
               "language": {
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: "{{ route('customer') }}",
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                       {
                        return meta.settings._iDisplayStart + meta.row + 1;
                       }
                   },
                   {
                        "data": "avtar",
                        "render": function(data, type, row, meta) {
                            if(data){
                                return '<div class="td_Customer_image"><img src="'+data+'" alt="image"></div>';
                            }else{
                                return '<div class="td_Customer_image"><img src="{{ asset('/assets/images/profile.jpg') }}" alt="Customer Image"></div>';
                            }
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
                       "data": "created_at"
                   },
                   {
                       "data": "action"
                   },
               ]
           });
       });
   </script>
@endsection
