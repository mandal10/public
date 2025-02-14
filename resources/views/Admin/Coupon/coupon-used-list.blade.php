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
