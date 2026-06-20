<?php

namespace App\Http\Controllers\APIcontrollers;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Customers;
use App\Models\Group_user;
use App\Models\service_shop;
use App\Models\shoping_history;
use Carbon\Carbon;
use Illuminate\Http\Request;
use function PHPUnit\Framework\status;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Services;

class AjaxFormController extends Controller
{
    public function checkUser(Request $request){

        if(Auth::check() || Auth::guard('api')->check()) {
            $request->phone = Helper::toEnglishNum($request->phone);
            $user=Customers::where('user_id',Auth::user()->id)->where('phone',$request->phone)->first();

            if (isset($user->id)){
                if(isset($user->birthday) && $user->birthday !== ""){
                    $user->birthday = Helper::toJalaliCustom($user->birthday);
                }

                return response(['status'=>1,'user'=>$user]);
            }else{
                $user=Customers::create([
                    'user_id'=>Auth::user()->id,
                    'phone'=>$request->phone
                ]);
                if (Auth::user()->is_welcome_verified == 1) {
                    Helper::sendSimpleSms(Auth::user(),$request->phone, Helper::get_option(Auth::user(),'welcome_sms'));
                }

                return response(['status'=>0,'user'=>$user]);
            }
        }else{
            return response(['status'=>0,'message'=>'access denided!'],403);
        }
    }

    public function updateUser(Request $request){
        if(Auth::check() || Auth::guard('api')->check()) {
            $user=Customers::where('user_id',Auth::user()->id)->where('phone',Helper::toEnglishNum($request->phone))->first();
            $user->name = $request->name;
            $user->gender = $request->gender;
            if($request->birthday){
                $user->birthday = Helper::toGreagorianCustom($request->birthday);
            }
            $user->save();
            return response(['status'=>1]);
        }else{
            return response(['status'=>0,'message'=>'access denided!'],403);
        }
    }

    public function submitShopping(Request $request){
        if(Auth::check() || Auth::guard('api')->check()) {
            $state=$request->state;
            //$state=$request->shopping_status;
            $price = $request->price;
            $sms_text=Helper::get_option(Auth::user(),'shopping_text');
            $request->phone = Helper::toEnglishNum($request->phone);
            $user=Customers::where('user_id',Auth::user()->id)->where('phone',$request->phone)->first();
            $msg="ثبت انجام شد اما خریدی برای کاربر ثبت نشد.";

            if($state != 1){
                $shop = shoping_history::create([
                    'user_id'=>Auth::user()->id,
                    'customer_id'=>$user->id,
                    'price'=>$price,
                    'sms_text'=>$sms_text
                ]);
                if(Helper::get_option(Auth::user(),'score_state')=="on"){
                    Helper::calculateScore(Auth::user(),$user,$price);
                }

                $msg="ثبت خرید نیز با موفقیت انجام شد.";
                if ($state == 2){
                    //send sms
                    if (Auth::user()->is_shopping_verified == 1) {
                        Helper::sendSimpleSms(Auth::user(),$request->phone, Helper::fixDefaultText(Auth::user(),$user, $price, $sms_text));
                        $shop->sms=1;
                        $shop->save();
                        $msg="ثبت خرید انجام شد و اس ام اس خرید نیز ارسال شد.";
                    }else{
                        $shop->sms=0;
                        $shop->save();
                        $msg="ثبت خرید انجام شد و اس ام اس خرید بدلیل عدم تایید متن پیامک توسط ادمین ارسال نشد.";
                    }
                    //update shop history sms state

                }
                if (isset($request->services)){
                    foreach (json_decode($request->services) as $service){
                        service_shop::create([
                            'user_id'=>Auth::user()->id,
                            'service_id'=>$service->id,
                            'shop_id'=>$shop->id
                        ]);
                    }
                    $msg.="خدمات درخواستی نیز به سفارش اضافه شد.";
                }
            }

            return response(['status'=>1,'message'=>$msg]);
        }else{
            return response(['status'=>0,'message'=>'access denided!'],403);
        }

    }

    public function search(Request $request){
        if(Auth::check() || Auth::guard('api')->check()) {

            $customers = Customers::where('user_id',Auth::user()->id)->where('name','LIKE','%'.$request->key.'%')
                ->orWhere('phone','LIKE','%'.$request->key.'%')
                ->get();
            $related_shop_users = [];
            foreach ($customers as $c){
                array_push($related_shop_users, shoping_history::where('user_id',Auth::user()->id)->where('customer_id',$c->id)->first());
            }

            $shop_histories = shoping_history::where('user_id',Auth::user()->id)->where('sms_text','LIKE','%'.$request->key.'%')
                ->orWhere('price','LIKE','%'.$request->key.'%')
                ->get();

            return response(['customers'=>$customers,'shops'=>$shop_histories,'related_shops'=>$related_shop_users]);
        }else{
            return response(['status'=>0,'message'=>'access denided!'],403);
        }
    }


    public function getGroupUsers($gid){
        if(Auth::check() || Auth::guard('api')->check()) {
            $groupUsers = Group_user::where('user_id',Auth::user()->id)->where('group_id',$gid)->get();
            foreach ($groupUsers as $key=>$gu){

                $data[$key]['id']=$gu->customer_id;
                $data[$key]['value']=$gu->customer_id;
                if($gu->user->gender==1){
                    $data[$key]['avatar']="svg/avatars/001-boy.svg";
                }elseif ($gu->user->gender == 2){
                    $data[$key]['avatar']="svg/avatars/002-girl.svg";
                }else{
                    $data[$key]['avatar']="svg/avatars/blank.svg";
                }
                $data[$key]['name']=$gu->user->name;
                $data[$key]['phone']=$gu->user->phone;
            }
            return response($data);
        }else{
            return response(['status'=>0,'message'=>'access denided!'],403);
        }
    }

