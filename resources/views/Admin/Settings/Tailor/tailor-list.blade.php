@extends('layouts.main')
@section('title', 'Tailor list')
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
                                <div class="filter-buttons">
                                    <button type="button" id="sendDate" class="add_btn">Submit</button>
                                <button title="Reset Filter" type="button" class="add_btn" onclick="resetFilter(event)" style="background-color: #e11b1b !important;">Reset</button>
                                </div>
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
                            <button type="button" id="extra_amount_modal" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        {{-- <form action="{{route('edit-extra-amount')}}" method="POST" enctype="multipart/form-data">
                            @csrf --}}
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
                            <p class="arror_text" id="arror_text"></p>
                        </div>
                        <div class="modal-footer delete_modal_footer">
                            <button type="submit" onclick="submitExtraAmount()" class="Confirm_btn">Confirm</button>
                            <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
                        </div>
                    {{-- </form> --}}
                    </div>
                </div>
            </div>

            <button data-toggle="modal" data-target="#tailorEditModal" id="callEditModal" style="display:none;"></button>
            <div class="modal" id="tailorEditModal">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Edit Tailor Info</h4>
                            <button type="button" id="edit_modall" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <form id="edit_tailor_modal" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="slugg" id="slugg" value="">
                            <div class="modal-body delete_modal_body">
                                    <div class="new_div">
                                        <div class="input_box mb-0">
                                            <label for="">Profile<sup>*</sup></label>
                                            <div class="br-upload">
                                                <label class="upload-label" for="single-file">
                                                    <img class="upload-label-icon"
                                                        src="{{ url('/assets/images/select-icon.svg') }}" alt="Profile Image">
                                                    <div class="select_img_pro">
                                                        <h4>Select File</h4>
                                                    </div>
                                                </label>
                                                <input onchange="preview(this)" class="upload-input_profile" id="single-file" name="profile" type="file" aria-hidden="null" accept="image/png, image/jpeg, image/jpg"
                                                    aria-label="enviar arquivo" />
                                                    <img id="frame" class="img-preview" src=""/>
                                                <div class="upload-list">
                                                 <img class="signed_url" id="profile_img"  src="" style="height: 50px;width:50px;cursor:pointer;border-radius:50%;" alt="" >
                                                </div>
                                                
                                            </div>
                                        </div>
                                        <div class="input_box mb-0">
                                             <label for="">Aadhar<sup>*</sup></label>
                                            <div class="br-upload">
                                                <label class="upload-label" for="aadhar_profile">
                                                    <img class="upload-label-icon"
                                                        src="{{ url('/assets/images/select-icon.svg') }}" alt="Profile Image">
                                                    <div class="select_img_pro">
                                                        <h4>Select File</h4>
                                                    </div>
                                                </label>
                                                <input onchange="previewAadhar(this)" class="upload-input" id="aadhar_profile" name="aadhar_profile" type="file" aria-hidden="null" accept="image/png, image/jpeg, image/jpg"
                                                    aria-label="enviar arquivo" />
                                                    <img id="frame_aadhar" class="img-preview" src=""/>
                                                    <div class="upload-list">
                                                        <img class="signed_url" id="aadh_img"  src="" style="height: 50px;width:50px;cursor:pointer;border-radius:50%;" alt="" >
                                                       </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="input_box mb-0">
                                        <label for="">Name</label>
                                        <input type="text" placeholder="Name" id="name" name="name" required>
                                    </div>

                                    <div class="input_box mb-0">
                                        <label for="">Phone Number</label>
                                        <input type="tel" maxlength="10" 
                                        pattern="\d{10}" 
                                        title="Ten numbers"
                                        autocomplete="off" placeholder="Phone Number" name="phone" id="phone" required>
                                    </div>

                                    <div class="input_box mb-0">
                                        <label for="">Aadhar Number</label>
                                        <input type="text"  pattern="\d{12}" 
                                        title="Twelve numbers"
                                        autocomplete="off" placeholder="Aadhar Number" name="a_number" id="a_number" required>
                                    </div>

                                    <div class="input_box mb-0">
                                        <label for="">Pan Number</label>
                                        <input type="text" placeholder="Pan Number" name="p_number" id="p_number" required>
                                    </div>
                                    <input type="text" name="edit_slug" id="edit_slug" value="" style="display: none;">

                                    <div class="input_box mb-0">
                                        <label for="">Machine Number</label>
                                        <input type="text" placeholder="Machine Number" name="mac_num" id="mac_num" required>
                                    </div>

                            </div>

                            <div class="modal-footer delete_modal_footer">
                                <button type="submit" class="Confirm_btn tailor_form_submit" style="display: flex;">Update    
                                    <div class="spinner-border" id="loader" style="display: none;" role="status">
                                    <span class="sr-only">Loading...</span>
                                  </div></button>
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
          function previewAadhar(that) {
         $("#frame_aadhar").css("display", "block");
         frame_aadhar.src=URL.createObjectURL(event.target.files[0]);
        //  $("#frame_aadhar").attr('src',URL.createObjectURL(event.target.files[0]));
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
               "searching": true, 
               "info": true,
               "language": {
                "searchPlaceholder": "Search",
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
                    $.ajax({
                            url: "{{ route('get-tailor-info') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token":  "{{ csrf_token() }}",
                                "tailorSlug": slug,
                            },
                            success: function(response) {
                                if(response.status)
                                {   const url =  "https://plvofc.s3.ap-south-1.amazonaws.com/";
                                    $("#profile_img").attr("src",url+response.data.avtar);
                                    $("#aadh_img").attr("src",url+response.data.adhaar_img);
                                    $("#name").val(response.data.name);
                                    $("#phone").val(response.data.contact);
                                    $("#a_number").val(response.data.adhaar);
                                    $("#p_number").val(response.data.pan);
                                    $("#mac_num").val(response.data.machine_no);
                                    $("#edit_slug").val(response.data.slug);
                                    resetEditModalForm();
                                    $("#callEditModal").click();
                                    // $("#edit_tailor_modal").reload();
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
            function imageEnlarge(src)
            {
                $("#modalImage").attr("src",src);
                $("#openImageEnlarge").click();
            }
           </script>
                <script>
                    $(document).ready(function() {
                        $('#edit_tailor_modal').submit(function(e) {
                            e.preventDefault();
                            $(this).find('.tailor_form_submit').prop('disabled', true);
                            $(this).find('#loader').css('display', 'block');
                 
                        const formData = new FormData(this);
                        let slug = $('#edit_slug').val();
                        formData.append('slugg',slug);
                            $.ajax({
                                type        : 'POST',
                                url         : "{{ route('edit-tailor-data') }}",
                                data        : formData,
                                dataType    : 'json',
                                processData : false, 
                                contentType : false,
                                success: function(response) {
                                    if(response.status)
                                    {   
                                        table.draw();
                                        toastr.success(response.success);
                                        resetEditModalForm();
                                        $("#edit_modall").click();
                                        // $("#edit_tailor_modal")[0].reset();
                                 
                                    }else{
                                        toastr.error(response.error);
                                    }
                                },
                                error: function(xhr, status, error) {
                                    toastr.error(xhr.responseText || "Something went wrong");
                                }
            });
        });
    });
</script>
<script>
    function resetEditModalForm()
    {
        $("#frame").css('display','none');
        $("#frame_aadhar").css('display','none');
        $("#frame").attr('src','');
        $("#frame_aadhar").attr('src','');
        $('.tailor_form_submit').prop('disabled', false);
        $('#loader').css('display', 'none');
    }
</script>

<script>
    function submitExtraAmount()
    {
        const slug = $('#slugg').val();
        const extraAmount = $('#extra_amount').val();
        if(extraAmount == "")
        {
            $("#arror_text").text("Please enter extra amount");
            return false;
        }
            $.ajax({
                            url: "{{ route('edit-extra-amount') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token":  "{{ csrf_token() }}",
                                "tailorSlug": slug,
                                "extraAmount": extraAmount,
                            },
                            success: function(response) {
                                if(response.status)
                                {
                                    $("#extra_amount_modal").click();
                                    table.draw(true);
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
    function resetFilter(e)
   {
       e.preventDefault();
       $("#toDate").val('');
       $("#fromDate").val('');
       $("#sendDate").click();
       return true;
   }
</script>
@endsection
