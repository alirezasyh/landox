<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Customers;
use App\Models\Device;
use App\Models\Groups;
use App\Models\Services;
use App\Models\shoping_history;
use App\Models\sms_marketing_history;
use App\Models\sms_templates;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Melipayamak;
use Morilog\Jalali\Jalalian;
use SoapClient;

class PageController extends Controller
{
    public function settingsPage(){
        $owner = Auth::user();
        if (Helper::get_option($owner,'sms_panel_type') == "ippanel"){
            $lines = (new IPPANEL)->getLines();
            $lines = json_decode($lines);
            $sender = Helper::get_option($owner,'sms_panel_sendline');
        }elseif(Helper::get_option($owner,'sms_panel_type') == "payamakpanel") {
            Helper::setPayamakPanel();
            $smsRest = Melipayamak::sms();
            $lines = json_decode($smsRest->getNumbers())->Data;
        }else{
                $lines="";
            }

        if (Helper::get_option($owner,'sms_panel_type')=="ippanel"){
            Helper::setToken();
            $credit = IPPanel::getCredit();
        }elseif (Helper::get_option($owner,'sms_panel_type')=="payamakpanel"){

            $credit = json_decode($smsRest->getCredit())->Value;

        }else{
            $credit = 0;
        }
        //print_r($lines[0]);
        //die();
        $devices = Device::where('user_id',Auth::user()->id)->get();
        return view('pages.settings',compact('lines','credit','devices'));
    }

    public function marketingPage(Request $request){
        if (isset($request->sort_by_sms)){
                if ($request->sort_by_sms != 2){
                    $marketingRecords = sms_marketing_history::where('sms',$request->sort_by_sms)->where('user_id',Auth::user()->id)->orderby('id','desc')->get();
                }else{
                    $marketingRecords = sms_marketing_history::where('user_id',Auth::user()->id)->orderby('id','desc')->get();
                }
            }else{
            $marketingRecords = sms_marketing_history::where('user_id',Auth::user()->id)->orderby('id','desc')->get();
            }
        $templates = sms_templates::where('user_id',Auth::user()->id)->where('status',1)->orderby('id','desc')->get();

        //$templates = Helper::checkSmsTemplates($templates);

        return view('pages.marketing',compact('marketingRecords','templates'));
    }

    public function customersPage(Request $request){
        if (isset($request->sort_by_gender)){
            if ($request->sort_by_gender != 0){
                $customers = Customers::where('gender',$request->sort_by_gender)->where('user_id',Auth::user()->id)->orderby('id','desc')->get();
            }else{
                $customers = Customers::where('user_id',Auth::user()->id)->orderby('id','desc')->get();
            }

        }else{
            $customers = Customers::where('user_id',Auth::user()->id)->orderby('id','desc')->get();
        }
        $templates = sms_templates::where('user_id',Auth::user()->id)->where('status',1)->orderby('id','desc')->get();

        //$templates = Helper::checkSmsTemplates($templates);

        return view('pages.customers',compact('customers','templates'));
    }

    public $requestedP;

