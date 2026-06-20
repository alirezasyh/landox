<?php

namespace App\Repositories;

use App\Helpers\Helper;
use App\Models\Customers;
use App\Models\Group_user;
use App\Models\Groups;
use App\Models\sms_templates;
use Illuminate\Support\Facades\Auth;
use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class GroupsRepository.
 */
class GroupsRepository extends BaseRepository
{
    /**
     * @return string
     *  Return the model
     */
    public function model()
    {
        //return YourModel::class;
    }

    public static function addGroup($owner,$title,$describe){
        $group = Groups::create([
            'user_id'=>$owner->id,
            'title'=>$title,
            'describe'=>$describe
        ]);
        return $group;
    }

    public static function addUserToGroup($owner,$users,$groupID){
        $users = json_decode($users);

        foreach ($users as $user){
            Group_user::create([
                'user_id'=>$owner->id,
                'customer_id'=>$user->id,
                'group_id'=>$groupID
            ]);
        }
        return $users;
    }

    public static function sendSmsToGroup($owner,$templateID,$groupID,$fields){
        //$templateID = $request->sms_template;
        $smsText = sms_templates::find($templateID)->text;
        $users = Groups::where('user_id',$owner->id)->find($groupID);
        $users = $users->users;
        $to = [];
        $customers = new Customers();
        foreach ($users as $key=>$user){
            $customer = Customers::where('user_id',$owner->id)->find($user->customer_id);
            $customers[$key] = $customer;
            array_push($to,$customer->phone);
        }

        if (isset($fields)){
            $res = Helper::sendMultiSms($owner,$to,$smsText,$fields, $customers);
        }else{
            $res = Helper::sendSimpleSms($owner,$to,$smsText);
        }
        return $res;
    }
    public static function deleteFromGroup($owner,$gid,$users){
        $users=json_decode($users);

        foreach ($users as $u){
            //print_r($u);
            $gu = Group_user::where('user_id',$owner->id)->where('group_id',$gid)->where('customer_id',$u->id)->delete();
        }
        return $gu;
    }
    public static function deleteFromGroupSinge($owner,$groupID,$customerID){
        $gu = Group_user::where('user_id',$owner->id)->where('group_id',$groupID)->where('customer_id',$customerID)->delete();
        return $gu;
    }
    public static function deleteGroup($owner,$gid){
        Group_user::where('user_id',$owner->id)->where('group_id',$gid)->delete();
        $gp = Groups::where('user_id',$owner->id)->find($gid)->delete();
        return $gp;
    }
}
