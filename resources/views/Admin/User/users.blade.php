@extends('layouts.main')
@section('title', 'Users')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Users</h1>
                            <a href="{{route('user-add')}}" class="add_btn">+ Add User</a>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Profile</th>
                                                    <th scope="col">User Name</th>
                                                    <th scope="col">Mobile No.</th>
                                                    <th scope="col">Role</th>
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
          {{-- image enlarge --}}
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
               "searching": true, 
               "info": true,
               "stateSave": true,
               "language": {
                "searchPlaceholder": "Search user",
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: "{{ route('user') }}",
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                       {
                        return meta.settings._iDisplayStart + meta.row + 1;
                       }
                   },
                   {
                        "data" : "avtar"
                   },
                   {
                       "data": "username"
                   },
                   {
                       "data": "contact"
                   },
                   {
                       "data": "role.name"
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
        function imageEnlarge(src)
        {
            $("#modalImage").attr("src",src);
            $("#openImageEnlarge").click();
        }
       </script>
   <script>
    function changeStatus(slug)
       {
                toastr.options = {
                                    "timeOut": "1000" 
                                };
                    $.ajax({
                        url: "{{ route('change-user-status') }}",
                        method: "get",
                        dataType: "json",
                        data: {
                            "_token":  "{{ csrf_token() }}",
                            "userSlug": slug,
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
