@extends('layouts.main')
@section('title', 'Enquiry')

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
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">User Id</th>
                                                    <th scope="col">User Name</th>
                                                    <th scope="col">User Role</th>
                                                    <th scope="col">Created Date</th>
                                                    <th scope="col">Enquiry Status</th>
                                                    <th scope="col">Enquiry Image</th>
                                                    <th scope="col">Voice Note</th>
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
                                                        </div>
                                                    </td>
                                                    <td>Avneesh</td>
                                                    <td>2</td>
                                                    <td>20/10/2024</td>
                                                    <td>
                                                        <p class="panding_status">Pending</p>
                                                    </td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <audio id="track">
                                                                <source src="https://cldup.com/qR72ozoaiQ.mp3"
                                                                    type="audio/mpeg" />
                                                            </audio>
                                                            <div id="player-container">
                                                                <div id="play-pause" class="play">Play</div>
                                                            </div>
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
                                                    <td>Avneesh</td>
                                                    <td>2</td>
                                                    <td>20/10/2024</td>
                                                    <td>
                                                        <p class="panding_status">Pending</p>
                                                    </td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <audio id="track">
                                                                <source src="https://cldup.com/qR72ozoaiQ.mp3"
                                                                    type="audio/mpeg" />
                                                            </audio>
                                                            <div id="player-container">
                                                                <div id="play-pause" class="play">Play</div>
                                                            </div>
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
                                                    <td>Avneesh</td>
                                                    <td>2</td>
                                                    <td>20/10/2024</td>
                                                    <td>
                                                        <p class="paid_status">Paid</p>
                                                    </td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <audio id="track">
                                                                <source src="https://cldup.com/qR72ozoaiQ.mp3"
                                                                    type="audio/mpeg" />
                                                            </audio>
                                                            <div id="player-container">
                                                                <div id="play-pause" class="play">Play</div>
                                                            </div>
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
                       "data": "user_id"
                   },
                   {
                       "data": "user_name"
                   },
                   {
                       "data": "user_role"
                   },
                   {
                       "data": "created_at"
                   },
                   {
                       "data": "status"
                   },
                   {
                       "data": "enq_photo",
                   },
                   {
                       "data": "enq_audio"
                   }
               ]
           });
       });
   </script>

    <script>
        var track = document.getElementById('track');
        var controlBtn = document.getElementById('play-pause');

        function playPause() {
            if (track.paused) {
                track.play();
                controlBtn.className = "pause";
            } else {
                track.pause();
                controlBtn.className = "play";
            }
        }
        controlBtn.addEventListener("click", playPause);
        track.addEventListener("ended", function() {
            controlBtn.className = "play";
        });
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
