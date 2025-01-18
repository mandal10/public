@extends('layouts.main')
@section('title', 'Vendor')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <h1>Vendor</h1>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Vendor Name</th>
                                                    <th scope="col">GST No.</th>
                                                    <th class="th_Address" scope="col">Address</th>
                                                    <th scope="col">Created at</th>
                                                    <th scope="col">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>Clothing Inn Pvt. Ltd.</td>
                                                    <td>06AAGCG3936N1Z8</td>
                                                    <td>201-C, near Paras Ram Chowk, Model Town, Yamuna Nagar, Haryana
                                                        135001 </td>
                                                    <td>15/10/2024</td>
                                                    <td>
                                                        <label class="switch_togal">
                                                            <input class="switch_togal_input" type="checkbox" checked>
                                                            <span class="slider_togal round"></span>
                                                        </label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>Clothing Inn Pvt. Ltd.</td>
                                                    <td>06AAGCG3936N1Z8</td>
                                                    <td>201-C, near Paras Ram Chowk, Model Town, Yamuna Nagar, Haryana
                                                        135001</td>
                                                    <td>15/10/2024</td>
                                                    <td>
                                                        <label class="switch_togal">
                                                            <input class="switch_togal_input" type="checkbox" checked>
                                                            <span class="slider_togal round"></span>
                                                        </label>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>Clothing Inn Pvt. Ltd.</td>
                                                    <td>06AAGCG3936N1Z8</td>
                                                    <td>201-C, near Paras Ram Chowk, Model Town, Yamuna Nagar, Haryana
                                                        135001 </td>
                                                    <td>15/10/2024</td>
                                                    <td>
                                                        <label class="switch_togal">
                                                            <input class="switch_togal_input" type="checkbox" checked>
                                                            <span class="slider_togal round"></span>
                                                        </label>
                                                    </td>
                                                </tr>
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
@endsection
<script>
    var rentalhousescatstable = $('.data-table').DataTable({
            processing:true,
            serverside:true,
            responsive:true,
            
   ajax:"{{ route('vendor') }}",
   columns: [
       { data: 'id' },
       { data: 'rentalcat_title' },
       { data: 'status',name:'status',orderable:false,searchable:false },
   ],
 
   "fnDrawCallback": function( row ) {
     $('.status')
     .prop( 'checked', row.status !== 1 )
     .bootstrapToggle();
   }
 });

</script>
