<?php

namespace App\Repositories;

use App\Helpers\Helper;
use App\Models\sms_templates;
use Illuminate\Support\Facades\Auth;
use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class SmsTemplatesRepository.
 */
class SmsTemplatesRepository extends BaseRepository
{
    /**
     * @return string
     *  Return the model
     */
    public function model()
    {
        //return YourModel::class;
    }

    public static function addTemplate($owner,$title,$text){
        Helper::setPayamakPanel();

        $tem = sms_templates::create([
            'user_id'=>$owner->id,
            'title'=>$title,
            'text'=>$text
        ]);
        Helper::sendToBot("اعلان سرور ".env("SMSSRV","sms1")."\nیک پترن جدید توسط کاربر:".$owner->phone." ایجاد شد.\n"."نام کاربر:".$owner->name."\n"."\nآیدی پترن:".$tem->id."\n"."\nعنوان پترن:".$title."\n"." متن پترن ایجاد شده:\n".$text);
        return $tem;
    }

    public static function sendSmsPattern($owner,$templateID,$to,$fields){
        $template = sms_templates::where('user_id',$owner->id)->where('status',1)->find($templateID);
        //$patternValues = [];
        $text = $template->text;
            if (isset($fields) && $fields !== null && $fields !== "") {
                foreach ($fields as $key => $value) {
                    $text = str_replace($key, $value, $template->text);
                }
            }
        $res = Helper::sendSimpleSms($owner,$to,$text);
        return $res;

        //$template_explode = explode("-",$template->title);

        
        /*Helper::setPayamakPanel();
        if (isset($fields)){
            foreach ($fields as $key=>$value)
            {
                array_push($patternValues,$value);
            }
        }

        $smsRest = Melipayamak::sms();
        if ($template_explode[2]>0){
            $smsRest->sendByBaseNumber($patternValues,$to,$template_explode[2]);
        }else{
            if (isset($fields)) {
                foreach ($fields as $key => $value) {
                    $template->text = str_replace($key, $value, $template->text);
                }
            }
            $resmsg = $smsRest->send($to,"50004001493781",$template->text,"false");
            $user = $owner;
            $user->balance = $user->balance-1;
            $user->save();
            if($resmsg>12){
                $msg="پیام با موفقیت ارسال شد.";
            }else{
                $msg="پیام متاسفانه ارسال نشد و در هنگام ارسال خطایی رخ داد";
            }
        }
        return $msg;*/
    }

    public static function editSmsTemplate($owner,$templateID,$title,$sms_text){
        $template = sms_templates::where('user_id',$owner->id)->where('status',1)->find($templateID);
        $template->title = $title;
        $template->text = $sms_text;
        $template->status = 0;
        $template->save();
        Helper::sendToBot("اعلان سرور ".env("SMSSRV","sms1")."\nیک پترن جدید توسط کاربر:".$owner->phone." ویرایش شد.\n"."نام کاربر:".$owner->name."\n"."\nآیدی پترن:".$template->id."\n"."متن جدید پترن:\n".$template->text);
        return $template;
    }

    public static function deleteSmsTemplates($owner,$templateID){
        $template = sms_templates::where('user_id',$owner->id)->find($templateID);
        $template->delete();
        return $template;
    }
}
