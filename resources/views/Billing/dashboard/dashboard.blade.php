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
                                <div class="top_filter_box">
                                    <div class="filter_date">
                                        <div class="btnCal-wrp">
                                            <input onfocus="(type='date')" class="btnCal-click" type="text" name="date"
                                                id="date" placeholder="Form Date">
                                        </div>
                                        <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                    </div>
                                    <div class="filter_date">
                                        <div class="btnCal-wrp">
                                            <input onfocus="(type='date')" class="btnCal-click" type="text"
                                                name="date" id="date" placeholder="To Date">
                                        </div>
                                        <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                    </div>
                                    <button type="button" class="add_btn">Submit</button>
                                </div>

                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <a href="{{ route('cash-listing') }}" class="billing_cash_box">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Cash</p>
                                        <h4>₹ 15000</h4>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <a href="#" class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/card.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Card</p>
                                        <h4>₹ 15000</h4>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <a href="#" class="billing_cash_box billing_upi_box">
                                    <img src="{{ url('/assets/images/upi.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>UPI</p>
                                        <h4>₹ 15000</h4>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <h1>Payment Summary</h1>
                        <div class="row mb-3">
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <div class="billing_cash_box">
                                    <img src="{{ url('/assets/images/total-expense.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Expense</p>
                                        <h4>₹15000</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <div class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/total-closing.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Closing Balance</p>
                                        <h4>₹15000</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <div class="billing_cash_box billing_upi_box">
                                    <img src="{{ url('/assets/images/total-credit.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Credit</p>
                                        <h4>₹15000</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="heading_box">
                            <h1>Petty Cash</h1>
                           <button id="open_petty_cash_modal" data-toggle="modal" data-target="#AddPettyCash" class="d-none"></button>
                            <a onclick="openPettyModal()"  class="add_btn">+ Add</a>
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
                                <input type="number" min="0" oninput="validity.valid||(value='');" name="amount" id="amount" placeholder="Amount" >
                                <p class="arror_text" id="petty_amount"></p>
                            </div>
                            <div class="input_box mb-2">
                                <label for="">Payment method</label>
                                <select name="payment_method" id="payment_method" >
                                    <option value="">Please select payment method</option>
                                    <option value="cash">Cash</option>
                                    <option value="card">Card</option>
                                    <option value="upi">Upi</option>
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
        </div>
    </section>
    <script>
        var table;  
   $(document).ready(function() {
       table = new $('.data-table').DataTable({
           "processing": true,
           "serverSide": true,
           "ordering": false,
           "stateSave": true,
           "bLengthChange": true,
           "searching": true, 
           "info": true,
           "language": {
               "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
           },
           ajax: {
               url: "{{route('get-petty-cash-list')}}",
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
           ]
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
@endsection
