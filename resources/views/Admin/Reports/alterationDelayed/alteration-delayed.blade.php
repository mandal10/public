@extends('layouts.main')
@section('title', 'Alteration Delayed')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Alteration Delayed</h1>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th class="SN_no" scope="col">Order No.</th>
                                                    <th scope="col">Item ID</th>
                                                    <th scope="col">Article ID</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Delivery Date</th>
                                                    <th scope="col">Design Image</th>
                                                    <th scope="col">Voice Note</th>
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
        function playAudio(id,that)
        {
            let track  = 'track';
            let playId = track + id;
            console.log(track,playId);
            if(that.className == "play")
            {
                var audioPlayer =  document.getElementById(playId);
                audioPlayer.play();
                that.classList.remove('play');
                that.classList.add('pause');
            }else if(that.className == "pause")
            {
                var audioPlayer =  document.getElementById(playId);
                audioPlayer.pause();
                that.classList.remove('pause');
                that.classList.add('play');
            }else{
                return false;
            }
        }
    </script>
    @include('Admin.Reports.partialScript')   
    <script>
        var table;
       $(document).ready(function() {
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
                   url: "{{ route('alteration-delayed') }}",
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                      {
                       return meta.settings._iDisplayStart + meta.row + 1;
                      }
                   },
                   {
                       "data": "order_no",
                       "name" : "getOrder.order_no"
                   },
                   {
                       "data": "item_no"
                   },
                   {
                       "data": "article_no",
                       "name" : "getInventory.article_no"
                   },
                   {
                       "data": "customer_id",
                       "name" : "getOrder.getCustomer.customer_id"
                   },
                   {
                       "data": "customer_name",
                       "name" : "getOrder.getCustomer.name"
                   },
                   {
                       "data": "delivery_date"
                   },
                   {
                       "data": "alteration_images"
                   },
                   {
                      "data": "alteration_audio"
                   }
               ],  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    title: 'Alteration Delayed Order Report',
                    filename: 'Alteration Delayed Order Report',
                    exportOptions: {
                      columns: [ 0, 1, 2, 3, 4, 5,6],
                    },
                }, {
                    extend: 'excel',
                    title: 'Alteration Delayed Order Report',
                    filename: 'Alteration Delayed Order Report',
                    exportOptions: {
                      columns: [ 0, 1, 2, 3, 4, 5,6],
                    },
                }, {
                    extend: 'csv',
                    filename: 'Alteration Delayed Order Report',
                    exportOptions: {
                      columns: [ 0, 1, 2, 3, 4, 5,6],
                    },
                }],
           });
       });
   </script>
@endsection
