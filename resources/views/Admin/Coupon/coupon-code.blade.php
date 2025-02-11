@extends('layouts.main')
@section('title', 'Coupon Code List')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Coupon Code List</h1>
                            <a href="{{route('coupon-add')}}" class="add_btn">
                                +  Add New Coupon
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
                                                    <th scope="col">Coupon Code</th>
                                                    <th scope="col">Discounts</th>
                                                    <th scope="col">Started at</th>
                                                    <th scope="col">Valid till</th>
                                                    {{-- <th scope="col">Expiry at</th> --}}
                                                    <th scope="col">Total Used</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">

                                            </tbody>
                                            {{-- <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td class="code_no">MFD20242</td>
                                                    <td class="discounts_no">15% off</td>
                                                    <td>15/10/2024</td>
                                                    <td>25/02/2025</td>
                                                    <td>25/02/2025</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            253 Used -
                                                            <a class="view_icon_table mr-0 ml-1"
                                                                href="{{ route('coupon-used-list') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <label class="switch_togal">
                                                            <input class="switch_togal_input" type="checkbox" checked>
                                                            <span class="slider_togal round"></span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('coupon-edit') }}">
                                                                <img src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                            <a data-toggle="modal" data-target="#orderDeleteModal">
                                                                <img src="{{ url('/assets/images/delete.png') }}"
                                                                    alt="edit-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td class="code_no">MFD20564</td>
                                                    <td class="discounts_no">18% off</td>
                                                    <td>15/10/2024</td>
                                                    <td>25/02/2025</td>
                                                    <td>25/02/2025</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            253 Used -
                                                            <a class="view_icon_table mr-0 ml-1"
                                                                href="{{ route('coupon-used-list') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <label class="switch_togal">
                                                            <input class="switch_togal_input" type="checkbox" checked>
                                                            <span class="slider_togal round"></span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('coupon-edit') }}">
                                                                <img src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                            <a data-toggle="modal" data-target="#orderDeleteModal">
                                                                <img src="{{ url('/assets/images/delete.png') }}"
                                                                    alt="edit-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td class="code_no">MFD20849</td>
                                                    <td class="discounts_no">20% off</td>
                                                    <td>15/10/2024</td>
                                                    <td>25/02/2025</td>
                                                    <td>25/02/2025</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            253 Used -
                                                            <a class="view_icon_table mr-0 ml-1"
                                                                href="{{ route('coupon-used-list') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <label class="switch_togal">
                                                            <input class="switch_togal_input" type="checkbox" checked>
                                                            <span class="slider_togal round"></span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('coupon-edit') }}">
                                                                <img src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                            <a data-toggle="modal" data-target="#orderDeleteModal">
                                                                <img src="{{ url('/assets/images/delete.png') }}"
                                                                    alt="edit-icon"></a>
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

            <div class="modal" id="orderDeleteModal">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Delete</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body delete_modal_body">
                            <p>Do you really want to delete these records? This records cannot be undone.</p>
                        </div>
                        <div class="modal-footer delete_modal_footer">
                            <button type="button" class="Confirm_btn">Confirm</button>
                            <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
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
               "searching": false, 
               "info": true,
               "language": {
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: "{{ route('coupon-code') }}",
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                       {
                        return meta.settings._iDisplayStart + meta.row + 1;
                       }
                   },
                   {
                       "data": "coupon_code"
                   },
                   {
                       "data": "discount_percentage"
                   },
                   {
                       "data": "start_at"
                   },
                   {
                       "data": "valid_at"
                   },
                   {
                       "data": "total_used"
                   },
                   {
                        "data" : "status"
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
                            url: "{{ route('change-coupon-code-status') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token":  "{{ csrf_token() }}",
                                "couponSlug": slug,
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
