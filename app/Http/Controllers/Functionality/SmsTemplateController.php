<?php

namespace App\Http\Controllers\Functionality;

use App\Http\Controllers\Controller;
use App\Repositories\SmsTemplatesRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class SmsTemplateController extends Controller
{
    public function addTemplate(Request $request)
    {
        /*Helper::setPayamakPanel();

        $res="0";
        $request->is_shared="off";

        $tem = sms_templates::create([
            'user_id'=>Auth::user()->id,
            'title'=>$request->pattern_title."-".$request->is_shared."-".$res,
            'text'=>$request->pattern_text
        ]);
        Helper::sendToBot("اعلان سرور sms1\nیک پترن جدید توسط کاربر:".Auth::user()->phone." ایجاد شد.\n"."نام کاربر:".Auth::user()->name."\n"."\nآیدی پترن:".$tem->id."\n"."\nعنوان پترن:".$request->pattern_title."\n"." متن پترن ایجاد شده:\n".$request->pattern_text);
        */
        $owner = Auth::user();
        $tem = SmsTemplatesRepository::addTemplate($owner,$request->pattern_title,$request->pattern_text);
        return back();
    }


    public function sendSmsPattern(Request $request){
        $owner = Auth::user();

        $msg = SmsTemplatesRepository::sendSmsPattern($owner,$request->tid,$request->rec,$fields=$request->fields);

        return back()->withErrors($msg);
        //not tested and not complete

    }

    public function editSmsTemplate(Request $request){
        $owner = Auth::user();

        $template = SmsTemplatesRepository::editSmsTemplate($owner,$request->tid,$request->title,$request->sms_text);
        return back()->withErrors("قالب با موفیت ویرایش شد");
    }

    public function deleteSmsTemplates(Request $request){
        $owner = Auth::user();

        $template = SmsTemplatesRepository::deleteSmsTemplates($owner,$request->tid);
        //maybe need a return;
    }
}