    public function shoppingHistoryPage(Request $request){
        if (isset($request->sort_by_sms)){
            if ($request->sort_by_sms != 2){
                $shopping_histories = shoping_history::where('user_id',Auth::user()->id)->where('sms',$request->sort_by_sms)->orderby('id','desc')->get();
            }else{
                $shopping_histories = shoping_history::where('user_id',Auth::user()->id)->orderby('id','desc')->get();

            }

        }else{
            $shopping_histories = shoping_history::where('user_id',Auth::user()->id)->orderby('id','desc')->get();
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

        //$shopping_histories = shoping_history::orderby('id','desc')->get();
        return view('pages.shoppingHistory',compact('shopping_histories'));
    }

    public function smsTemplatesPage(){
        $templates = sms_templates::where('user_id',Auth::user()->id)->orderby('id','desc')->get();


        //$templates = Helper::checkSmsTemplates($templates);

        return view('pages.smsTemplates',compact('templates'));
    }

    public function profilePage(){
        return view('pages.profile');
    }

    public function overviewPage(){
        $customers = Customers::where('user_id',Auth::user()->id)->count();
        $shops = shoping_history::where('user_id',Auth::user()->id)->count();
        $groups = Groups::where('user_id',Auth::user()->id)->count();
        $services = Services::where('user_id',Auth::user()->id)->count();

        $allShops = shoping_history::where('user_id',Auth::user()->id)->get();
        $totalSum=0;
        $monthSum=0;
        foreach ($allShops as $a){
            $totalSum += $a->price;
            if (explode("-",Helper::toJalaliCustom(explode(" ",$a->created_at)[0]))[1]==Jalalian::now()->format("m")){
                $monthSum += $a->price;
            }
        }

        return view('pages.overview',compact('customers','shops','groups','services','totalSum','monthSum'));
    }

    public function birthdaysPage(){
        $customers = Customers::where('user_id',Auth::user()->id)->get();
        foreach ($customers as $key=>$user){
            if (!Carbon::create($user->birthday)->isBirthday()){
                unset($customers[$key]);
            }else{
                $customers[$key]->totalShopping=sizeof($user->shopping);
                $sum=0;
                foreach ($user->shopping as $s){
                    $sum+=$s->price;
                }
                $customers[$key]->sumShopping=$sum;

            }
        }

        return view('pages.birthdays',compact('customers'));
    }


    public function analyzePage(Request $request){

        $Customers=Customers::where('user_id',Auth::user()->id)->get();
        $badestCustomers=[];
        $shopperThisMonth = [];
        $shopperThreeMonth = [];
        $byShopCount = [];

        foreach ($Customers as $key=>$bc){
            if (sizeof($bc->shopping)<1){
                array_push($badestCustomers,$bc);
            }
            foreach ($bc->shopping as $userShops){

                if (explode("-",Helper::toJalaliCustom(explode(" ",$userShops->created_at)[0]))[1]==Jalalian::now()->format("m")){
                        array_push($shopperThisMonth,$bc);
                }

                $main =Carbon::createFromFormat("Y-m-d",$userShops->created_at->format('Y-m-d'));

                //if (Jalalian::fromFormat("Y-m-d",Helper::toJalaliCustom(explode(" ",$userShops->created_at)[0]))->toCarbon()->diffInMonths(Jalalian::now()->toCarbon())<=3){
                if (Carbon::createFromFormat("Y-m-d",$userShops->created_at->format('Y-m-d'))->diffInMonths(Carbon::now())>=3){
                    array_push($shopperThreeMonth,$bc);
                }


            }
            $byShopCount[$key]['count']=sizeof($bc->shopping);
            $byShopCount[$key]['customer']=$bc;

        }

        $bestShoppers = collect($byShopCount)->sortBy('count')->reverse()->filter(function ($data){
            if ($data['count']>=1){
                return $data;
            }else{
                return null;
            }
        })->toArray();

        $bestShoppersShopCount = [];
        $bestShoppersShopName = [];

        foreach ($bestShoppers as $bs){
            array_push($bestShoppersShopCount,$bs['count']);
            array_push($bestShoppersShopName,$bs['customer']->name);
        }

        $services =Services::where('user_id',Auth::user()->id)->get();
        $byCountServices = [];
        foreach ($services as $key=>$s){
            $byCountServices[$key]['count']=sizeof($s->shops);
            $byCountServices[$key]['service']=$s;
        }

        $bestServices = collect($byCountServices)->sortBy('count')->reverse()->toArray();
        $badestServices = collect($byCountServices)->sortBy('count')->reverse()->reverse()->toArray();


        return view('pages.analyze',compact('badestCustomers','bestShoppers','shopperThisMonth','shopperThreeMonth','bestServices','badestServices','bestShoppersShopCount','bestShoppersShopName'));
    }


}
