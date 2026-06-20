<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Repositories\ProfileRepository;
use Illuminate\Http\Request;
use App\Models\User;

class ProfileApiController extends Controller
{

    public function myProfile(){
        $user = auth('sanctum')->user();
        return Helper::ApiResponse(1,'مشخصات پروفایل دریافت شد.',$user);
    }

    public function updateUser(Request $request){
        $owner = auth('sanctum')->user();

        $user = ProfileRepository::updateUser($owner,$request->email,$request->phone,$request->name);
        return Helper::ApiResponse(1,'مشخصات شما با موفقیت ویرایش شد.',['user'=>$user]);
    }

    public function changePassword(Request $request){
        $owner = auth('sanctum')->user();

        $res = ProfileRepository::changePassword($owner,$request->password,$request->password_confrim);
        if ($res){
            return Helper::ApiResponse(1,"رمزعبور شما با موفقیت تغییر کرد.");
        }
        return Helper::ApiResponse(0,"رمز عبور جدید شما با تایید آن یکسان نیست و رمز شما تغییر نکرد.");
    }


    public function addBalanceSubmit(Request $request)
    {
        $owner = auth('sanctum')->user();

        $result = ProfileRepository::addBalanceSubmit($owner,$request->amount);

        return Helper::ApiResponse(1,"درگاه ایجاد شد","https://api.payping.ir/v2/pay/gotoipg/".$result);
    }

    public function returnBank(Request $request){

        $price = 2000;
        //must change
        $refid = $request->refid;
        $clientid = $request->clientrefid;
        $res = ProfileRepository::returnBank($refid,$clientid);

        return Helper::ApiResponse(1,"تراکنش تایید شد.",[$res]);

        //dd($request);
    }
    
    public function addBalanceByApi(Request $request){
        $phone = $request->phone;
        $amount = $request->amount;
        $apikey = $request->apikey;
        if ($apikey === config('integrations.balance.api_key') && config('integrations.balance.api_key')) {
            $owner = User::where('phone',$phone)->first();
            $amount = $amount / config('integrations.balance.sms_price');
            $owner->balance = $amount + $owner->balance;
            $owner->save();
            return Helper::ApiResponse(1,"پنل شارژ شد.",['payamak'=>$amount]);
        }
    }
}
