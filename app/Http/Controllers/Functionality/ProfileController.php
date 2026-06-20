<?php

namespace App\Http\Controllers\Functionality;

use App\Http\Controllers\Controller;
use App\Repositories\ProfileRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function updateUser(Request $request){
        $owner = Auth::user();

        $user = ProfileRepository::updateUser($owner,$request->email,$request->phone,$request->name);
        return back()->withErrors('مشخصات شما با موفقیت ویرایش شد.');
    }

    public function changePassword(Request $request){
        $owner = Auth::user();

        $res = ProfileRepository::changePassword($owner,$request->password,$request->password_confrim);
        if ($res){
            return back()->withErrors("رمزعبور شما با موفقیت تغییر کرد.");
        }
        return back()->withErrors("رمز عبور جدید شما با تایید آن یکسان نیست و رمز شما تغییر نکرد.");
    }


    public function addBalanceSubmit(Request $request)
    {
        $owner = Auth::user();

        $result = ProfileRepository::addBalanceSubmit($owner,$request->amount);
        //dd($result);
        return redirect("https://api.payping.ir/v2/pay/gotoipg/".$result);
    }

    public function returnBank(Request $request){

        $price = 2000;
        //must change
        $refid = $request->refid;
        $clientid = $request->clientrefid;
        $res = ProfileRepository::returnBank($refid,$clientid);

        return redirect(route('dashboard'));

        //dd($request);
    }
}
