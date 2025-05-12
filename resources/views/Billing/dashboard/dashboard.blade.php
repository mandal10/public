@extends('layouts.main')
@section('title', 'Dashboard')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Dashboard</h1>
                          
                            <div class="date_filter_box">
                               
                                <h3>Filter</h3>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input type="date" class="btnCal-click" name="fromDate"
                                        id="fromDate" placeholder="Form Date" value="{{date('Y-m-d',strtotime(now()))}}">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input  class="btnCal-click" type="date" name="toDate"
                                          id="toDate" placeholder="To Date" value="{{date('Y-m-d',strtotime(now()))}}">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter-buttons">
                                    <button title="Submit Filter" type="button" id="sendDate" class="add_btn ml-2">Submit</button>
                                <button title="Reset Filter" type="button" class="add_btn" onclick="resetFilter(event)" style="background-color: #e11b1b !important">Reset</button>
                                {{-- <button title="Reset Filter" type="button" class="add_btn" onclick="downlaodPdf()" style="background-color: #c60607 !important">PDF</button> --}}


                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="current_date" value="{{date('Y-m-d',strtotime(now()))}}">
                        <div class="row mb-3">
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <a title="View Cash Listing" href="{{ route('cash-listing') }}" class="billing_cash_box">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Cash</p>
                                        <h4 id="cash_payment">₹{{isset($cashPayment) ? number_format($cashPayment,2) : 0}}</h4>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <a title="View Card Listing" href="{{ route('card-listing') }}" class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/card.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Card</p>
                                        <h4 id="card_payment">₹ {{isset($cardPayment) ? number_format($cardPayment) : 0}}</h4>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <a title="View UPI Listing" href="{{route('upi-listing')}}" class="billing_cash_box billing_upi_box">
                                    <img src="{{ url('/assets/images/upi.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>UPI</p>
                                        <h4 id="upi_payment">₹ {{isset($upiPayment) ? number_format($upiPayment,2) : 0}}</h4>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <h1>Payment Summary</h1>
                        <div class="row mb-3">
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <div class="billing_cash_box billing_upi_box">
                                    <img src="{{ url('/assets/images/total-credit.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Credit</p>
                                        <h4 id="total_credit">₹ 0</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <div class="billing_cash_box">
                                    <img src="{{ url('/assets/images/total-expense.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Expense</p>
                                        <h4 id="total_expenses">₹ 0</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <div class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/total-closing.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Closing Balance</p>
                                        <h4 id="closing_balance">₹ 0</h4>
                                    </div>
                                </div>
                            </div>
                        
                        </div>
                        <div class="heading_box">
                            <h1>Petty Cash</h1>
                           <button id="open_petty_cash_modal" data-toggle="modal" data-target="#AddPettyCash" class="d-none"></button>
                            <a title="Add Today's Petty Cash" onclick="openPettyModal()"  class="add_btn">+ Add</a>
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">#S.No.</th>
                                                    <th scope="col">Amount</th>
                                                    <th scope="col">Payment Type</th>
                                                    <th scope="col">Remark</th>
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

            {{-- Add petty cash modal --}}
            <div class="modal" id="AddPettyCash">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Add Petty Cash</h4>
                            <button type="button" id="petty_modal_close" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body delete_modal_body">
                            <form id="petty_cash_form" method="POST" role="form" enctype="multipart/form-data">
                                @csrf
                            <div class="input_box">
                                <label for="">Amount</label>
                                <input type="number"
                                min="1"
                                step="1"
                               onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                               title="Numbers only" name="amount" id="amount" placeholder="Amount" >
                                <p class="arror_text" id="petty_amount"></p>
                            </div>
                            <input type="hidden" id="petty_slug" name="petty_slug" value="">
                            <div class="input_box mb-2">
                                <label for="">Payment method</label>
                                <select name="payment_method" id="payment_method" >
                                    <option value="">Please select payment method</option>
                                    <option value="cash">Cash</option>
                                    <option value="card">Card</option>
                                    <option value="upi">UPI</option>
                                </select>
                                <p class="arror_text" id="petty_payment_method"></p>
                            </div>
                            <div class="input_box mb-0">
                                <label for="">Remarks</label>
                                <textarea name="remarks" id="remarks" cols="30" placeholder="Remarks" ></textarea>
                                <p class="arror_text" id="petty_remarks"></p>
                            </div>
                        </div>
                        <div class="modal-footer delete_modal_footer" style="justify-content: end !important;">
                            <button type="submit" class="Confirm_btn">Submit</button>
                            <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
            {{-- end --}}
            {{-- Edit petty cash modal --}}
            <button id="open_petty_cash_edit_modal" data-toggle="modal" data-target="#EditPettyCash" class="d-none"></button>
            <div class="modal" id="EditPettyCash">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Edit Petty Cash</h4>
                            <button type="button" id="update_petty_modal_close" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body delete_modal_body">
                            <form id="petty_cash_edit_form" method="POST" role="form" enctype="multipart/form-data">
                                @csrf
                            <div class="input_box">
                                <label for="">Amount</label>
                                <input  type="number"
                                 min="1"
                                 step="1"
                                onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                title="Numbers only"
                                 name="update_amount" id="update_amount" placeholder="Amount" >
                                <p class="arror_text" id="update_petty_amount_error"></p>
                            </div>
                            <input type="hidden" id="petty_slug" name="petty_slug" value="">
                            <div class="input_box mb-2">
                                <label for="">Payment method</label>
                                <select name="update_payment_method" id="update_payment_method" >
                                    <option value="">Please select payment method</option>
                                    <option value="cash">Cash</option>
                                    <option value="card">Card</option>
                                    <option value="upi">Upi</option>
                                </select>
                                <p class="arror_text" id="update_petty_payment_method_error"></p>
                            </div>
                            <div class="input_box mb-0">
                                <label for="">Remarks</label>
                                <textarea name="update_remarks" id="update_remarks" cols="30" placeholder="Remarks" ></textarea>
                                <p class="arror_text" id="update_petty_remarks_error"></p>
                            </div>
                        </div>
                        <div class="modal-footer delete_modal_footer" style="justify-content: end !important;">
                            <button type="submit" class="Confirm_btn">Update</button>
                            <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
            {{-- end --}}
        </div>
    </section>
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
           "stateSave": true,
           "bLengthChange": true,
           "searching": true, 
           "info": true,
           "language": {
            "searchPlaceholder": "Search..",
               "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
           },
           ajax: {
               url: "{{route('dashboard')}}",
               data: function(d) {
                        d.fromDate = fromDate;
                        d.toDate   = toDate;
                    },
           },
           "columns": [
                    {
                        "data": "id",
                       "render":function(data, type, row, meta)
                      {
                       return meta.settings._iDisplayStart + meta.row + 1;
                      }
                   },
                   {
                       "data": "amount"
                   },
                   {
                       "data": "payment_type"
                   },
                   {
                       "data": "remark"
                   },
                   {
                       "data" : "action"
                   },
           ],  drawCallback: function(settings) {
                    const cash = formattedNumber(settings.json.cashPayment);
                     $("#cash_payment").html(" ₹" + cash);

                     const card = formattedNumber(settings.json.cardPayment);
                     $("#card_payment").html(" ₹" + card);

                     const upi = formattedNumber(settings.json.upiPayment);
                     $("#upi_payment").html(" ₹" + upi);

                     const totalCredit = formattedNumber(settings.json.totalCredit);
                     $("#total_credit").html(" ₹" + totalCredit);

                     const totalExpenses = formattedNumber(settings.json.totalExpenses);
                     $("#total_expenses").html(" ₹" + totalExpenses);

                     const totalClosingBalance = formattedNumber(settings.json.totalClosingBalance);
                     $("#closing_balance").html(" ₹" + totalClosingBalance);

                    function formattedNumber(number)
                    {
                        const formattedNumber = number.toLocaleString();
                        return formattedNumber;
                    }
                }
       });
   });
