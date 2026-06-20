<?php

namespace App\Http\Controllers\Functionality;

use App\Http\Controllers\Controller;
use App\Repositories\ShoppingHistoryRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopingHistoryController extends Controller
{
    public function deleteShopingHistory(Request $request){
        $owner = Auth::user();

        $record = ShoppingHistoryRepository::deleteShopingHistory($owner,$request->sid);

        //return redirect('shoppingHistory')->withErrors('رکورد مورد نظر حذف شد');
    }

    public function editShoppingHistory(Request $request){
        $owner = Auth::user();

        $res = ShoppingHistoryRepository::editShoppingHistory($owner,$request->sid,$request->sms_status,$request->price);
        return back()->withErrors($res[0]);
    }


    public function shopHistoryDetails($id){
        $owner = Auth::user();

        $res = ShoppingHistoryRepository::shopHistoryDetails($owner,$id);

        $shopHistory = $res[0];
        $customer = $res[1];
        $templates = $res[2];
        //$templates = Helper::checkSmsTemplates($templates);
        return view('single_pages.shop_history',compact('shopHistory','customer','templates'));
    }

}
