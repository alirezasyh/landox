<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Customers;
use App\Repositories\CustomersRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomersApiController extends Controller
{
    public function allCustomers(){
        $owner = auth('sanctum')->user();

        if (isset($request->sort_by_gender)){
            if ($request->sort_by_gender != 0){
                $customers = Customers::where('gender',$request->sort_by_gender)->where('user_id',$owner->id)->orderby('id','desc')->get();
            }else{
                $customers = Customers::where('user_id',$owner->id)->orderby('id','desc')->get();
            }

        }else{
            $customers = Customers::where('user_id',$owner->id)->orderby('id','desc')->get();
        }
        foreach ($customers as $key=>$customer){
            $owner = auth('sanctum')->user();

            $res = CustomersRepository::customerDetails($owner,$customer->id);
            $sum = $res[1];
            $count = $res[2];
            $profilePercent = $res[3];
            $last_order = $res[4];
            $customers[$key]->sum = $sum;
            $customers[$key]->count = $count;
            $customers[$key]->profile_percent = $profilePercent;
            $customers[$key]->last_order = $last_order;
        }
        return Helper::ApiResponse(1,"اطلاعات دریافت شد.",['customers'=>$customers]);
    }

    public function searchCustomers(Request $request){
        $search = Helper::toEnglishNum($request->search);
        $owner = auth('sanctum')->user();

        $res = CustomersRepository::search($owner,$search);
        return response(['status'=>1,'message'=>'fetched successful','data'=>['customers'=>$res[0],'templates'=>$res[1]]]);
    }

    public function customersSendSms(Request $request){
        $owner = auth('sanctum')->user();
        if($request->fields){
            $fields = json_decode($request->fields);
        }else{
            $fields = null;
        }
        $res = CustomersRepository::customersSendSms($owner,$request->user_phone,$request->sms_template,$fields);
        if ($res>20){
            return Helper::ApiResponse(1, "پیام با موفقیت ارسال شد.",[]);

        }else {
            return Helper::ApiResponse(0, "متاسفانه خطایی رخ داده است و پیام ارسال نشد. کد خطا:".$res,[]);
        }

    }

    public function customersAddShop(Request $request){
        $owner = auth('sanctum')->user();

        $msg = CustomersRepository::customersAddShop($owner,$request->cid,$request->price,$request->shopping_text,$request->services);
        return Helper::ApiResponse(1,$msg,[]);
    }
    public function deleteCustomer(Request $request){
        $cid = $request->cid;
        $all = $request->all;
        $owner = auth('sanctum')->user();

        CustomersRepository::deleteCustomer($owner,$cid,$all);
        return Helper::ApiResponse(1,"کاربر با موفقیت حذف شد.",[]);

    }
    public function customersUpdate(Request $request){
        $owner = auth('sanctum')->user();

        $customer = CustomersRepository::customersUpdate($owner,$request->cid,$request->name,$request->gender,$request->birthday);
        return Helper::ApiResponse(1,"کاربر ویرایش شد.",['customer'=>$customer]);
    }

    public function customerDetails($id){
        $owner = auth('sanctum')->user();

        $res = CustomersRepository::customerDetails($owner,$id);
        if($res[0]->birthday !== null && $res[0]->birthday !== "") {
            $res[0]->birthday = Carbon::createFromFormat("Y-m-d", $res[0]->birthday);
        }
        return Helper::ApiResponse(1,"اطلاعات دریافت شد",['customer'=>$res[0],'sum_purchases'=>$res[1],'count_purchases'=>$res[2],'profile_percent'=>$res[3],'last_purchase'=>$res[4],'purchases'=>$res[0]->shopping]);
    }
}
