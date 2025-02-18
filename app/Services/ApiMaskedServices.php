<?php 
namespace App\Services;
use Illuminate\Support\Facades\Auth;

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


}

?>