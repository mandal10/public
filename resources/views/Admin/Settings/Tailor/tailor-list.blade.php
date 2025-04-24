@extends('layouts.main')
@section('title', 'Tailor list')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Tailor list</h1>
                            <div class="date_filter_box">
                                <h3>Filter</h3>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="fromDate"
                                        id="fromDate" placeholder="Form Date">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="toDate"
                                          id="toDate" placeholder="To Date">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <button type="button" id="sendDate" class="add_btn">Submit</button>
                            </div>
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead table_th_space">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Profile</th>
                                                    <th scope="col">Aadhar</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Mobile No.</th>
                                                    <th scope="col">Aadhar Number</th>
                                                    <th scope="col">PAN Number</th>
                                                    <th scope="col">Machine Number</th>
                                                    <th scope="col">Extra Amount </th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <table class="table_tbody">
                                            </table>
                                        </table>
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

            <button data-toggle="modal" data-target="#orderDeleteModal" id="callModal" style="display:none;"></button>
            <div class="modal" id="orderDeleteModal">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Edit Extra Amount</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <form action="{{route('edit-extra-amount')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="slugg" id="slugg" value="">
                        <div class="modal-body delete_modal_body">
                            <div class="input_box mb-0">
                                <label for=""></label>
                                <input type="number"
                                min="1"
                                step="1"
                               onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                               title="Numbers only" required name="extra_amount" id="extra_amount" value="" placeholder="Extra Amount">
                            </div>
                        </div>
                        <div class="modal-footer delete_modal_footer">
                            <button type="submit" class="Confirm_btn">Confirm</button>
                            <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>

            <button data-toggle="modal" data-target="#tailorEditModal" id="callEditModal" style="display:none;"></button>
            <div class="modal" id="tailorEditModal">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Edit Tailor Info</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <form action="{{route('edit-extra-amount')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="slugg" id="slugg" value="">
                        <div class="modal-body delete_modal_body">
                            <div class="input_box mb-0">
                                    <label for="">Upload Profile Image (Max file size : 1MB)<sup>*</sup></label>
                                    <div class="br-upload">
                                        <label class="upload-label" for="single-file">
                                            <img class="upload-label-icon"
                                                src="{{ url('/assets/images/select-icon.svg') }}" alt="Profile Image">
                                            <div class="select_img_pro">
                                                <h4>Select File</h4>
                                            </div>
                                        </label>
                                        <input onchange="preview(this)" class="upload-input" id="single-file" name="profile" type="file" aria-hidden="null" accept="image/png, image/jpeg, image/jpg"
                                            aria-label="enviar arquivo" />
                                            <img id="frame" class="img-preview" src=""/>
                                        <div class="upload-list"></div>
                                        <div id="file-name"></div>
                                        {{-- @if(isset($user) && ($user->avtar == null || $user->avtar == ''))
                                       No Image
                                        @else
                                        <img class="signed_url"  src="{{App\Services\UploadImage::getExistsSignedUrl($user->avtar)}}" style="height: 50px;width:50px;cursor:pointer;border-radius:50%;" alt="" onclick="imageEnlarge(this.src)">
                                        @endif
                                        @if ($errors->has('profile'))
                                        <p class="arror_text">{{ $errors->first('profile') }}</p>
                                       @endif --}}
                                   
                                </div>
                                <div class="input_box mb-0">
                                    <label for="">Name</label>
                                    <input type="text" placeholder="Name" required>
                                </div>
                                <div class="input_box mb-0">
                                    <label for="">Phone Number</label>
                                    <input type="text" placeholder="Phone Number" required>
                                </div>
                                <div class="input_box mb-0">
                                    <label for="">Aadhar Number</label>
                                    <input type="text" placeholder="Aadhar Number" required>
                                </div>
                                <div class="input_box mb-0">
                                    <label for="">Pan Number</label>
                                    <input type="text" placeholder="Pan Number" required>
                                </div>
                                <div class="input_box mb-0">
                                    <label for="">Machine Number</label>
                                    <input type="text" placeholder="Machine Number" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer delete_modal_footer">
                            <button type="submit" class="Confirm_btn">Confirm</button>
                            <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script type="text/javascript" charset="utf-8">
        function preview(that) {
         $("#frame").css("display", "block");
          frame.src=URL.createObjectURL(event.target.files[0]);
          $("#file-name").text(that.files[0].name);
      }
      </script>
    <script>
        var table;
       $(document).ready(function() {
            var fromDate;
            var toDate;
            $('#sendDate').on('click', function(e) {
                e.preventDefault();
                fromDate = $("#fromDate").val();
                toDate   = $("#toDate").val();
                table.draw();
            });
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
                   url: "{{ route('tailor-list') }}",
                   data: function(d) {
                        d.fromDate = fromDate;
                        d.toDate   = toDate;
                    },
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                       {
                        return meta.settings._iDisplayStart + meta.row + 1;
                       }
                   },
                   {
                       "data": "avtar"
                   },
                   {
                        "data" : 'adhaar_img'
                   },
                   {
                       "data": "name"
                   },
                   {
                       "data": "contact"
                   },
                   {
                       "data": "adhaar"
                   },
                   {
                       "data": "pan"
                   },
                   {
                        "data" : "machine_no"
                   },
                   {
                       "data": "extra_amount"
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
                            url: "{{ route('change-tailor-status') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token":  "{{ csrf_token() }}",
                                "tailorSlug": slug,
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
        <script>
           function addExtraAmount(slug,amount)
           {
                $("#slugg").val(slug);
                $("#extra_amount").val(amount);
                $("#callModal").click();
           }
           function EditModal(slug,amount)
           {
             $("#callEditModal").click();
           }
        </script>
         <script>
            function imageEnlarge(src)
            {
                $("#modalImage").attr("src",src);
                $("#openImageEnlarge").click();
            }
           </script>
@endsection
