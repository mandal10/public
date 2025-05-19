@extends('layouts.main')
@section('title', 'Inventory')

@section('main-content')

    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <h1>Inventory</h1>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">MF ID</th>
                                                    <th scope="col">Fabric ID</th>
                                                    <th scope="col">Quantity</th>
                                                    <th scope="col">Created at</th>
                                                    <th scope="col">Vendor Name</th>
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
                "stateSave": true,
                "searching": true, 
                "info": true,
                "language": {
                    "searchPlaceholder": "Search",
                    "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
                },
                ajax: {
                    url: "{{ route('inventory') }}",
                },
                "columns": [{
                        "data": "id",
                        "render":function(data, type, row, meta)
                       {
                        return meta.settings._iDisplayStart + meta.row + 1;
                       }
                    },
                    {
                        "data": "mfid"
                    },
                    {
                        "data": "article_no"
                    },
                    {
                        "data": "qty"
                    },
                    {
                        "data": "created_at"
                    },
                    {
                        "data": "vendor.company_name"
                    },
                    {
                        "data": "status"
                    },
                    {
                        "data": "action"
                    },
                ]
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
                            url: "{{ route('change-inventory-status') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token":  "{{ csrf_token() }}",
                                "inventorySlug": slug,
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
                            error: function(xhr, request, status, errorresponse) {
                                toastr.error(xhr.responseText || "Something went wrong");
                            }
                        });
            }
    </script>
    <script>
        function deleteInventory(slug){
            $.ajax({
                url : "{{route('delete-inventory')}}",
                dataType : "json",
                method : "get",
                data : {
                    "_token" :  "{{csrf_token()}}",
                    "inventorySlug" : slug,
                },
                success : function(response){

                },
                error : function(xhr,request,status,errorresponse)
                {
                    toastr.error(xhr.responseText || "Something went wrong!!");
                }
            })
        }
    </script>
    @endsection
