@extends('layouts.main')
@section('title', 'Garment')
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
                            <h1>Garment</h1>
                            <a href="{{ route('garment-add') }}" class="add_btn">
                                + Add Garment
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
                                                    <th scope="col">Garment Name</th>
                                                    <th scope="col">Body Type</th>
                                                    <th scope="col">Stitching Price</th>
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
                   url: "{{ route('garment') }}",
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
                        "data" : "body_type"
                   },
                   {
                       "data": "customer_stiching_price"
                   },
                   {
                       "data": "status"
                       
                   },
                   {
                       "data": "action"
                   },
               ],
           });
       });
   </script>
   <script>
    function changeStatus(slug)
       {
                toastr.options = {
                                    "timeOut": "1000" 
                                };
                    $.ajax({
                        url: "{{ route('change-garment-status') }}",
                        method: "get",
                        dataType: "json",
                        data: {
                            "_token":  "{{ csrf_token() }}",
                            "itemSlug": slug,
                        },
                        success: function(response) {
                            if(response.status)
                            {
                                table.draw(false);
                                toastr.success(response.success);
                            }else{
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
