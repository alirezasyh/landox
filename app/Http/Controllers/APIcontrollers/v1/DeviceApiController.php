<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Customers;
use App\Models\Device;
use App\Models\Group_user;
use App\Models\Groups;
use App\Models\service_shop;
use App\Models\Services;
use App\Models\shoping_history;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeviceApiController extends Controller
{
    public function createOrRetriveCustomer(Request $request){
        $device = Device::where('mac',$request->mac)->where('code',$request->code)->first();
        if ($device) {
            $owner = $device->getUser;
            Auth::login($device->getUser);
            $request->phone = Helper::toEnglishNum($request->phone);
            $user = Customers::where('user_id', $device->user_id)->where('phone', $request->phone)->first();

            if (isset($user->id)) {
                return response(['status' => 1, 'user' => $user]);
            } else {
                $user = Customers::create([
                    'user_id' => $device->user_id,
                    'phone' => $request->phone
                ]);
                if ($owner->is_welcome_verified == 1) {
                    Helper::sendSimpleSms($owner,$request->phone, Helper::get_option($owner,'welcome_sms'));
                }

                return response(['status' => 1, 'user' => $user]);
            }
        }else{
            return response(['status' => 0, 'msg' => "device is not valid"],403);
        }
    }

    public function sendWelcome(Request $request){
        $device = Device::where('mac',$request->mac)->where('code',$request->code)->first();
        if ($device) {
            Auth::login($device->getUser);
            $res = Helper::sendSimpleSms($device->getUser,$request->phone, Helper::get_option($device->getUser,'welcome_sms'));
            return response(['status'=>0,'res'=>$res]);
        }else{
            return response(['status' => 0, 'msg' => "device is not valid"],403);
        }
    }

    public function submitPurchase(Request $request){
        $device = Device::where('mac',$request->mac)->where('code',$request->code)->first();
        if ($device) {
            $owner = $device->getUser;
            Auth::login($device->getUser);
            $price = $request->price;
            $services = $request->services;//can be null
            $sendSmsState = $request->smsState;//0 for not sending and 1 for sending
            $customer = Customers::find($request->cid);
            $sms_text = Helper::get_option($owner,'shopping_text');

            $purchase = shoping_history::create([
                'user_id'=>$device->user_id,
                'customer_id'=>$customer->id,
                'price'=>$price,
                'sms_text'=>$sms_text
            ]);

            if (isset($request->services) && $request->services !== null){
                $services = explode(",",$request->services);
                foreach ($services as $service){
                    if ($service == "" || $service == null){
                        continue;
                    }
                    service_shop::create([
                        'user_id'=>$owner->id,
                        'service_id'=>$service,
                        'shop_id'=>$purchase->id
                    ]);
                }
            }

            if ($sendSmsState==1){
                if ($owner->is_shopping_verified == 1) {
                    Helper::sendSimpleSms($owner,$customer->phone, Helper::fixDefaultText($owner,$customer, $price, $sms_text));
                    $purchase->sms = 1;
                    $purchase->save();
                }
            }

            if(Helper::get_option($owner,'score_state')=="on"){
                Helper::calculateScore($owner,$customer,$price);
            }

            return response(['status' => 1, 'msg' => "عملیات انجام شد."]);

        }else{
            return response(['status' => 0, 'msg' => "device is not valid"],403);
        }
    }

    public function updateProfile(Request $request){
        $device = Device::where('mac',$request->mac)->where('code',$request->code)->first();
        if ($device) {
            $customer = Customers::find($request->cid);
            $customer->gender = $request->gender;
            $customer->birthday = $request->birthday;
            $customer->save();
            return response(['status' => 1, 'user' => $customer]);

        }else{
            return response(['status' => 0, 'msg' => "device is not valid"],403);
        }
    }

    public function getGroups(Request $request){
        $device = Device::where('mac',$request->mac)->where('code',$request->code)->first();
        if ($device) {
            $groups = Groups::where('user_id',$device->user_id)->orderBy('id','desc')->get();
            return response(['status'=>1,'groups'=>$groups]);

        }else{
            return response(['status' => 0, 'msg' => "device is not valid"],403);
        }
    }

    public function addToGp(Request $request){
        $device = Device::where('mac',$request->mac)->where('code',$request->code)->first();
        if ($device) {
            $group = Group_user::create([
                'user_id'=>$device->user_id,
                'customer_id'=>$request->cid,
                'group_id'=>$request->gid
            ]);
            return response(['status'=>1,'group'=>$group]);

        }else{
            return response(['status' => 0, 'msg' => "device is not valid"],403);
        }
    }

    public function getServices(Request $request){
        $device = Device::where('mac',$request->mac)->where('code',$request->code)->first();
        if ($device) {
            $services = Services::where('user_id',$device->user_id)->orderBy('id','desc')->get();
            return response(['status'=>1,'services'=>$services]);

        }else{
            return response(['status' => 0, 'msg' => "device is not valid"],403);
        }
    }


}
