<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\otpCodes;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthApiController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required',
            'password' => 'required'
        ]);

        if (!auth()->attempt($data)) {
            return response(['error_message' => 'Incorrect Details.
            Please try again']);
        }

        $token = auth()->user()->createToken('API Token')->plainTextToken;
        /*$curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://portal.webmaso.com/customers_api/v1/authentication',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array('email' => Auth::user()->email,'password' => $request->password),
            CURLOPT_HTTPHEADER => array(
                'Cookie: PHPSESSID=4b19ccc546b9bf53a607107f5a46d354'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $res = json_decode($response);
        if(isset($res->data->token)){
            Helper::add_option(Auth::user(),"support_token",$res->data->token);
        }*/


        return response(['user' => auth()->user(), 'token' => $token]);

    }

    public function loginnotp1(Request $request){
        $phone = $request->phone;
        $code = mt_rand(11111,99999);
        $user = User::where('phone',$phone)->first();
        if (!Helper::checkUserValidation($user)){
            return response(['status'=>0,'message'=>'پنل شما در دسترس نمی باشد']);
        }
        if (!$user){
            return response(['status'=>0,'message'=>'شماره موبایل یافت نشد.']);

        }
        $otpCode = otpCodes::where('phone',$phone)->first();
        if ($otpCode){
            $otpCode->code = $code;
            $otpCode->save();
        }else{
            $otpCode = otpCodes::create([
                'phone'=>$phone,
                'code'=>$code
            ]);
        }
        Helper::sendSimpleSmsWithoutCosts($phone,"کد ورود شما به سامانه باشگاه مشتریان ماسو\n Code:".$code);
        return response(['status'=>1,'message'=>'کد با موفقیت ارسال شد.']);
    }


    public function loginnotp2(Request $request){
        $phone = $request->phone;
        $user = User::where('phone',$phone)->first();
        $otpCode = otpCodes::where('phone',$phone)->first();
        if ($otpCode->code == $request->code){
            $token = $user->createToken('API Token')->plainTextToken;
            Auth::login($user);
            return Helper::ApiResponse(1,"ورود با موفقیت انجام شد.",['user'=>$user,'token'=>$token]);
            //return response(['status'=>1,'message'=>'ورود با موفقیت انجام شد.',['user'=>$user,'token'=>$token]]);
        }else{
            return response(['status'=>0,'message'=>'کد وارد شده نا معتبر می باشد.']);
        }
    }

}
