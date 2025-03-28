@extends('layouts.main')
@section('title', 'Factory Head Tailor Report')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('factory-head') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>{{isset($tailor) ? Str::ucfirst($tailor->name) : 'NA'}}</h1>
                            <div class="date_filter_box">
                                <h3>Filter</h3>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="date"
                                            id="date" placeholder="Form Date">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="date"
                                            id="date" placeholder="To Date">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <button type="button" class="add_btn">Submit</button>
                            </div>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">#S.NO.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Item Name</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Salesman Name</th>
                                                    <th scope="col">Design Image</th>
                                                    <th scope="col">Stich Amt.</th>
                                                    <th scope="col">Extra Amount</th>
                                                    <th scope="col">Receiving Date</th>
                                                    <th scope="col">Delivery Date</th>
                                                </tr>
                                            </thead>
                                            {{-- <tbody class="table_tbody">
                                                <tr>
                                                    <td>#0002</td>
                                                    <td>Shirt</td>
                                                    <td>piyu_0001</td>
                                                    <td>Piyush Sharma</td>
                                                    <td>Avneesh Kumar</td>
                                                    <td>
                                                        <img class="Design_Image_td" src="{{url('/assets/images/profile2.jpg')}}" alt="Design Image">
                                                    </td>
                                                    <td>₹10,500</td>
                                                    <td>₹10,500</td>
                                                    <td>01/10/2024</td>
                                                    <td>15/10/2024</td>
                                                </tr>
                                                <tr>
                                                    <td>#0003</td>
                                                    <td>Shirt</td>
                                                    <td>piyu_0001</td>
                                                    <td>Piyush Sharma</td>
                                                    <td>Avneesh Kumar</td>
                                                    <td>
                                                        <img class="Design_Image_td" src="{{url('/assets/images/profile1.jpg')}}" alt="Design Image">
                                                    </td>
                                                    <td>₹10,500</td>
                                                    <td>₹10,500</td>
                                                    <td>01/10/2024</td>
                                                    <td>15/10/2024</td>
                                                </tr>
                                                <tr>
                                                    <td>#0004</td>
                                                    <td>Shirt</td>
                                                    <td>piyu_0001</td>
                                                    <td>Piyush Sharma</td>
                                                    <td>Avneesh Kumar</td>
                                                    <td>
                                                        <img class="Design_Image_td" src="{{url('/assets/images/profile.jpg')}}" alt="Design Image">
                                                    </td>
                                                    <td>₹10,500</td>
                                                    <td>₹10,500</td>
                                                    <td>01/10/2024</td>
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
        </div>
    </section>
    @include('Admin.Reports.partialScript')   
    <script>
        var table;
       $(document).ready(function() {
            let currentUrl = window.location.href;
            let slug       = currentUrl.split("/").pop();
            let url        = `{{ url('admin/factory-head-tailor-report') }}/${slug}`;    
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
                       "data": "order_no"
               
                   },
                   {
                       "data": "item_name"
                   },
                   {
                       "data": "customer_id"
                   },
                   {
                       "data": "customer_name"
                   },
                   {
                       "data": "salesman"
                   },
                   {
                       "data": "design_image"
                   },
                   {
                       "data": "stitching_amount"
                   },
                   {
                       "data": "extra_amount"
                   },
                   {
                       "data": "assign_to_tailor_date"
                   },
                   {
                      "data" : "delivery_date"
                   }
               ],  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    title: 'Tailor Report',
                    filename: 'Tailor'
                }, {
                    extend: 'excel',
                    title: 'Tailor Report',
                    filename: 'Tailor'
                }, {
                    extend: 'csv',
                    filename: 'Tailor'
                }],
           });
       });
   </script>
@endsection
