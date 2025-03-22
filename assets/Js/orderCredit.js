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


