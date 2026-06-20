<?php

namespace App\Http\Controllers\Functionality;

use App\Http\Controllers\Controller;
use App\Models\Customers;
use App\Models\Groups;
use App\Models\sms_templates;
use App\Repositories\GroupsRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class GroupsController extends Controller
{
    public function showPage(){
        $groups = Groups::where('user_id',Auth::user()->id)->orderBy('id','desc')->get();
        $users = Customers::where('user_id',Auth::user()->id)->orderBy('id','desc')->get();
        foreach ($users as $key=>$u){
            if($u->gender==1){
                $users[$key]->avatar="svg/avatars/001-boy.svg";
            }elseif ($u->gender == 2){
                $users[$key]->avatar="svg/avatars/002-girl.svg";
            }else{
                $users[$key]->avatar="svg/avatars/blank.svg";
            }
            $users[$key]->value=$u->id;
        }
        $templates = sms_templates::where('user_id',Auth::user()->id)->where('status',1)->orderby('id','desc')->get();

        //$templates = Helper::checkSmsTemplates($templates);

        return view('pages.groups',compact('groups','users','templates'));
    }

    public function addGroup(Request $request){
        $owner = Auth::user();

        $group = GroupsRepository::addGroup($owner,$request->title,$request->describe);

        return back()->withErrors('گروه جدید با موفقیت اضافه شد. میتوانید کاربران مد نظر خود را به آن اضافه کنید.');
    }

    public function addUserToGroup(Request $request){
        $owner = Auth::user();

        $users = GroupsRepository::addUserToGroup($owner,$request->users,$request->gid);
        return back()->withErrors("کاربران مورد نظر اضافه شدند");
    }

    public function sendSmsToGroup(Request $request){
        $templateID = $request->sms_template;
        $fields = $request->fields;
        $groupID = $request->gid_sms;
        $owner = Auth::user();

        $res = GroupsRepository::sendSmsToGroup($owner,$templateID,$groupID,$fields);

        return back()->withErrors("درخواست شما ارسال شد.");

    }

    public function deleteFromGroup(Request $request){
        $owner = Auth::user();

        $gu = GroupsRepository::deleteFromGroup($owner,$request->gid,$request->deletingUsers);

        return back()->withErrors("موارد درخواستی شما حذف شد.");
    }

    public function deleteFromGroupSinge($gid,$cid){
        $owner = Auth::user();

        $gu = GroupsRepository::deleteFromGroupSinge($owner,$gid,$cid);
        return back()->withErrors("مورد درخواستی شما حذف شد.");
    }

    public function deleteGroup(Request $request){
        $owner = Auth::user();

        GroupsRepository::deleteGroup($owner,$request->gid);
        return back();//missed i guess;
    }
}
