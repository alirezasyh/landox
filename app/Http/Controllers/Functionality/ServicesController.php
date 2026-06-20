<?php

namespace App\Http\Controllers\Functionality;

use App\Http\Controllers\Controller;
use App\Models\Services;
use App\Models\sms_templates;
use App\Repositories\ServicesRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServicesController extends Controller
{
    public function showPage(){
        $services = Services::where('user_id',Auth::user()->id)->orderBy('id','desc')->get();
        $templates = sms_templates::where('user_id',Auth::user()->id)->where('status',1)->orderBy('id','desc')->get();

        //$templates = Helper::checkSmsTemplates($templates);
        return view('pages.services',compact('services','templates'));
    }

    public function addService(Request $request){
        $owner = Auth::user();
        $service = ServicesRepository::addService($owner,$request->title,$request->describe);
        return back()->withErrors("خدمت با موفقیت اضافه شد. از این لحظه میتوانید در ثبت خرید از آن استفاده کنید.");
    }

    public function deleteFromService(Request $request){
        $owner = Auth::user();

        $res = ServicesRepository::deleteFromService($owner,$request->sid,$request->deletingUsers);

        return back()->withErrors("موارد درخواستی شما حذف شد.");
    }

    public function deleteFromServiceSingle($sid,$shopid){
        $owner = Auth::user();

        $serviceShop = ServicesRepository::deleteFromServiceSingle($owner,$sid,$shopid);
        return back()->withErrors("مورد درخواستی شما حذف شد.");
    }

    public function sendSmsToService(Request $request){
        $owner = Auth::user();

        $res = ServicesRepository::sendSmsToService($owner,$request->sms_template, $request->sid,$request->fields);

        return back()->withErrors("درخواست شما ارسال شد.");
    }

    public function deleteService(Request $request){
        $owner = Auth::user();

        $res = ServicesRepository::deleteService($owner,$request->sid);
        return back();//i added this line, need to test it
    }
}
