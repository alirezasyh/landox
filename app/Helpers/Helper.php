<?php
namespace App\Helpers;

use App\Models\Customers;
use App\Models\Options;
use App\Models\sms_templates;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use SmartRaya\IPPanelLaravel\Facades\IPPanel;
use Melipayamak;
use SoapClient;
use function Symfony\Component\Console\Input\isArray;
use function Webmozart\Assert\Tests\StaticAnalysis\isEmptyArray;

class Helper
{

    public static function get_option($owner,$key)
    {
        $option = Options::where('user_id',$owner->id)->where('key',$key)->first();
        if (!isset($option->id)){
            $option=Options::create([
               'user_id'=>$owner->id,
               'key'=>$key
            ]);
        }
        return $option->value;
    }

    public static function add_option($owner,$key,$value)
    {
        $option = Options::create([
            'user_id'=>$owner->id,
            'key'=>$key,
            'value'=>$value
        ]);
        return $option;
    }

    public static function set_option($owner,$key,$value)
    {
        $option = Options::where('user_id',$owner->id)->where('key',$key)->first();
        if (isset($option->id)){
            $option->value=$value;
            $option->save();
        }else{
            $option = Options::create([
                'user_id'=>$owner->id,
                'key'=>$key,
                'value'=>$value
            ]);
        }
        return $option->value;
    }

    public static function setToken($owner){
        $token = self::get_option($owner, 'sms_panel_token');
        config([
            'ippanel.api_key' => $token ?: config('integrations.ippanel.api_key'),
        ]);
    }

    public static function melipayamakCredentials($owner = null): array
    {
        $username = $owner ? trim((string) self::get_option($owner, 'sms_panel_username')) : '';
        $password = $owner ? trim((string) self::get_option($owner, 'sms_panel_password')) : '';

        if ($username === '') {
            $username = (string) config('integrations.melipayamak.username');
        }
        if ($password === '') {
            $password = (string) config('integrations.melipayamak.password');
        }

        return compact('username', 'password');
    }

    public static function setPayamakPanel($owner = null): void
    {
        $credentials = self::melipayamakCredentials($owner);
        config([
            'melipayamak.username' => $credentials['username'],
            'melipayamak.password' => $credentials['password'],
        ]);
    }

    public static function sendLine($owner = null): string
    {
        if ($owner) {
            $line = trim((string) self::get_option($owner, 'sms_panel_sendline'));
            if ($line !== '') {
                return $line;
            }
        }

        return (string) config('integrations.melipayamak.sender', '');
    }

    public static function sendAutoSmsByTime($to,$message,$date,$period)
    {
        self::setPayamakPanel();
        $smsRest = Melipayamak::sms('soap');
        $res = $smsRest->sendSchedule($to, self::sendLine(), $message."\n لغو11", "false",$date,$period);
        return $res;
    }

    public static function deleteAutoSmsByTime($sid){
        self::setPayamakPanel();
        $smsRest = Melipayamak::sms('soap');
        $res = $smsRest->removeSchedule($sid);
        return $res;
    }

    public static function sendSimpleSmsWithoutCosts($to,$message){

        self::setPayamakPanel();
        $smsRest = Melipayamak::sms('soap');
        $res = $smsRest->send($to, self::sendLine(), $message,"false");
        if (isset($res->string[0])){
            $res = $res->string[0];
        }


        if($res>12){
            $msg="پیام با موفقیت ارسال شد.";
        }elseif($res==-1000){
            $msg = "تنظیمات پیامک غیر فعال میباشد";
        }else{
            $msg="پیام متاسفانه ارسال نشد و در هنگام ارسال خطایی رخ داد";
        }

        return $msg;

    }

    public static function sendSimpleSms($owner,$to,$message){
            $user = User::find($owner->id);
            
            
            $len = iconv_strlen($message);
            //dd($len);
            $len = ceil($len/70);
            
            if(is_array($to)){
                $finalCount = sizeof($to)*$len;
                $user->balance = $user->balance - $finalCount;
            }else {
                $finalCount = 1*$len;
    
                $user->balance = $user->balance - $finalCount;
            }
            
            if($user->balance>=0){
                self::setPayamakPanel($owner);
                $smsRest = Melipayamak::sms('soap');
                $res = $smsRest->send($to, self::sendLine($owner), $message."\nلغو11","false");
                if (isset($res->string[0])){
                    $res = $res->string[0];
                }
    
    
                if($res>16){
                    $msg="پیام با موفقیت ارسال شد.";
                    
                    
                    $user->save();
                }elseif($res==-1000){
                    $msg = "تنظیمات پیامک غیر فعال میباشد";
                }else{
                    $msg="پیام متاسفانه ارسال نشد و در هنگام ارسال خطایی رخ داد";
                }
            }else{
                $msg = "اعتبار پیامکی شما کافی نیست!! لطفا برای ارسال پیامک ابتدا پنل خود را شارژ کنید.";
            }
        

        return $msg;

    }
    