</script>
    <script>
        function openPettyModal()
        {
            document.getElementById("petty_cash_form").reset();
            $("#petty_amount").html("");
            $("#petty_payment_method").html("");
            $("#petty_remarks").html("");  
            $("#open_petty_cash_modal").click();
        }
    </script>

    <script>
    $(document).ready(function() {
        $('#petty_cash_form').submit(function(e) {
            e.preventDefault();
           const formData = new FormData(this);
            $.ajax({
                type        : 'POST',
                url         : "{{ route('add-petty-cash') }}",
                data        : formData,
                dataType    : 'json',
                processData : false, 
                contentType : false,
                success: function(response) {
                    if(response.status)
                    {
                        table.draw();
                        toastr.success(response.success);
                        $("#petty_modal_close").click();
                    }else{
                        toastr.error(response.error);
                    }
                },
                error: function(xhr, status, error) {
                        if(xhr.responseJSON.errors.amount)
                        {
                            $("#petty_amount").html(xhr.responseJSON.errors.amount[0]);
                        }else{
                            $("#petty_amount").html("");
                        }   
                        if(xhr.responseJSON.errors.payment_method)
                        {
                            $("#petty_payment_method").html(xhr.responseJSON.errors.payment_method[0]);
                        }else{
                            $("#petty_payment_method").html("");
                        }
                        if(xhr.responseJSON.errors.remarks )
                        {
                            $("#petty_remarks").html(xhr.responseJSON.errors.remarks[0]);              
                        }else{
                            $("#petty_remarks").html("");     
                        }  
                }
            });
        });
    });
