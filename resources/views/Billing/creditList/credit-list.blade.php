@extends('layouts.main')
@section('title', 'Credit List')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Credit List</h1>
                            
                        <div class="">
                            <div class="heading_box" style="align-items: baseline;">
                            
                                <ul class="nav nav-tabs running_Order_tab_box mt-4" role="tablist">
                                    <li class="nav-item mr-3" style="cursor: pointer">
                                        {{-- <a class="nav-link active" data-toggle="tab" href="#CompleteTab" id="complete_tab" role="tab">
                                            Complete</a> --}}
                                            <a class="nav-link active" onclick="renderPartialView(this)" id="complete_tab" role="tab">
                                                Order Credit List</a>
                                    </li>
                                    <li class="nav-item" style="cursor: pointer">
                                        <a class="nav-link"  onclick="renderPartialView(this)" id="pending_tab"  role="tab">Fabric Order Credit List</a>
                                    </li>
                                </ul>
            
                            </div>
                            {{-- <div class="tab-content">
                              
                            </div> --}}
                        </div>



                        </div>
                        <div class="table_main_section">
                            <div class="tab-pane active table_main_section" id="CompleteTab" role="tabpanel">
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
        $(document).ready(function(){
           let element =  document.getElementById("complete_tab");
           renderPartialView(element);
        })
        function renderPartialView(that)
           {
                    toastr.options = {
                                        "timeOut": "1000" 
                                    };
                        $.ajax({
                            url: "{{ route('render-credit-list-partial-view') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token":  "{{ csrf_token() }}",
                                "id"    : that.id,
                            },
                            success: function(response) {
                                if(response.status && response.id == "pending_tab")
                                {
                                    $('#CompleteTab').html('');
                                    $('#complete_tab').removeClass('active');
                                    $('#pending_tab').addClass('active');
                                    $('#CompleteTab').html(response.table_view);
                                }else if(response.status && response.id == "complete_tab")
                                {
                                    $('#CompleteTab').html('');
                                    $('#complete_tab').addClass('active');
                                    $('#pending_tab').removeClass('active');
                                    $('#CompleteTab').html(response.table_view);
                                }
                                else{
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
