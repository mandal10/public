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
   $("#pending_pay").val(tPayment-pAmount);
   $("#order_slug").val(fabricOrderSlug);
   $("#success_order_no").html("#" + orderNo);
   $("#fabric_salesmane").html(salesman);
   $("#callFabricPayModal").click();
}