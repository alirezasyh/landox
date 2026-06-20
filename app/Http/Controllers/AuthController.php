<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\otpCodes;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request){
        if ($request->api_key === config('integrations.registration.api_key') && config('integrations.registration.api_key')) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => bcrypt($request->password)
            ]);
            return $user;
        }
    }

    public function registerClient(Request $request){
        if ($request->api_key === config('integrations.registration.client_api_key') && config('integrations.registration.client_api_key')) {
            if (!isset($request->password)){
                $request->password = mt_rand(11111111,99999999);
            }
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'balance' => $request->balance,
                'status' => 1,
                'ex_date' => Carbon::now()->addYear()->format("Y-m-d"),
                'role' => 1,
                'password' => bcrypt($request->password)
            ]);
            Helper::set_option($user,"brand",$request->brand);
            $msg = "پنل باشگاه مشتریان ابری شما آماده است\n اطلاعات ورود شما به شرح زیر میباشد:\n آدرس ورود:".$_SERVER['SERVER_NAME']."\n نام کاربری:".$request->phone."\nرمزعبور:".$request->password."\nاعتبار اولیه:".$request->balance."\n لغو11";
            Helper::sendSimpleSmsWithoutCosts($request->phone,$msg);
            Helper::sendToBot("سرور sms3 \n کاربر جدید ایجاد شد:\n".$user);
            return response($user);
        }

    }

    public function login(){
        if (Auth::check()) {
            return redirect(route('dashboard'));///dashboard
        }else{
            return view('login');
        }
    }


    public function loginPost(Request $request){
        $credentials = $request->validate([
            'phone' => ['required'],
            'password' => ['required'],
        ],[
            'phone.required' => 'وارد کردن شماره موبایل اجباریست',
            'password.required' => 'وارد کردن رمزعبور اجباریست',
        ]);
        $user = User::where('phone',$request->phone)->first();
        if($user) {
            if (!Helper::checkUserValidation($user)) {
                return view('expage');
            }
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $curl = curl_init();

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
        }

            return redirect()->intended('dashboard');

        }

        return back()->withErrors([
            'phone' => 'نام کاربری یا کلمه عبور اشتباه است',
        ])->onlyInput('phone');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function loginOtp1(){
        return view('loginOtp1');
    }
    public function loginOtp2(Request $request){
        //$phone = $_POST['phone'];
        $phone = $request->phone;
        $code = mt_rand(11111,99999);
        $user = User::where('phone',$phone)->first();
        if (!Helper::checkUserValidation($user)){
            return view('expage');
        }
        if (!$user){
            return back()->withErrors("شماره نا معتبر می باشد.");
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
        return view('loginOtp2',compact('phone'));
    }
    public function loginOtp3(Request $request){
        $phone = $request->phone;
        $user = User::where('phone',$phone)->first();
        $otpCode = otpCodes::where('phone',$phone)->first();
        if ($otpCode->code == $request->code){
            Auth::login($user);
            return redirect(route('dashboard'));
        }else{
            return redirect(route('login'))->withErrors("کد اشتباه بود!");
        }

    }

}
