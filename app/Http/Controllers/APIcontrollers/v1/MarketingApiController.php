<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\sms_marketing_history;
use App\Repositories\MarketingRepository;
use Illuminate\Http\Request;

class MarketingApiController extends Controller
{
    public function sendMarketingSMS(Request $request){
        $gender = $request->gender;
        $date = $request->date;
        $age = $request->age;
        $title = $request->title;
        $sms_text = $request->sms_text;
        $fields = $request->fields;
        $pattern_id = $request->sms_template;
        $owner = auth('sanctum')->user();

        $marketing = MarketingRepository::submitMarketing($owner,$pattern_id,$title,$gender,$date,$age,$fields);

        return Helper::ApiResponse(1,"کمپین با موفقیت ایجاد شد.",['campaign'=>$marketing]);

    }

    public function allMarketing(){
        $user = auth('sanctum')->user();
        if (isset($request->sort_by_sms)){
            if ($request->sort_by_sms != 2){
                $marketingRecords = sms_marketing_history::where('sms',$request->sort_by_sms)->where('user_id',$user->id)->orderby('id','desc')->get();
            }else{
                $marketingRecords = sms_marketing_history::where('user_id',$user->id)->orderby('id','desc')->get();
            }
        }else{
            $marketingRecords = sms_marketing_history::where('user_id',$user->id)->orderby('id','desc')->get();
        }
        return Helper::ApiResponse(1,"اطلاعات دریافت شد",['campaigns'=>$marketingRecords]);
    }
}
