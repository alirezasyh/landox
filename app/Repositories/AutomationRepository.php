<?php

namespace App\Repositories;

use App\Helpers\Helper;
use App\Models\Automation;
use App\Models\Customers;
use App\Models\sms_templates;
use Illuminate\Support\Facades\Auth;
use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class AutomationRepository.
 */
class AutomationRepository extends BaseRepository
{
    /**
     * @return string
     *  Return the model
     */
    public function model()
    {
        //return YourModel::class;
    }

    public static function addAutomation($user,$cid,$sms_template,$mydate,$mytime,$period,$fields,$customs){
        $exploded = explode("-",$mydate);
        if($exploded[0]<=2000){
            $mydate = Helper::toGreagorianCustom($mydate);
        }
        $customer = Customers::find($cid);
        $pattern = sms_templates::find($sms_template);
        $text = $pattern->text;

        $phone = $customer->phone;

        if (isset($fields)){
            if (isset($customs)){
                $customs = $customs;
            }else{
                $customs = [];
            }
            $counter = 0;
            $customsCounter = 0;
            foreach ($fields as $key=>$field){

                if ($field == "custom"){
                    $text = str_replace("{".$counter."}",$customs[$customsCounter],$text);
                    $customsCounter++;
                }else if ($field == "name"){
                    $text = str_replace("{".$counter."}",$customer->name,$text);
                }else if ($field == "phone"){
                    $text = str_replace("{".$counter."}",$customer->phone,$text);
                }else if ($field == "gender"){
                    $text = str_replace("{".$counter."}",$customer->gender,$text);
                }
                $counter++;
            }
        }

        $res = Helper::sendAutoSmsByTime($phone,$text,strtotime(Helper::toGreagorianCustom(Helper::toEnglishNum(str_replace("/","-",$mydate)))."T".$mytime.":00"),$period);
        if ($res<=20){
            return false;
        }

        $automation = Automation::create([
            'user_id'=> $user->id,
            'customer_id'=> $cid,
            'text'=> $text,
            'date'=> Helper::toEnglishNum($mydate),
            'time'=> $mytime,
            'period'=> $period,
            'sid'=> $res,
        ]);
        return $automation;
    }

    public static function deleteAutomation($user,$id){
        $automation = Automation::where('user_id',$user->id)->where("id",$id)->first();
        if ($automation){
            $res = Helper::deleteAutoSmsByTime($automation->sid);
            if ($res) {
                $automation->delete();
                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
}
