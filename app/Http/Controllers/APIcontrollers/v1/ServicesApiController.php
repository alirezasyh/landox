<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Services;
use App\Models\shoping_history;
use App\Repositories\ServicesRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServicesApiController extends Controller
{
    public function allServices(){
        $owner = auth('sanctum')->user();

        $services = Services::where('user_id',$owner->id)->orderBy('id','desc')->get();
        foreach ($services as $key=>$service){
            $services[$key]->shop_history_count=count($service->shops);
        }
        return Helper::ApiResponse(1,"اطلاعات دریافت شد.",['services'=>$services]);
    }

    public function addService(Request $request){
        $owner = auth('sanctum')->user();

        $service = ServicesRepository::addService($owner,$request->title,$request->describe);
        return Helper::ApiResponse(1,"خدمت با موفقیت اضافه شد. از این لحظه میتوانید در ثبت خرید از آن استفاده کنید.",['services'=>$service]);
    }

    public function deleteFromService(Request $request){
        $owner = auth('sanctum')->user();

        $res = ServicesRepository::deleteFromService($owner,$request->sid,$request->deletingUsers);

        return Helper::ApiResponse(1,"موارد درخواستی شما حذف شد.",[$res]);
    }

    public function deleteFromServiceSingle($sid,$shopid){
        $owner = auth('sanctum')->user();

        $serviceShop = ServicesRepository::deleteFromServiceSingle($owner,$sid,$shopid);
        return Helper::ApiResponse(1,"مورد درخواستی شما حذف شد.",[$serviceShop]);
    }

    public function sendSmsToService(Request $request){
        $owner = auth('sanctum')->user();
        if($request->fields){
            $fields = json_decode($request->fields);
        }else{
            $fields = null;
        }
        
        $res = ServicesRepository::sendSmsToService($owner,$request->sms_template, $request->sid, $fields);

        return Helper::ApiResponse(1,"درخواست شما ارسال شد.",[$res]);
    }

    public function deleteService(Request $request){
        $owner = auth('sanctum')->user();

        $res = ServicesRepository::deleteService($owner,$request->sid);
        return Helper::ApiResponse(1,"خدمت حذف شد.",[$res]);//i added this line, need to test it
    }
    
    public function getSingleService($sid){
        $owner = auth('sanctum')->user();
         $res = ServicesRepository::getSingleService($owner,$sid);
         return Helper::ApiResponse(1,"اطلاعات دریافت شد.",$res);
    }
}
