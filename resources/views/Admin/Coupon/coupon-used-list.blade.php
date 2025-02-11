@extends('layouts.main')
@section('title', 'Coupon Used User List')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('coupon-code') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1><span id="coupon_code"></span> - Coupon Used User List</h1>

                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">User Name</th>
                                                    <th scope="col">Used Coupon Code</th>
                                                    <th scope="col">Coupon Discounts</th>
                                                    <th scope="col">Used Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">

                                            </tbody>
                                            {{-- <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>Piyush Singh</td>
                                                    <td class="code_no">MFD20242</td>
                                                    <td class="discounts_no">15% off</td>
                                                    <td>15/10/2024</td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>Kuldeep Singh</td>
                                                    <td class="code_no">MFD20284</td>
                                                    <td class="discounts_no">15% off</td>
                                                    <td>15/10/2024</td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>Ankul Verma</td>
                                                    <td class="code_no">MFD20972</td>
                                                    <td class="discounts_no">15% off</td>
                                                    <td>15/10/2024</td>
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

            {{-- <div class="modal" id="orderDeleteModal">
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
            </div> --}}
        </div>
    </section>
    <script>
            var table;
            let currentUrl = window.location.href;
            let slug       = currentUrl.split("/").pop();
            let url        = `{{ url('admin/coupon-used-list') }}/${slug}`;   
    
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
                   url: url,
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                       {
                        return meta.settings._iDisplayStart + meta.row + 1;
                       }
                   },
                   {
                       "data": "customer_id"
                   },
                   {
                       "data": "discount_coupon"
                   },
                   {
                       "data": "discount_percentage"
                   },
                   {
                       "data": "created_at"
                   },
               ],   
               drawCallback: function(settings) {
                let span = document.getElementById("coupon_code");
                    span.textContent  = settings.json.coupon.coupon_code;
                }
           });
       }); 
    </script>
@endsection
