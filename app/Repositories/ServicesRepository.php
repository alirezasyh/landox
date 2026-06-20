<?php

namespace App\Repositories;

use App\Helpers\Helper;
use App\Models\Customers;
use App\Models\service_shop;
use App\Models\Services;
use App\Models\sms_templates;
use Illuminate\Support\Facades\Auth;
use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class ServicesRepository.
 */
class ServicesRepository extends BaseRepository
{
    /**
     * @return string
     *  Return the model
     */
    public function model()
    {
        //return YourModel::class;
    }
    
    public static function getSingleService($owner,$sid){
        $serviceShops = service_shop::where('user_id',$owner->id)->where('service_id',$sid)->get();
        foreach($serviceShops as $key=>$serviceShop){
            $serviceShops[$key]["shop_id"]=$serviceShop->shop;
            $serviceShops[$key]["shop_id"]["customer_id"] = $serviceShop->shop->user;
            //$serviceShops[$key]["service_id"]=$serviceShop->service;
        }
        return $serviceShops;
    }

    public static function addService($owner,$title,$describe){
        $service = Services::create([
            'user_id'=>$owner->id,
            'title'=>$title,
            'describe'=>$describe
        ]);
        return $service;
    }

    public static function deleteFromService($owner,$serviceID,$deletingUsers){
        $sid = $serviceID;
        $shops=json_decode($deletingUsers);

        foreach ($shops as $s){
            service_shop::where('user_id',$owner->id)->where('service_id',$sid)->where('shop_id',$s->id)->delete();
        }
        return true;
    }

    public static function deleteFromServiceSingle($owner,$serviceID,$shopID){
        $serviceShop = service_shop::where('user_id',$owner->id)->where('service_id',$serviceID)->where('shop_id',$shopID)->delete();
        return $serviceShop;
    }
    public static function sendSmsToService($owner,$templateID,$serviceID,$fields){
        $template = sms_templates::find($templateID);
        $smsText = $template->text;
        $serviceShops = service_shop::where('user_id',$owner->id)->where('service_id',$serviceID)->get();

        $to = [];
        $customers = new Customers();


        foreach ($serviceShops as $key=>$serviceShop){
            $arrRes = array_search($serviceShop->shop->user->phone,$to,true);
            if($arrRes>=0 && !$arrRes){
                $customers[$key] = Customers::where('user_id',$owner->id)->find($serviceShop->shop->customer_id);
                array_push($to,$serviceShop->shop->user->phone);
            }
        }

        if (isset($fields)){
            $res = Helper::sendMultiSms($owner,$to,$smsText,$fields, $customers);
        }else{
            $res = Helper::sendSimpleSms($owner,$to,$smsText);
        }
        return $res;
    }
    public static function deleteService($owner,$serviceID){
        $sesh = service_shop::where('user_id',$owner->id)->where('service_id',$serviceID)->delete();
        $service = Services::where('user_id',$owner->id)->find($serviceID)->delete();
        return [$sesh,$service];
    }
}
