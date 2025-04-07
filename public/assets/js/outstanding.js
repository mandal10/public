function getOuStanding(e,customerSlug,url)
    {
        e.preventDefault();
         $.ajax({
            url : url,
            method : "GET",
            dataType : "json",
            data : {
                "_token":  "{{ csrf_token() }}",
                customerSlug : customerSlug,
            },
            success : function(response){
                if(response.status)
                {
                    $("#t_outStand").html(" ₹" + response.totalOutStanding);
                    $("#runningDues").html(" ₹" + response.runningOrderDues);
                    $("#deliveredDues").html(" ₹" + response.deliveredOrdersDues);
                    $("#openOutStandingModal").click();
                }
                else{
                    toastr.error(response.error || "Customer not found!!");
                }
            },
            error : function(xhr,request,status,erroresponse)
            {
                toastr.error(xhr.responseText || "Something went wrong");
            }

        });
    }