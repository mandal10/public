@extends('layouts.main')
@section('title', 'Enquiry')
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
                            <h1>Enquiry</h1>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead table_th_space">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">User Id</th>
                                                    <th scope="col">User Name</th>
                                                    <th scope="col">User Role</th>
                                                    <th scope="col">Created Date</th>
                                                    <th scope="col">Enquiry Status</th>
                                                    <th scope="col">Voice Note</th>
                                                    <th scope="col" style="width: 193px;min-width: 193px;">Enquiry Image</th>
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
        function imageEnlarge(src)
        {
            $("#modalImage").attr("src",src);
            $("#openImageEnlarge").click();
        }
       </script>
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
                   url: "{{ route('enquiry') }}",
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                      {
                       return meta.settings._iDisplayStart + meta.row + 1;
                      }
                   },
                   {
                       "data": "user_id",
                       "name" : "user_id",
                   },
                   {
                       "data": "user_name",
                       "name" : "getUser.name",
                   },
                   {
                       "data": "user_role",
                       "name" : "getUser.username",
                   },
                   {
                       "data": "created_at"
                   },
                   {
                       "data": "status",
                       "name" : "status",
                   },
                   {
                       "data": "enq_audio"
                   },
                   {
                       "data": "enq_photo",
                   },
                   
               ]
           });
       });
   </script>
    <script>
        function playAudio(id,that)
        {
            let track  = 'track';
            let playId = track + id;
            if(that.className == "play")
            {
                var audioPlayer =  document.getElementById(playId);
                audioPlayer.play();
                that.classList.remove('play');
                that.classList.add('pause');
                setTimeout((audioPlayer) => {
                    stopNoteAfterHearing(that)
                }, audioPlayer.duration * 1000);
                
            }else if(that.className == "pause")
            {
                var audioPlayer =  document.getElementById(playId);
                audioPlayer.pause();
                that.classList.remove('pause');
                that.classList.add('play');
            }else{
                return false;
            }
        }
        function stopNoteAfterHearing(that)
        {   
                that.classList.remove('pause');
                that.classList.add('play');
        }
    </script>
    <script>
        function changeStatus(slug)
        {
                    toastr.options = {
                                        "timeOut": "1000" 
                                    };
                        $.ajax({
                            url: "{{ route('change-enquiry-status') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token":  "{{ csrf_token() }}",
                                "enquirySlug": slug,
                            },
                            success: function(response) {
                                if(response.status)
                                {
                                    table.draw();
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
