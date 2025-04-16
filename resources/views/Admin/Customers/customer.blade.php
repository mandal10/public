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
                                   
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button id="openImageEnlarge" data-toggle="modal" data-target="#imageModal" class="d-none"></button>
        <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg popup_img">
                <img id="modalImage"  src="" style="max-width: 100%; max-height: 80vh;">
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
               "searching": true, 
               "info": true,
               "language": {
                   "searchPlaceholder": "Search customer",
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
                                return '<div class="td_Customer_image"><img src="'+data+'" onclick="imageEnlarge(this.src)" style="cursor: pointer" alt="image"></div>';
                            }else{
                                return '<div class="td_Customer_image"><img src="{{ asset('/assets/images/profile.jpg') }}" onclick="imageEnlarge(this.src)" style="cursor: pointer"  alt="Customer Image"></div>';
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
    <script>
        function imageEnlarge(src)
        {
            $("#modalImage").attr("src",src);
            $("#openImageEnlarge").click();
        }
       </script>
@endsection
