<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Groups;
use App\Repositories\GroupsRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GroupsApiController extends Controller
{
    public function allGroups(){
        $owner = auth('sanctum')->user();

        $groups = Groups::where('user_id',$owner->id)->orderBy('id','desc')->get();
        foreach ($groups as $key=>$gp){
            $groups[$key]->users_count = sizeof($gp->users);
            foreach($groups[$key]->users as $k=>$user){
                $groups[$key]->users[$k] = $user->user;
            }
        }
        return Helper::ApiResponse(1,"اطلاعات دریافت شد.",['groups'=>$groups]);
    }

    public function getGroup($id){
        $owner = auth('sanctum')->user();

        $group = Groups::where('user_id',$owner->id)->where('id',$id)->first();
        if ($group){
            //$group->clients = $group->users;
            return Helper::ApiResponse(1,"اطلاعات دریافت شد.",$group);
        }else{
            return Helper::ApiResponse(-1,"خطایی رخ داد!",[]);

        }
    }

    public function addGroup(Request $request){
        $owner = auth('sanctum')->user();

        $group = GroupsRepository::addGroup($owner,$request->title,$request->describe);

        return Helper::ApiResponse(1,'گروه جدید با موفقیت اضافه شد. میتوانید کاربران مد نظر خود را به آن اضافه کنید.',['group'=>$group]);
    }

    public function addUserToGroup(Request $request){
        $owner = auth('sanctum')->user();

        $users = GroupsRepository::addUserToGroup($owner,$request->users,$request->gid);
        return Helper::ApiResponse(1,"کاربران مورد نظر اضافه شدند",['customers'=>$users]);
    }

    public function sendSmsToGroup(Request $request){
        $templateID = $request->sms_template;
        $fields = json_decode($request->fields);
        $groupID = $request->gid;
        $owner = auth('sanctum')->user();
        //dd($fields);
        //die();

        $res = GroupsRepository::sendSmsToGroup($owner,$templateID,$groupID,$fields);

        return Helper::ApiResponse(1,"درخواست شما ارسال شد.",[$res]);

    }

    public function deleteFromGroup(Request $request){
        $owner = auth('sanctum')->user();

        $gu = GroupsRepository::deleteFromGroup($owner,$request->gid,$request->deletingUsers);

        return Helper::ApiResponse(1,"موارد درخواستی شما حذف شد.",['group_user'=>$gu]);
    }

    public function deleteFromGroupSinge($gid,$cid){
        $owner = auth('sanctum')->user();

        $gu = GroupsRepository::deleteFromGroupSinge($owner,$gid,$cid);
        return Helper::ApiResponse(1,"مورد درخواستی شما حذف شد.",['group_user'=>$gu]);
    }

    public function deleteGroup(Request $request){
        $owner = auth('sanctum')->user();

        $gp = GroupsRepository::deleteGroup($owner,$request->gid);
        return Helper::ApiResponse(1,"گروه حذف شد.",['group'=>$gp]);//missed i guess;
    }
}
