<?php

namespace App\Http\Controllers\Functionality;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Repositories\CustomersRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomersController extends Controller
{

    public function searchCustomers(Request $request){
        $search = Helper::toEnglishNum($request->search);
        $owner = Auth::user();

        $res = CustomersRepository::search($owner,$search);
        $customers = $res[0];
        $templates = $res[1];
        //$templates = Helper::checkSmsTemplates($templates);

        return view('pages.customers',compact('customers','templates'));
    }

    public function customersSendSms(Request $request){
        $owner = Auth::user();

        $res = CustomersRepository::customersSendSms($owner,$request->user_phone,$request->sms_template);
        return back()->withErrors($res);
    }

    public function customersAddShop(Request $request){
        $owner = Auth::user();
        $shopping_text = Helper::get_option($owner,"shopping_text");
        $msg = CustomersRepository::customersAddShop($owner,$request->cid,$request->price,$shopping_text,$request->addShopStatus,$request->services);

        return back()->withErrors($msg);
    }

    public function deleteCustomer(Request $request){
        $cid = $request->cid;
        $all = $request->all;
        $owner = Auth::user();

        CustomersRepository::deleteCustomer($owner,$cid,$all);
        return back();
    }


    public function customersUpdate(Request $request){
        $owner = Auth::user();

        $customer = CustomersRepository::customersUpdate($owner,$request->cid,$request->name,$request->gender,$request->birthday);

        return back()->withErrors('کاربر با موفقیت ویرایش شد.');
    }

    public function customerDetails($id){
        $owner = Auth::user();

        $res = CustomersRepository::customerDetails($owner,$id);
        $customer = $res[0];
        $sum = $res[1];
        $count = $res[2];
        $profilePercent = $res[3];
        $last_order = $res[4];
        $templates = $res[5];
        //$templates = Helper::checkSmsTemplates($templates);
        return view('single_pages.user',compact('customer','sum', 'count','profilePercent','last_order','templates'));
    }

}
