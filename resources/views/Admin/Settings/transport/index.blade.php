@extends('layouts.main')
@section('title', 'Measurement Time Details')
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
                            <h1>Transport</h1>
                            <a href="{{route('add-transport')}}" class="add_btn">
                                +  Add Transport
                            </a>
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Email</th>
                                                    <th scope="col">Contact</th>
                                                    <th scope="col">Address</th>
                                                    <th scope="col">Status</th>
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
    </section>
    <script>
        var table;
       $(document).ready(function() {
           table = new $('.data-table').DataTable({
               "processing": true,
               "serverSide": true,
               "ordering": false,
               "bLengthChange": true,
               "searching": true, 
               "stateSave": true,
               "info": true,
               "language": {
                "searchPlaceholder": "Search",
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: "{{ route('transport') }}",
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                       {
                        return meta.settings._iDisplayStart + meta.row + 1;
                       }
                   },
                   {
                       "data" : "name"
                   },
                   {
                       "data": "email",
                   },
                   {
                       "data": "contact"
                   },
                   {
                       "data": "address"
                   },
                   {
                       "data": "status"
                   },
                   {
                       "data": "action"
                   }
               ],
           });
       });
   </script>
      <script>
        function changeStatus(slug)
        {
               $.ajax({
                   url: "{{ route('change-transport-status') }}",
                   method: "get",
                   dataType: "json",
                   data: {
                       "_token":  "{{ csrf_token() }}",
                       "transportSlug": slug,
                   },
                   success: function(response) {
                    table.draw(false);
                    toastr.options = {
                        "timeOut": "1000" 
                    };
                    toastr.success(response.success);
                   },
                   error: function(xhr, request, status, erroresponse) {
                       toastr.error(xhr.responseText);
                   }
               });
        }
           </script>
@endsection