    public static function formatNumberWithCommas($number) {
        $numStr = strval($number);
        $len = strlen($numStr);
        $result = '';
    
        for ($i = 0; $i < $len; $i++) {
            if ($i > 0 && ($len - $i) % 3 == 0) {
                $result .= ',';
            }
            $result .= $numStr[$i];
        }
    
        return $result;
    }

    public static function fixDefaultText($owner,Customers $user ,$price, $text=""){
        $price = self::formatNumberWithCommas($price);
        if ($text==""){
            $text = self::get_option($owner,"shopping_text");
        }
        $text = str_replace("{0}",$user->name,$text);
        $text = str_replace("{name}",$user->name,$text);

        $text = str_replace("{1}",$price,$text);
        $text = str_replace("{price}",$price,$text);

        $text = str_replace("{2}",$user->phone,$text);
        $text = str_replace("{phone}",$user->phone,$text);
        return $text;

    }

    public static function sendPatternSms($owner,$args, $to,$pid){
        $template = sms_templates::where('user_id',$owner->id)->where('status',1)->find($pid);

        $fields=$args;
        $patternValues = [];

        $template_explode = explode("-",$template->title);


            self::setPayamakPanel($owner);
            if(!is_array($args)){
                foreach ($fields as $key=>$value)
                {
                    array_push($patternValues,$value);
                }
            }else{
                $patternValues = $args;
            }

            $smsRest = Melipayamak::sms();
            if ($template_explode[2]>0){
                $smsRest->sendByBaseNumber($patternValues,$to,$template_explode[2]);
            }else{
                if(!is_array($args)){
                    foreach ($fields as $key=>$value)
                    {
                        $template->text = str_replace($key,$value,$template->text);
                    }
                }
                $resmsg = $smsRest->send($to, self::sendLine($owner), $template->text,"false");
                if($resmsg>12){
                    $msg="پیام با موفقیت ارسال شد.";
                }else{
                    $msg="پیام متاسفانه ارسال نشد و در هنگام ارسال خطایی رخ داد";
                }
            }

        $user = $owner;
        $len = iconv_strlen($template->text);
        $len = ceil($len/70);
        if(is_array($to)){
            $finalCount = sizeof($to)*$len;
            $user->balance = $user->balance - $finalCount;
        }else {
            $finalCount = 1*$len;

            $user->balance = $user->balance - $finalCount;
        }
        $user->save();


        return $msg;
    }


    public static function checkSmsTemplates($owner,$templates){
        $credentials = self::melipayamakCredentials($owner);
        if($credentials['password'] !== "") {
            ini_set("soap.wsdl_cache_enabled", "0");
            $client = new SoapClient("https://api.payamak-panel.com/post/SharedService.asmx?wsdl", array("encoding" => "UTF-8"));
            $data = array(
                "username" => $credentials['username'],
                "password" => $credentials['password'],
            );
            $res = $client->GetSharedServiceBody($data)->GetSharedServiceBodyResult;
            if(isset($res->ShareServiceBody)){
                $patterns = $res->ShareServiceBody;
            }else{
                $patterns = [];
            }
            foreach ($templates as $key => $tm) {
                $templates[$key]->status = 1;
                $titleExplode = explode("-", $tm->title);
                foreach ($patterns as $r) {
                    if ($r->BodyID == $titleExplode[2]) {
                        if ($r->BodyStatus == 1) {
                            $templates[$key]->status = 1;
                        } else {
                            $templates[$key]->status = 0;
                        }
                    }
                }
            }
        }
        return $templates;
    }

    public static function toEnglishNum($string){

        $string = str_replace("۱","1",$string);
        $string = str_replace("۲","2",$string);
        $string = str_replace("۳","3",$string);
        $string = str_replace("۴","4",$string);
        $string = str_replace("۵","5",$string);
        $string = str_replace("۶","6",$string);
        $string = str_replace("۷","7",$string);
        $string = str_replace("۸","8",$string);
        $string = str_replace("۹","9",$string);
        $string = str_replace("۰","0",$string);

        return $string;
    }

    public static function toGreagorianCustom($date){

        $date = str_replace("/","-",$date);


        if($date !== null && $date !=="") {
            $date = self::toEnglishNum($date);
            $date = explode("-",$date);
            $newDate = \Morilog\Jalali\CalendarUtils::toGregorian($date[0], $date[1], $date[2]);
            return $newDate[0] . "-" . $newDate[1] . "-" . $newDate[2];
        }else{
            return $date;
        }
    }

