@extends('layouts.main')
@section('title', 'Measurement Time Details')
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
                            <h1>Measurement Time</h1>
                            <a href="{{route('add-measurement')}}" class="add_btn">
                                +  Add Measurement Time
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
                                                    <th scope="col">Tailor Name</th>
                                                    <th scope="col">Measurement Type</th>
                                                    <th scope="col">Time in minutes</th>
                                                    <th scope="col">Action</th>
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
           table = new $('.data-table').DataTable({
               "processing": true,
               "serverSide": true,
               "ordering": false,
               "bLengthChange": true,
               "searching": true, 
               "stateSave": true,
               "info": true,
               "language": {
                "searchPlaceholder": "Search Tailor",
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: "{{ route('measurement') }}",
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                       {
                        return meta.settings._iDisplayStart + meta.row + 1;
                       }
                   },
                   {
                       "data" : "measurement_person",
                       "name" : 'measurmentPerson.name'
                   },
                   {
                       "data": "body_type",
                   },
                   {
                       "data": "time"
                   },
                   {
                       "data": "action"
                   },
               ],
           });
       });
   </script>
@endsection
