<?php

namespace App\Repositories;

use App\Helpers\Helper;
use App\Models\shoping_history;
use App\Models\sms_templates;
use Illuminate\Support\Facades\Auth;
use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class ShoppingHistoryRepository.
 */
class ShoppingHistoryRepository extends BaseRepository
{
    /**
     * @return string
     *  Return the model
     */
    public function model()
    {
        //return YourModel::class;
    }

    public static function deleteShopingHistory($owner,$shopHistoryID){
        $record = shoping_history::where('user_id',$owner->id)->find($shopHistoryID);
        $record->delete();
        return $record;
    }

    public static function editShoppingHistory($owner,$shopHistoryID,$smsStatus,$price=null){
        $history_record = shoping_history::where('user_id',$owner->id)->find($shopHistoryID);
        if ($price == null || $price == $history_record->price){
            $price = $history_record->price;
        }
        if($smsStatus == 3){

            $msg = "سابقه خرید بروزرسانی شد.";

            $history_record->sms_text = str_replace("{0}",$history_record->user->name,$history_record->sms_text);

            $history_record->sms_text = str_replace("{1}",$history_record->price,$history_record->sms_text);

            $res = Helper::sendSimpleSms($owner,$history_record->user->phone,$history_record->sms_text);
            $msg .= $res;
            if ($res != "تنظیمات پیامک غیر فعال میباشد" || $res != "پیام متاسفانه ارسال نشد و در هنگام ارسال خطایی رخ داد"){
                $history_record->sms = "1";

            }else{
                $history_record->sms = "0";
            }
            $history_record->price = $price;
            $history_record->save();
        }else{
            $history_record->sms = $smsStatus;
            $history_record->price = $price;
            $history_record->save();
            $msg="سابقه خرید بروز رسانی شد.";
        }
        return [$msg,$history_record];
    }
    public static function shopHistoryDetails($owner,$historyID){
        $shopHistory = shoping_history::where('user_id',$owner->id)->find($historyID);
        $customer = $shopHistory->user;
        $templates = sms_templates::where('user_id',$owner->id)->where('status',1)->orderby('id','desc')->get();
        $serviceShops = $shopHistory->services;
        $services = [];
        foreach($serviceShops as $serviceShop){
            array_push($services,$serviceShop->service);
        }
        return [$shopHistory,$customer,$templates,$services];
    }
}