    public static function toJalaliCustom($date){
        if ($date == null || $date == ""){
            return "";
        }
        $date = self::toEnglishNum($date);

        $date = explode("-",$date);
        $newDate = \Morilog\Jalali\CalendarUtils::toJalali($date[0], $date[1], $date[2]);
        return $newDate[0]."-".$newDate[1]."-".$newDate[2];
    }

    public static function sendMultiSms($owner,$to,$message,$args=[],Customers $customers = null){
        $user = User::find($owner->id);
        $len = iconv_strlen($message);
        $len = ceil($len/70);
        if(is_array($to)){
            $finalCount = $final*$len;
            $user->balance = $user->balance - $finalCount;
        }else {
            $finalCount = 1*$len;

            $user->balance = $user->balance - $finalCount;
        }
        if($user->balance>=0){
        self::setPayamakPanel($owner);
         if(is_object($args)){
             //die();
            $args = (array) $args;    
         }
        if (sizeof($args) == 0){
            if (is_array($message)){
                $branch = Melipayamak::branch();
                foreach($message as $key=>$m){
                    $message[$key]=$m."\nلغو11";
                }
                $res = $branch->sendMultipleSms($to, self::sendLine($owner), $message, false,"");
            }else{
                self::sendSimpleSms($owner,$to,$message);
            }
            $final = count($to);

        }else{
            $credentials = self::melipayamakCredentials($owner);
            $sendLine = self::sendLine($owner);
            $messages = [];
            $to2 = [];
            $from = [];
            //dd($args); 
            foreach (json_decode($customers) as $customer){

                $newText = $message."\nلغو11";
                
                foreach ($args as $key => $arg){
                    switch ($arg){
                        case "name":
                            $newText = str_replace("{".$key."}",$customer->name,$newText);
                            break;
                        case "phone":
                            $newText = str_replace("{".$key."}",$customer->phone,$newText);
                            break;
                        case "gender":
                            $newText = str_replace("{".$key."}",$customer->gender,$newText);
                            break;
                    }
                }
                $newText = str_replace("}","",$newText);
                $newText = str_replace("{","",$newText);
                array_push($messages,$newText);
                array_push($to2,$customer->phone);
                array_push($from,$sendLine);
            }
            $final = count($to2);

            ini_set("soap.wsdl_cache_enabled",0);
            $sms = new SoapClient("https://api.payamak-panel.com/post/Send.asmx?wsdl",array("encoding"=>"UTF-8"));
            $data = array(
                "username" => $credentials['username'],
                "password" => $credentials['password'],
                "to"=>$to2,
                "from"=>$sendLine,
                "text"=>$messages,
                "isflash"=>false,
                "udh"=> ""
            );
            $result = $sms->SendMultipleSMS($data)->SendMultipleSMSResult;

        }
        
        //$owner->balance = $owner->balance-$final;
        $user->save();
        }else{
            return "اعتبار پیامکی شما برای این ارسال کافی نمی باشد!! لطفا برای انجام درخواست ابتدا پنل خود را شارژ کنید.";
        }
    }

    public static function checkUserValidation(User $user){
        if ($user->status == 0){
            return false;
        }

        if (Carbon::now()->diffInDays(Carbon::createFromFormat("Y-m-d",$user->ex_date))<=0){
            return false;
        }

        return true;
    }

    public static function sendToBot($message){
        if (!config('integrations.telegram.enabled')) {
            return;
        }

        $url = config('integrations.telegram.webhook_url');
        $apiKey = config('integrations.telegram.webhook_api_key');
        $token = config('integrations.telegram.bot_token');
        $chatId = config('integrations.telegram.chat_id');

        if (!$url || !$apiKey || !$token || !$chatId) {
            return;
        }

        file_get_contents($url.'?apikey='.urlencode($apiKey).'&token='.urlencode($token).'&user='.urlencode($chatId).'&message='.urlencode($message));
    }

    public static function calculateScore($owner,$user,$price = 0){
        $type = self::get_option($owner,'score_type');
        switch ($type){
            case "d10":
                $score = $price / 10;
                $user->score = $score;
                $user->save();
                break;

            case "d100":
                $score = $price / 100;
                $user->score = $score;
                $user->save();
                break;

            case "d1000":
                $score = $price / 1000;
                $user->score = $score;
                $user->save();
                break;

            case "s5":
                $score = 5;
                $user->score = $score;
                $user->save();
                break;

            case "s10":
                $score = 10;
                $user->score = $score;
                $user->save();
                break;

            case "s15":
                $score = 15;
                $user->score = $score;
                $user->save();
                break;
            case "s20":
                $score = 20;
                $user->score = $score;
                $user->save();
                break;
        }
    }

    public static function ApiResponse($status,$message,$data=[]){
        if ($status==1){
            $statusCode=200;
        }elseif ($status == -1){
            $statusCode=403;
        }else{
            $statusCode=500;
        }
        return response(['status'=>$status,'message'=>$message,'data'=>$data],$statusCode);
    }


}
