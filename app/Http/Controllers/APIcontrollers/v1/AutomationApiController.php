<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Automation;
use App\Repositories\AutomationRepository;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AutomationApiController extends Controller
{
    public function getAutomations(){
        $user = auth('sanctum')->user();
        $automations = Automation::where('user_id',$user->id)->get();
        foreach($automations as $key=>$automation){
            $automations[$key]["customer_id"]= $automation->getCustomer;
            $automations[$key]["date"] = Carbon::createFromFormat("Y-m-d",$automation->date);
        }
        return Helper::ApiResponse(1,"لیست دریافت شد.",["automations"=>$automations]);

    }

    public function addAutomation(Request $request){
        $user = auth('sanctum')->user();
        $fields = json_decode($request->fields);
        $customs = json_decode($request->customs);
        try {
            $automation = AutomationRepository::addAutomation($user, $request->cid, $request->sms_template, $request->mydate, $request->mytime, $request->period,$fields,$customs);
            if ($automation == false){
                return Helper::ApiResponse(0,"در افزودن خطایی رخ داد!",[]);
            }
            return Helper::ApiResponse(1,"ارسال اتوماتیک زماندار با موفقیت اضافه شد.",$automation);

        }catch (\Exception $exception){
            return Helper::ApiResponse(0,"در افزودن خطایی رخ داد!",[]);

        }
    }

    public function deleteAutomation($id){
        $user = auth('sanctum')->user();
        $res = AutomationRepository::deleteAutomation($user,$id);
        if ($res){
            return Helper::ApiResponse(1,"با موفقیت حذف شد.",[]);

        }else{
            return Helper::ApiResponse(0,"در حذف خطایی رخ داد!",[]);

        }
    }
}
