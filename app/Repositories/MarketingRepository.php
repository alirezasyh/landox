<?php

namespace App\Repositories;

use App\Helpers\Helper;
use App\Models\Customers;
use App\Models\sms_marketing_history;
use App\Models\sms_templates;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class MarketingRepository.
 */
class MarketingRepository extends BaseRepository
{
    /**
     * @return string
     *  Return the model
     */
    public function model()
    {
        //return YourModel::class;
    }

    public static function submitMarketing($owner,$templateID,$title,$gender,$date,$age,$fields){

        $pattern_id = $templateID;
        $template = sms_templates::where('user_id',$owner->id)->where('status',1)->find($templateID);
        $text=$template->text;
        $sms_text = $text;

        switch ($gender){
            case 0:
                switch ($date){
                    case 0:
                        switch ($age){
                            case 0:
                                $users = Customers::where('user_id',$owner->id)->get();
                                break;
                            case 1:
                                $users = Customers::where('user_id',$owner->id)->whereDate('birthday','>=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                break;
                            case 2:
                                $users = Customers::where('user_id',$owner->id)->whereDate('birthday','>=',Carbon::now()->subYears(30)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                break;
                            case 3:
                                $users = Customers::where('user_id',$owner->id)->whereDate('birthday','>=',Carbon::now()->subYears(40)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(30)->format("Y-m-d"))->get();
                                break;
                            case 4:
                                $users = Customers::where('user_id',$owner->id)->whereDate('birthday','<=',Carbon::now()->subYears(40)->format("Y-m-d"))->get();
                                break;
                        }
                        break;
                    case 1:
                        switch ($age){
                            case 0:
                                $users = Customers::where('user_id',$owner->id)->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 1:
                                $users = Customers::where('user_id',$owner->id)->whereDate('birthday','>=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 2:
                                $users = Customers::where('user_id',$owner->id)->whereDate('birthday','>=',Carbon::now()->subYears(30)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 3:
                                $users = Customers::where('user_id',$owner->id)->whereDate('birthday','>=',Carbon::now()->subYears(40)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(30)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 4:
                                $users = Customers::where('user_id',$owner->id)->whereDate('birthday','<=',Carbon::now()->subYears(40)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                        }
                        break;
                }
                break;
            case 1:
                switch ($date){
                    case 0:
                        switch ($age){
                            case 0:
                                $users = Customers::where('user_id',$owner->id)->where('gender',1)->get();
                                break;
                            case 1:
                                $users = Customers::where('user_id',$owner->id)->where('gender',1)->whereDate('birthday','>=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                break;
                            case 2:
                                $users = Customers::where('user_id',$owner->id)->where('gender',1)->whereDate('birthday','>=',Carbon::now()->subYears(30)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                break;
                            case 3:
                                $users = Customers::where('user_id',$owner->id)->where('gender',1)->whereDate('birthday','>=',Carbon::now()->subYears(40)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(30)->format("Y-m-d"))->get();
                                break;
                            case 4:
                                $users = Customers::where('user_id',$owner->id)->where('gender',1)->whereDate('birthday','<=',Carbon::now()->subYears(40)->format("Y-m-d"))->get();
                                break;
                        }
                        break;
                    case 1:
                        switch ($age){
                            case 0:
                                $users = Customers::where('user_id',$owner->id)->where('gender',1)->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 1:
                                $users = Customers::where('user_id',$owner->id)->where('gender',1)->whereDate('birthday','>=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 2:
                                $users = Customers::where('user_id',$owner->id)->where('gender',1)->whereDate('birthday','>=',Carbon::now()->subYears(30)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 3:
                                $users = Customers::where('user_id',$owner->id)->where('gender',1)->whereDate('birthday','>=',Carbon::now()->subYears(40)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(30)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 4:
                                $users = Customers::where('user_id',$owner->id)->where('gender',1)->whereDate('birthday','<=',Carbon::now()->subYears(40)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                        }
                        break;
                }
                break;
            case 2:
                switch ($date){
                    case 0:
                        switch ($age){
                            case 0:
                                $users = Customers::where('user_id',$owner->id)->where('gender',2)->get();
                                break;
                            case 1:
                                $users = Customers::where('user_id',$owner->id)->where('gender',2)->whereDate('birthday','>=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                break;
                            case 2:
                                $users = Customers::where('user_id',$owner->id)->where('gender',2)->whereDate('birthday','>=',Carbon::now()->subYears(30)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                break;
                            case 3:
                                $users = Customers::where('user_id',$owner->id)->where('gender',2)->whereDate('birthday','>=',Carbon::now()->subYears(40)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(30)->format("Y-m-d"))->get();
                                break;
                            case 4:
                                $users = Customers::where('user_id',$owner->id)->where('gender',2)->whereDate('birthday','<=',Carbon::now()->subYears(40)->format("Y-m-d"))->get();
                                break;
                        }
                        break;
                    case 1:
                        switch ($age){
                            case 0:
                                $users = Customers::where('user_id',$owner->id)->where('gender',2)->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 1:
                                $users = Customers::where('user_id',$owner->id)->where('gender',2)->whereDate('birthday','>=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 2:
                                $users = Customers::where('user_id',$owner->id)->where('gender',2)->whereDate('birthday','>=',Carbon::now()->subYears(30)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 3:
                                $users = Customers::where('user_id',$owner->id)->where('gender',2)->whereDate('birthday','>=',Carbon::now()->subYears(40)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(30)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 4:
                                $users = Customers::where('user_id',$owner->id)->where('gender',2)->whereDate('birthday','<=',Carbon::now()->subYears(40)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                        }
                        break;
                }
                break;
        }

        if (isset($fields) ){
            foreach ($users as $user){
                foreach ($fields as $key => $value){

                    switch ($value){
                        case "name":
                            $sms_text = str_replace("{".$key."}",$user->name,$text);
                            break;
                        case "phone":
                            $sms_text = str_replace("{".$key."}",$user->phone,$text);
                            break;
                        case "gender":
                            if ($user->gender==1){
                                $newGender = "آقای";
                            }elseif($user->gender==2){
                                $newGender = "خانم";
                            }else{
                                $newGender = "";
                            }
                            $sms_text = str_replace("{".$key."}",$newGender,$text);
                            break;
                    }
                }
                $sms_text = str_replace("}","",$sms_text);
                $sms_text = str_replace("{","",$sms_text);
                //$explodedTitle = explode("-",$template->title);
                //if ($explodedTitle[2]>0){
                    //send using pattern
                //    $res = Helper::sendPatternSms($owner,$fields,$user->phone,$pattern_id);
                //}else{

                    //send simple
                    $res = Helper::sendSimpleSms($owner,$user->phone,$sms_text);
                //}
            }
        }else{
            $phones=[];
            foreach ($users as $user){
                array_push($phones,$user->phone);
            }
            //$explodedTitle = explode("-",$template->title);
            //if ($explodedTitle[2]>0){
                //send using pattern
            //    $res = Helper::sendPatternSms($owner,$fields,$phones,$pattern_id);
           // }else{

                //send simple
                $res = Helper::sendSimpleSms($owner,$phones,$sms_text);
           // }
        }




        if ($res>=20){
            $sms = 1;
        }else{
            $sms = 0;
        }


        $marketing = sms_marketing_history::create([
            'user_id'=>$owner->id,
            'title'=>$title,
            'text'=>$text,
            'count'=>sizeof($users),
            'sms'=>$sms,
            'sms_text'=>$sms_text,
        ]);
        return $marketing;
    }
}
