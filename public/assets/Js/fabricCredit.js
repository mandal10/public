function fabricMakeActiveCash(that)
{
    if(that.classList.contains('activePayment')) {
        that.classList.remove("activePayment");
        document.getElementById("fabric_advance_amount_cash").style.display = "none";
        $("#fabric_cash_amount").val('');
    }else{
        that.classList.add("activePayment");
        document.getElementById("fabric_advance_amount_cash").style.display = "block";
        $('#payment_option').text("");
    }
}
//card
function fabricMakeActiveCard(that)
{
    if(that.classList.contains('activePayment')) {
        that.classList.remove("activePayment");
        document.getElementById("fabric_advance_amount_card").style.display = "none";
        $("#fabric_card_amount").val('');
    }else{
        that.classList.add("activePayment");
        document.getElementById("fabric_advance_amount_card").style.display = "block";
        $('#payment_option').text("");
    }
}
//upi
function fabricMakeActiveUpi(that)
{
    if(that.classList.contains('activePayment')) {
        that.classList.remove("activePayment");
        document.getElementById("fabric_advance_amount_upi").style.display = "none";
        $("#fabric_upi_amount").val('');

    }else{
        that.classList.add("activePayment");
        document.getElementById("fabric_advance_amount_upi").style.display = "block";
        $('#payment_option').text("");
    }
}

 // for fabric credit pay modal
function openFabricPayModal(orderNo,tPayment,pAmount,salesman,fabricOrderSlug)
{
   $("#fabric_order_number").html("#" + orderNo);
   $("#fabric_total_amount").html(" ₹" + tPayment);
   $("#delivery_payment").html(" ₹" + pAmount);
   $("#fabric_peding_amount").html(" ₹" + (tPayment-pAmount));
   $("#fabric_pending_pay").val(tPayment-pAmount);
   $("#fabric_order_slug").val(fabricOrderSlug);
   $("#success_order_no").html("#" + orderNo);
   $("#fabric_salesmane").html(salesman);
   $("#fabric_upi_amount").val('');
   $("#fabric_card_amount").val('');
   $("#fabric_cash_amount").val('');
   $("#callFabricPayModal").click();
}

function fabricCreditBillSubmitAmount()
{
    console.log("fabricCreditBillSubmitAmount");
    var url = $('#fabric_credit_pay_url').val();
    if(!$("#fabric_cash_pay").hasClass('activePayment') && !$("#fabric_card_pay").hasClass('activePayment') && !$("#fabric_upi_pay").hasClass('activePayment'))
    {
        $("#fabric_payment_option").text("Please select one of the payment option");
        return false;
    }
    const messageSelector  = "#pay_amount";
    let customerId         = $("#customer_id").val();
    var fabricCashAmount   = document.getElementById("fabric_cash_amount");
    var fabricCardAmount   = document.getElementById("fabric_card_amount");
    var fabricUpiAmount    = document.getElementById("fabric_upi_amount");
    let slug               = $("#fabric_order_slug").val();
    var pending_pay        = $("#fabric_pending_pay").val();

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
                            "cashAmount"         : fabricCashAmount.value,
                            "cardAmount"         : fabricCardAmount.value,
                            "upiAmount"          : fabricUpiAmount.value,
                            "pending_payment"    : pending_pay
                        },
                        success: function(response) {
                            if(response.status)
                            {
                                toastr.success(response.success);
                                if(response.data_saved)
                                    {   
                                        console.log(response.salesman);
                                    
                                      $("#paid_credit_bill").text(" ₹" + response.currentPaymentMade);
                                      let tPay = $("#total_payment_of_orders").val();
                                    //   $("#Outstanding_btn").html("Outstanding Bal.: ₹" + (Number(tPay) - response.totalAmountPaid));
                                     $("#Outstanding_btn").html("Outstanding Bal.: ₹" + response.outstandingbalance);
                                      $("#fabric_pay_close_modal").click();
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
