<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CreditCouponController extends Controller
{
    #Bind Model
    
    public function CreditCoupon()
    {
        return view('Admin.CreditCoupon.credit-coupon');
    }
    public function CreditCouponAdd()
    {
        return view('Admin.CreditCoupon.credit-coupon-add');
    }
    public function CreditCouponEdit()
    {
        return view('Admin.CreditCoupon.credit-coupon-edit');
    }
}
