<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Repositories\SettingsRepository;
use Illuminate\Http\Request;

class SettingsApiController extends Controller
{
    public function saveStoreSettings(Request $request){
        $owner = auth('sanctum')->user();

        $res = SettingsRepository::saveStoreSettings($owner,$request->all());
        //$options = Options::get()->update($request->all());
        return Helper::ApiResponse(1,"تنظیمات ذخیره شد.",['option'=>$res]);
    }

    public function saveSmsSettings(Request $request){
        $owner = auth('sanctum')->user();

        $res = SettingsRepository::saveSmsSettings($owner,$request->all());
        //$options = Options::get()->update($request->all());
        return Helper::ApiResponse(1,"تنظیمات پیامک ذخیره شد.",['option'=>$res]);
    }

    public function allSettings(){
        $user = auth('sanctum')->user();
        $isWelcomeVerified = $user->is_welcome_verified;
        $isShoppingVerified = $user->is_shopping_verified;
        $owner = auth('sanctum')->user();

        $welcomeText = Helper::get_option($owner,'welcome_sms');
        $shoppingText = Helper::get_option($owner,'shopping_text');
        $scoreState = Helper::get_option($owner,'score_state');
        $scoreType = Helper::get_option($owner,'score_type');
        $brandName = Helper::get_option($owner,'brand');

        return Helper::ApiResponse(1,"اطلاعات دریافت شد.",['is_welcome_verified'=>$isWelcomeVerified,'is_shopping_verified'=>$isShoppingVerified,'welcome_sms'=>$welcomeText,'shopping_text'=>$shoppingText,'score_state'=>$scoreState,'score_type'=>$scoreType,'brand'=>$brandName]);
    }

    public function getDevices(){
        $user = auth('sanctum')->user();
        $devices = Device::where('user_id',$user->id)->get();
        return Helper::ApiResponse(1,"لیست دریافت شد.",["devices"=>$devices]);

    }

    public function addDevice(Request $request){
        $user = auth('sanctum')->user();
        $device = SettingsRepository::addDevice($user,$request->mac);
        return Helper::ApiResponse(1,"دستگاه با موفقیت افزوده شد.",$device);
    }
}
