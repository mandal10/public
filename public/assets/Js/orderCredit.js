function openPayModal(orderNo,tPayment,pAmount,advance,orderSlug,salesman)
{
    $("#order_number").html("#" + orderNo);
    $("#total_amountt").html(" ₹" + tPayment);
    $("#advance_amount_in_modal").html(" ₹" + advance);
    $("#pending_amount_in_modal").html(" ₹" + (tPayment-pAmount));
    $("#pending_pay").val(tPayment-pAmount);
    $("#order_slug").val(orderSlug);
    $("#success_order_no").html("#" + orderNo);
    $("#order_salesmane").html(salesman);
    $("#cash_amount").val('');
    $("#card_amount").val('');
    $("#upi_amount").val('');
    $("#callModal").click();

}

function makeActiveCash(that)
{
    if(that.classList.contains('activePayment')) {
        that.classList.remove("activePayment");
        document.getElementById("advance_amount_cash").style.display = "none";
        $("#cash_amount").val('');
    }else{
        that.classList.add("activePayment");
        document.getElementById("advance_amount_cash").style.display = "block";
        $('#payment_option').text("");
    }
}
//card
function makeActiveCard(that)
{
    if(that.classList.contains('activePayment')) {
        that.classList.remove("activePayment");
        document.getElementById("advance_amount_card").style.display = "none";
        $("#card_amount").val('');
    }else{
        that.classList.add("activePayment");
        document.getElementById("advance_amount_card").style.display = "block";
        $('#payment_option').text("");
    }
}
//upi
function makeActiveUpi(that)
{
    if(that.classList.contains('activePayment')) {
        that.classList.remove("activePayment");
        document.getElementById("advance_amount_upi").style.display = "none";
        $("#upi_amount").val('');

    }else{
        that.classList.add("activePayment");
        document.getElementById("advance_amount_upi").style.display = "block";
        $('#payment_option').text("");
    }
}



function submitAmount()
{
    var url = $('#ajax_url').val();
    if(!$("#cash_pay").hasClass('activePayment') && !$("#card_pay").hasClass('activePayment') && !$("#upi_pay").hasClass('activePayment'))
    {
        $("#payment_option").text("Please select one of the payment option");
        return false;
    }
    const messageSelector  = "#pay_amount";
    let customerId         = $("#customer_id").val();
    var cashAmount         = document.getElementById("cash_amount");
    var cardAmount         = document.getElementById("card_amount");
    var upiAmount          = document.getElementById("upi_amount");
    let slug               = $("#order_slug").val();
    var pending_pay        = $("#pending_pay").val();

             toastr.options = {
                                    "timeOut": "1000" 
                              };
                    $.ajax({
                        url      : url,
                        method   : "get",
                        dataType : "json",
                        data     : {
                            "_token"             :  "{{ csrf_token() }}",
                            "order_slug"         : slug,
                            "customer_id"        : customerId,
                            "cashAmount"         : cashAmount.value,
                            "cardAmount"         : cardAmount.value,
                            "upiAmount"          : upiAmount.value,
                            "pending_payment"    : pending_pay
                        },
                        success: function(response) {
                            if(response.status)
                            {
                                toastr.success(response.success);
                                if(response.data_saved)
                                    {   
                                    
                                      $("#paid_credit_bill").text(" ₹" + response.currentPaymentMade);
                                    //   let tPay = $("#total_payment_of_orders").val();
                                    //   $("#Outstanding_btn").html("Outstanding Bal.: ₹" + (Number(tPay) - response.totalAmountPaid));
                                     $("#Outstanding_btn").html("Outstanding Bal.: ₹" + response.outstandingbalance);
                                      $("#close_pay_modal").click();
                                      $("#salesman_name").html(response.salesman);
                                      $("#open_success_modal").click();
                                      table.draw();
                                    }
                            }
                        },
                        error: function(xhr, request, status, errorsponse) {
                            const response = JSON.parse(xhr.responseText);
                              errorMessage = response.error;
                            if (response.error) {
                                $("#payment_option").text(errorMessage);
                            }else{
                                toastr.error("Something went wrong");
                            }
                        }
                    });
}


