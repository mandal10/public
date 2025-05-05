<?php 
namespace App\Services;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ApiMaskedServices{
   
    /**
     * @method Get login user id
     * @param
     * @return user id
     */
    public static function userId()
    {
       return Auth::guard('api')->user()->id;
    }

    /**
     * @method Get login user name
     * @param
     * @return name
     */
    public static function userName()
    {
       return Auth::guard('api')->user()->name;
    }

    /**
     * @method Get login user email id
     * @param
     * @return email id
     */
    public static function userEmail()
    {
       return Auth::guard('api')->user()->email;
    }

    /**
     * @method Get login user contact
     * @param
     * @return contact
     */
    public static function userContact()
    {
       return Auth::guard('api')->user()->contact;
    }

    /**
     * @method Get login user status
     * @param
     * @return status
     */
    public static function userStatus()
    {
       return Auth::guard('api')->user()->status;
    }

    /**
     * @method Get login user balance
     * @param
     * @return balance
     */
    public static function userBalance()
    {
       return Auth::guard('api')->user()->balance;
    }
    
    /**
     * @method Get login user avtar
     * @param
     * @return avtar
     */
    public static function userAvtar()
    {
       return Auth::guard('api')->user()->avtar;
    }

   /**
    * @method Get login user created At
    * @param
    * @return created at
    */
   public static function userCreatedAt()
   {
      return Auth::guard('api')->user()->created_at;
   }

   /**
    * @method Get login user role
    * @param
    * @return role
    */
   public static function getUserRole()
   {
      $user = Auth::guard('api')->user();
      return $user->getRole->name;
   }
   
   /**
    * @method Get Order item Current Status
    * @param staus key
    * @return response
    */
   public static function getOrderStaus($status)
   {
      return  ($status == 1) ? "Advance Bill Paid" :(($status == 2)? "Inventory" :(($status == 3)?"Fabric Collector":(($status == 4)?" Pattern Cutter":(($status == 5)?"Trims":(($status == 6)?"Factory Head":(($status == 7)?"Quality Check":(($status==8)?"Inhouse":(($status==9)?"Trial":(($status == 10)?"Alteration":(($status == 11)?"Delivery":(($status == 12)? "Billing" :(($status == 13)?"Billing Completed":(($status == 15) ? "Order Initiated" : "Delivered"))))))))))))) ??'';
   }
   
   /**
     * @method Get current date
     * @param 
     * @return
     */
    public static function getCurrentDate()
    {
        return Carbon::now()->format('Y-m-d H:i:s');
    }

}

?>