</script>
{{-- update petty cash data ajax --}}
<script>
   $(document).ready(function() {

        $('#petty_cash_edit_form').submit(function(e) {
            e.preventDefault();
           let slug =  $("#petty_slug").val();      
           let url  = `{{ url('billing/update-petty-cash') }}/${slug}`;    
           const formData = new FormData(this);
            $.ajax({
                type        : 'POST',
                url         :  url,
                data        : formData,
                dataType    : 'json',
                processData : false, 
                contentType : false,
                success: function(response) {
                    if(response.status)
                    {
                        table.draw();
                        toastr.success(response.success);
                        $("#update_petty_modal_close").click();
                    }else{
                        toastr.error(response.error);
                    }
                },
                error: function(xhr, status, error) {
                        if(xhr.responseJSON.errors.update_amount)
                        {
                            $("#update_petty_amount_error").html(xhr.responseJSON.errors.update_amount[0]);
                        }else{
                            $("#update_petty_amount_error").html("");
                        }   
                        if(xhr.responseJSON.errors.update_payment_method)
                        {
                            $("#update_petty_payment_method_error").html(xhr.responseJSON.errors.update_payment_method[0]);
                        }else{
                            $("#update_petty_payment_method_error").html("");
                        }
                        if(xhr.responseJSON.errors.update_remarks )
                        {
                            $("#update_petty_remarks_error").html(xhr.responseJSON.errors.update_remarks[0]);              
                        }else{
                            $("#update_petty_remarks_error").html("");     
                        }  
                }
            });
        });
    });
</script>
<script>
    function downlaodPdf()
    {
            $.ajax({
               url: "{{ route('generate-bill-dashboard-pdf') }}",
               method: "get",
               dataType: "json",
               data: {
                   "_token":  "{{ csrf_token() }}",
               },
               success: function(response) {
                    if(response.status)
                    {
                        toastr.success(response.success);
                    }
               },
               error: function(xhr, request, status, erroresponse) {
                   toastr.error(xhr.responseText || "Something went wrong!!");
               }
           });
    }
</script>
<script>
    function getPettyCash(pettySlug)
    {
        $("#petty_slug").val(pettySlug);
        $.ajax({
               url: "{{ route('get-petty-cash') }}",
               method: "get",
               dataType: "json",
               data: {
                   "_token":  "{{ csrf_token() }}",
                   "pettySlug": pettySlug,
               },
               success: function(response) {
                if(response.status)
                {
                    $("#update_amount").val(Number(response.pettyCash.amount));
                    $("#update_payment_method").val(response.pettyCash.payment_type);
                    $("#update_remarks").val(response.pettyCash.remark);
                    $("#open_petty_cash_edit_modal").click();
                }
               },
               error: function(xhr, request, status, erroresponse) {
                   toastr.error(xhr.responseText);
               }
           });
    }
</script>
<script>
    function resetFilter(e)
    {
        const currentDate = $("#current_date").val();
        e.preventDefault();
        $("#toDate").val(currentDate);
        $("#fromDate").val(currentDate);
        $("#sendDate").click();
        return true;
    }
</script>
@endsection
