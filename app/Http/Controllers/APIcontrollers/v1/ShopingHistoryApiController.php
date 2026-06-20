<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\shoping_history;
use App\Repositories\ShoppingHistoryRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopingHistoryApiController extends Controller
{
    public function allShoppingHistory(){
        $owner = auth('sanctum')->user();

        if (isset($request->sort_by_sms)){
            if ($request->sort_by_sms != 2){
                $shopping_histories = shoping_history::where('user_id',$owner->id)->where('sms',$request->sort_by_sms)->orderby('id','desc')->get();
            }else{
                $shopping_histories = shoping_history::where('user_id',$owner->id)->orderby('id','desc')->get();

            }

        }else{
            $shopping_histories = shoping_history::where('user_id',$owner->id)->orderby('id','desc')->get();
        }
        if (isset($request->sort_by_startPriceLower)){
            $this->requestedP = $request->sort_by_startPriceLower;
            $newCol = $shopping_histories->filter(function (shoping_history $value, int $key) {
                return $value->price < $this->requestedP;
            });
            $shopping_histories = $newCol->all();
        }
        if (isset($request->sort_by_startPriceHigher)){
            $this->requestedP = $request->sort_by_startPriceHigher;
            $newCol = $shopping_histories->filter(function (shoping_history $value, int $key) {
                return $value->price > $this->requestedP;
            });
            $shopping_histories = $newCol->all();
        }

        foreach ($shopping_histories as $key=>$sh){
            $shopping_histories[$key]->user=$sh->user;
        }
        return Helper::ApiResponse(1,'اطلاعات دریافت شد.',['purchases'=>$shopping_histories]);

    }

    public function deleteShopingHistory(Request $request){
        $owner = auth('sanctum')->user(); 

        $record = ShoppingHistoryRepository::deleteShopingHistory($owner,$request->sid);
        return Helper::ApiResponse(1,"تاریخچه خرید حذف شد.");
        //return redirect('shoppingHistory')->withErrors('رکورد مورد نظر حذف شد');
    }

    public function editShoppingHistory(Request $request){
        $owner = auth('sanctum')->user();

        $res = ShoppingHistoryRepository::editShoppingHistory($owner,$request->sid,$request->sms_status,$request->price);
        return Helper::ApiResponse(1,$res[0],['purchase'=>$res[1]]);
    }


    public function shopHistoryDetails($id){
        $owner = auth('sanctum')->user();

        $res = ShoppingHistoryRepository::shopHistoryDetails($owner,$id);

        $shopHistory = $res[0];
        $customer = $res[1];
        $serviceShops = $res[3];
       // $templates = $res[2];
        //$templates = Helper::checkSmsTemplates($templates);
        return Helper::ApiResponse(1,"جزییات تاریخچه خرید دریافت شد",['purchase'=>$shopHistory,'client'=>$customer,'services'=>$serviceShops]);
    }
}
