<?php

namespace App\Http\Controllers;

use App\Models\Customers;
use App\Models\shoping_history;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    function dashboardShow(){
        return view('dashboard');
    }

    public function submitShoppingPage(Request $request){
        $state=$request->shopping_status;
        $price=$request->price;
        $sms_text=$request->sms_text;
        $user=Customers::where('phone',$request->phone)->where('user_id',Auth::user()->id)->first();
        $msg="ثبت انجام شد اما خریدی برای کاربر ثبت نشد.";
        if($state !== 1){
            $shop = shoping_history::create([
                'customer_id'=>$user->id,
                'price'=>$price,
                'sms_text'=>$sms_text
            ]);
            $msg="ثبت خرید نیز با موفقیت انجام شد.";
            if ($state == 2){
                //send sms

                //update shop history sms state
                $shop->sms=1;
                $shop->save();
                $msg="ثبت خرید انجام شد و اس ام اس خرید نیز ارسال شد.";
            }
        }

        return view('dashboard')->with($msg);
    }
}
