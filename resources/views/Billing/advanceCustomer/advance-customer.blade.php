@extends('layouts.main')
@section('title', 'Advance customer')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Advance customer</h1>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">S.No.</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Customer M. No.</th>
                                                    <th scope="col">Salesman Name</th>
                                                    <th scope="col">Delivery Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">

                                            </tbody>
                                            {{-- <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            Piyush Singh
                                                        </div>
                                                    </td>
                                                    <td>
                                                       <a class="user_link" href="{{route('advance-customer-details')}}"> piyu_0001</a>
                                                    </td>
                                                    <td>+91-9858585896</td>
                                                    <td>Praveen</td>
                                                    <td>15/10/2024</td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                                Manish Sharma
                                                        </div>
                                                    </td>
                                                    <td>mani_001</td>
                                                    <td>+91-9858585896</td>
                                                    <td>Praveen</td>
                                                    <td>15/10/2024</td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                                Shubham
                                                        </div>
                                                    </td>
                                                    <td>Shub_001</td>
                                                    <td>+91-9858585896</td>
                                                    <td>Praveen</td>
                                                    <td>15/10/2024</td>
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
                   url: "{{ route('advance-customer') }}",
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
                       "data": "customer_id"
                   },
                   {
                       "data": "customer_contact"
                   },
                   {
                       "data": "salesman_name"
                   },
                   {
                       "data": "delivery_date"
                   }
               ]
           });
       });
   </script>
@endsection
