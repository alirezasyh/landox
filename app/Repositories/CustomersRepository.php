<?php

namespace App\Repositories;

use App\Helpers\Helper;
use App\Models\Customers;
use App\Models\service_shop;
use App\Models\shoping_history;
use App\Models\sms_templates;
use Illuminate\Support\Facades\Auth;
use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class CustomersRepository.
 */
class CustomersRepository extends BaseRepository
{
    /**
     * @return string
     *  Return the model
     */
    public function model()
    {
        //return YourModel::class;
    }

    public static function search($owner,$search){
        $customers = Customers::where('name','LIKE','%'.$search.'%')
            ->where('user_id',$owner->id)
            ->orWhere('phone','LIKE','%'.$search.'%')
            ->get();
        $templates = sms_templates::where('user_id',$owner->id)->where('status',1)->orderby('id','desc')->get();
        return [$customers,$templates];
    }

    public static function customersSendSms($owner,$phone,$text,$fields = null){
        $to = Helper::toEnglishNum($phone);
        $user = Customers::where('phone',$to)->first();
        $template = sms_templates::find($text);
        $sms_text = $template->text;
        if($fields !== null){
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
                
        }
        if($template){
            $res = Helper::sendSimpleSms($owner,$to,$sms_text);
        }else{
            $res = "قالب مورد نظر یافت نشد.";
        }
        return $res;
    }

    public static function customersAddShop($owner,$customerID,$price,$shopping_text,$addShopStatus,$services = null){
        $user = Customers::where('user_id',$owner->id)->find($customerID);
        $text = Helper::fixDefaultText($owner,$user,$price, $shopping_text);
        $addShopStatus = (int)$addShopStatus;
        //$price = $price;
        $shop = shoping_history::create([
            'user_id'=>$owner->id,
            'customer_id'=>$customerID,
            'price'=>$price,
            'sms_text'=>$text
        ]);
        if(Helper::get_option($owner,'score_state')=="on"){
            Helper::calculateScore($owner,$user,$price);
        }

        if ($addShopStatus == 1){
            Helper::sendSimpleSms($owner,$user->phone,$text);

            //update shop history sms state
            $shop->sms=1;
            $shop->save();
            $msg="ثبت خرید انجام شد و اس ام اس خرید نیز ارسال شد.";
        }else{

            $msg="ثبت خرید با موفقیت انجام شد.";

        }
        if (isset($services) && $services !== null) {
            foreach (json_decode($services) as $service) {
                service_shop::create([
                    'user_id'=>$owner->id,
                    'service_id' => $service->id,
                    'shop_id' => $shop->id
                ]);
            }
            $msg .= "خدمات درخواستی نیز به سفارش اضافه شد.";
        }
        return $msg;
    }
    public static function deleteCustomer($owner,$customerID,$all=false){
        $customer = Customers::where('user_id',$owner->id)->find($customerID);
        $customer->delete();

        if($all){
            shoping_history::where('customer_id',$customerID)->delete();
        }
        return true;
    }
    public static function customersUpdate($owner,$customerID,$name,$gender,$birthday){
        $customer = Customers::where('user_id',$owner->id)->find($customerID);
        $customer->name=$name;
        $customer->gender=$gender;
        if ($birthday !== "" && $birthday !== null) {
            $customer->birthday = Helper::toGreagorianCustom($birthday);
        }
        $customer->save();
        return $customer;
    }

    public static function customerDetails($owner,$id){
        $customer = Customers::where('user_id',$owner->id)->find($id);
        $last_order = shoping_history::where('user_id',$owner->id)->where('customer_id',$id)->orderby('id','desc')->first();
        if($last_order)
            $last_order = Helper::toJalaliCustom(explode(" ",$last_order->created_at)[0]);
        //print_r($customer->shopping);
        //die();
        $sum = 0;
        $count = 0;
        $profilePercent = 0;
        foreach ($customer->shopping as $c){
            $sum += $c->price;
            $count += 1;
        }
        if ($customer->name != "" && $customer->name != null){
            $profilePercent += 33;
        }
        if ($customer->birthday != "" && $customer->birthday != null){
            $profilePercent += 33;
        }
        if ($customer->gender != "" && $customer->gender != null && $customer->gender != 3){
            $profilePercent += 33;
        }
        if ($profilePercent == 99){
            $profilePercent = 100;
        }
        $templates = sms_templates::where('user_id',$owner->id)->where('status',1)->orderby('id','desc')->get();
        return [$customer,$sum,$count,$profilePercent,$last_order,$templates];
    }
}