    public function getServiceShop($sid){
        if(Auth::check() || Auth::guard('api')->check()) {
            $serviceShops = service_shop::where('user_id',Auth::user()->id)->where('service_id',$sid)->get();

            foreach ($serviceShops as $key=>$ss){

                $data[$key]['id']=$ss->shop_id;
                $data[$key]['value']=$ss->shop_id;
                $data[$key]['avatar']="svg/misc/infography.svg";
                $data[$key]['name']=$ss->shop->user->name;
                $data[$key]['price']=$ss->shop->price;
                $data[$key]['sms_text']=$ss->shop->sms_text;
                $data[$key]['date']=$ss->shop->created_at->format('Y-m-d');
            }
            return response($data);
        }else{
            return response(['status'=>0,'message'=>'access denided!'],403);
        }
    }

    public function get_shop_history_chart_data(){
        if(Auth::check() || Auth::guard('api')->check()) {
            $all_this_year = shoping_history::where('user_id',Auth::user()->id)->get()->groupBy(function($date) {
                return Carbon::parse($date->created_at)->format('F');
            });

            $months=[];
            $sums=[];
            foreach ($all_this_year as $key=>$value){
                //$all_this_year[$key]=sizeof($value);
                $sum=0;
                foreach ($value as $v){
                    $sum+=$v->price;
                }
                array_push($months,$key);
                array_push($sums,$sum);
            }
            return response(['months'=>$months,'sums'=>$sums]);
        }else{
            return response(['status'=>0,'message'=>'access denided!'],403);
        }
    }

    public function getCustomersByGender(){
        if(Auth::check() || Auth::guard('api')->check()) {
            $customers = Customers::where('user_id',Auth::user()->id)->get()->groupBy(function($data) {
                return $data->gender;
            });
            $genders = ["آقا","خانم","نامشخص"];
            $counter = [];
            foreach ($customers as $key=>$customer){
                array_push($counter,sizeof($customer));
            }
            if (!isset($counter[2])){
                $counter[2]=0;
            }
            if (!isset($counter[1])){
                $counter[1]=0;
            }
            if (!isset($counter[0])){
                $counter[0]=0;
            }

            return response(['genders'=>$genders,'counts'=>$counter]);
        }else{
            return response(['status'=>0,'message'=>'access denided!'],403);
        }
    }

    public function getCustomersByAge(){
        if(Auth::check() || Auth::guard('api')->check()) {
            $ranges = [ // the start of each age-range.
                '18-24' => 18,
                '25-35' => 25,
                '36-45' => 36,
                '46+' => 46
            ];

            $output = Customers::where('user_id',Auth::user()->id)->get()
                ->map(function ($user) use ($ranges) {
                    $age = Carbon::parse($user->birthday)->age;
                    foreach($ranges as $key => $breakpoint)
                    {
                        if ($breakpoint >= $age)
                        {
                            $user->range = $key;
                            break;
                        }
                    }

                    return $user;
                })
                ->mapToGroups(function ($user, $key) {
                    return [$user->range => $user];
                })
                ->map(function ($group) {
                    return count($group);
                })
                ->sortKeys();
            $index=0;
            $colors = ['#00A3FF', '#50CD89', '#E4E6EF',"#dc10b9"];
            $finalColors = [];
            $ranges = [];
            $counts=[];
            foreach ($output as $key=>$o){
                array_push($ranges,$key."سال");
                array_push($counts,$o);
                array_push($finalColors,$colors[$index]);
                $index++;
            }
            return response(['ranges'=>$ranges,'counts'=>$counts,'colors'=>$finalColors]);
        }else{
            return response(['status'=>0,'message'=>'access denided!'],403);
        }
    }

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

        return response(['user' => auth()->user(), 'token' => $token]);

    }

    public function checkToken(Request $request){
        if(Auth::guard('api')->check()){
            return response(['status'=>1]);
        }else{
            return response(['status'=>0]);
        }
    }

    public function getVersion(){
        if(Auth::guard('api')->check()){
            $shopping_text = Helper::get_option(Auth::guard('api')->user(),'shopping_text');
            $token = 1;
        }else{
            $shopping_text = '';
            $token = 0;
        }
        return response(['current_version' => '1.0.0','required'=>0,'token'=>$token,'shopping_sms'=>$shopping_text]);
    }

    public function getServices(){
        if(Auth::guard('api')->check()){
            //$services = Services::where('user_id',Auth::guard('api')->id)->orderBy('id','desc')->get();
            
             $services = Services::where('user_id',Auth::user()->id)->orderBy('id','desc')->get();
            return $services;
        }else{
            return response(['status'=>0,'message'=>'access denided!'],403);
        }
    }

    public function convertDateg2j($date){
        return Helper::toJalaliCustom($date);
    }

    /*public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;
        if (!auth()->attempt($data)) {
            return response(['status'=>0,'message'=>'wrong credentials'],403);
        }

        return response(['status'=>1,'meesage'=>'Great!','data'=>Auth::user(),'token'=>Auth::user()->createToken('apitoken')->plainTextToken]);
    }*/
}
