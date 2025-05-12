@extends('layouts.main')
@section('title', 'Pattern Cutter Complete Report List')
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
                        <a href="{{ route('pattern-cutter') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>{{isset($patternCutter) ? ucfirst($patternCutter->name): '---'}} Complete Report List</h1>
                            {{-- <div class="date_filter_box">
                                <h3>Filter</h3>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="fromDate"
                                            id="fromDate" placeholder="From Date" required>
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="toDate"
                                            id="toDate" placeholder="To Date" required>
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <button type="button" id="sendDate" class="add_btn">Submit</button>
                                <button title="Reset Filter" type="button" class="add_btn" onclick="resetFilter(event)" style="background-color: #e11b1b !important;">Reset</button>
                            </div> --}}
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="" scope="col">S.No.</th>
                                                    <th scope="col">Garment Name</th>
                                                    <th scope="col">Garment Quantity </th>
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
        $(document).ready(function() {
            let currentUrl = window.location.href;
            let slug       = currentUrl.split("/").pop();
            let url        = `{{ url('admin/pattern-cutter-complete-list') }}/${slug}`;    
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
               "stateSave": true,
               "bLengthChange": true,
               "searching": true, 
               "info": true,
               "language": {
                "searchPlaceholder": "Search",
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: url,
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
                       "data": "garment_name",
                       "name" : "item.getGarments.name"
                   },
                   {
                       "data": "qty",
                       "name" : "item.qty"
                   },
               ],  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    title: 'Pattern Cutter Report',
                    filename: 'Pattern Cutter Report'
                }, {
                    extend: 'excel',
                    title: 'Pattern Cutter Report',
                    filename: 'Pattern Cutter Report'
                }, {
                    extend: 'csv',
                    filename: 'Pattern Cutter Report'
                }],
           });
        });
    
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
