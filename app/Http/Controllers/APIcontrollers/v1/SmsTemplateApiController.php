<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\sms_templates;
use App\Repositories\SmsTemplatesRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SmsTemplateApiController extends Controller
{
    public function allSmsTemplates(){
        $owner = auth('sanctum')->user();

        $templates = sms_templates::where('user_id',$owner->id)->orderby('id','desc')->get();
        return Helper::ApiResponse(1,"اطلاعات دریافت شد.",['templates'=>$templates]);
    }
    public function addTemplate(Request $request)
    {
        $owner = auth('sanctum')->user();

        $tem = SmsTemplatesRepository::addTemplate($owner,$request->pattern_title,$request->pattern_text);
        return Helper::ApiResponse(1,"قالب با موفقیت اضافه شد.",['template'=>$tem]);
    }


    public function sendSmsPattern(Request $request){
        $owner = auth('sanctum')->user();
        $fields = json_decode($request->fields);
        $msg = SmsTemplatesRepository::sendSmsPattern($owner,$request->tid,$request->rec,$fields);

        return Helper::ApiResponse(1,$msg,[]);
        //not tested and not complete

    }

    public function editSmsTemplate(Request $request){
        $owner = auth('sanctum')->user();

        $template = SmsTemplatesRepository::editSmsTemplate($owner,$request->tid,$request->title,$request->sms_text);
        return Helper::ApiResponse(1,"قالب با موفیت ویرایش شد",['template'=>$template]);
    }

    public function deleteSmsTemplates(Request $request){
        $owner = auth('sanctum')->user();

        $template = SmsTemplatesRepository::deleteSmsTemplates($owner,$request->tid);
        return Helper::ApiResponse(1,"قالب پیامک حذف شد.",['template'=>$template]);
        //maybe need a return;
    }
}
