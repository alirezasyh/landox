<?php

namespace App\Http\Controllers\Functionality;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Automation;
use App\Models\Customers;
use App\Models\Services;
use App\Models\sms_templates;
use App\Repositories\AutomationRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutomationController extends Controller
{
    public function automationPage(){
        //$services = Services::where('user_id',Auth::user()->id)->orderBy('id','desc')->get();
        $templates = sms_templates::where('user_id',Auth::user()->id)->where('status',1)->orderby('id','desc')->get();
        $customers = Customers::where('user_id',Auth::user()->id)->orderby('id','desc')->get();
        $automations = Automation::where('user_id',Auth::user()->id)->orderby('id','desc')->get();
        return view('pages.automations',compact('automations','templates','customers'));

    }

    public function submitAutomation(Request $request){
        $automation = AutomationRepository::addAutomation(Auth::user(),$request->cid,$request->sms_template,$request->mydate,$request->mytime,$request->period,$request->fields,$request->customs);
        return back()->withErrors("ارسال اتوماتیک درخواستی شما اضافه شد.");
    }

    public function deleteAutomation($id){
        $res = AutomationRepository::deleteAutomation(Auth::user(),$id);

        if ($res){
            return back()->withErrors("با موفقیت حذف شد.");
        }else{
            return back()->withErrors("خطایی رخ داده است");
        }

    }
}
