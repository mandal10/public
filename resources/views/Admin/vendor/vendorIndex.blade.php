@extends('layouts.main')
@section('title', 'Vendor')

@section('main-content')

    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <h1>Vendor</h1>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Company Name</th>
                                                    <th scope="col">GST No.</th>
                                                    <th class="th_Address" scope="col">Address</th>
                                                    <th scope="col">Created at</th>
                                                    <th scope="col">Status</th>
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
                    "searchPlaceholder": "Search company",
                    "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
                },
                ajax: {
                    url: "{{ route('vendor') }}",
                },
                "columns": [{
                        "data": "id",
                        "render":function(data, type, row, meta)
                       {
                        return meta.settings._iDisplayStart + meta.row + 1;
                       }
                    },
                    {
                        "data": "company_name"
                    },
                    {
                        "data": "gstin"
                    },
                    {
                        "data": "address"
                    },
                    {
                        "data": "created_at"
                        
                    },
                    {
                        "data": "status"
                    },
                ],
            });
        });
    </script>
    <script>
    function changeStatus(slug)
    {
           $.ajax({
               url: "{{ route('change-vendor-status') }}",
               method: "get",
               dataType: "json",
               data: {
                   "_token":  "{{ csrf_token() }}",
                   "vendorSlug": slug,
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
