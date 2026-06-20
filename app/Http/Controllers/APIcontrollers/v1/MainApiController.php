<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Customers;
use App\Models\Groups;
use App\Models\service_shop;
use App\Models\client_requests;
use App\Models\Services;
use App\Models\shoping_history;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class MainApiController extends Controller
{
    public function  analitycsApi(){
        $owner = auth('sanctum')->user();

        $Customers=Customers::where('user_id',$owner->id)->get();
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
        $bestShoppersNew = [];
        foreach ($bestShoppers as $bs){
            array_push($bestShoppersShopCount,$bs['count']);
            array_push($bestShoppersShopName,$bs['customer']->name);
            array_push($bestShoppersNew,$bs);
        }

        $services =Services::where('user_id',$owner->id)->get();
        $byCountServices = [];
        foreach ($services as $key=>$s){
            $byCountServices[$key]['count']=sizeof($s->shops);
            $byCountServices[$key]['service']=$s;
        }

        $bestServices = collect($byCountServices)->sortBy('count')->reverse()->toArray();
        $badestServices = collect($byCountServices)->sortBy('count')->reverse()->reverse()->toArray();

        $bestServicesNew = [];
        $badestServicesNew = [];

        foreach ($bestServices as $bs){
            array_push($bestServicesNew,$bs);
        }
        foreach ($badestServices as $bs){
            array_push($badestServicesNew,$bs);
        }


        //return view('pages.analyze',compact('badestCustomers','bestShoppers','shopperThisMonth','shopperThreeMonth','bestServices','badestServices','bestShoppersShopCount','bestShoppersShopName'));
        return Helper::ApiResponse(1,"اطلاعات دریافت شد.",[
            'badestCustomers'=>$badestCustomers,
            'bestShoppers'=>$bestShoppersNew,
            'shopperThreeMonth'=>$shopperThreeMonth,
            'shopperThisMonth'=>$shopperThisMonth,
            'bestServices'=>$bestServicesNew,
            'badestServices'=>$badestServicesNew,
            'bestShoppersShopCount'=>$bestShoppersShopCount,
            'bestShoppersShopName'=>$bestShoppersShopName
        ]);
    }

    public function overviewApi(){
        $owner = auth('sanctum')->user();

        $customers = Customers::where('user_id',$owner->id)->count();
        $shops = shoping_history::where('user_id',$owner->id)->count();
        $groups = Groups::where('user_id',$owner->id)->count();
        $services = Services::where('user_id',$owner->id)->count();

        $allShops = shoping_history::where('user_id',$owner->id)->get();
        $totalSum=0;
        $monthSum=0;
        foreach ($allShops as $a){
            $totalSum += $a->price;
            if (explode("-",Helper::toJalaliCustom(explode(" ",$a->created_at)[0]))[1]==Jalalian::now()->format("m")){
                $monthSum += $a->price;
            }
        }

        //return view('pages.overview',compact('customers','shops','groups','services','totalSum','monthSum'));
        return Helper::ApiResponse(1,'اطلاعات دریافت شد.',['customers'=>$customers,'shops'=>$shops,'groups'=>$groups,'services'=>$services,'totalSum'=>$totalSum,'monthSum'=>$monthSum]);
    }

    public function BirthdayList(){
        $owner = auth('sanctum')->user();

        $customers = Customers::where('user_id',$owner->id)->get();
        $list = [];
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
                array_push($list,$customers[$key]);

            }
        }

        //return view('pages.birthdays',compact('customers'));
        return Helper::ApiResponse(1,"لیست دریافت شد.",['birthdaylist'=>$list]);
    }

    public function getCustomersByAge(){
        $owner = auth('sanctum')->user();

        $ranges = [ // the start of each age-range.
            '18-24' => 18,
            '25-35' => 25,
            '36-45' => 36,
            '46+' => 46
        ];

        $output = Customers::where('user_id',$owner->id)->get()
            ->map(function ($user) use ($ranges) {
                $age = Carbon::parse($user->birthday)->age;
                foreach($ranges as $key => $breakpoint)
                {
                    if ($breakpoint >= $age)
                    {
                        $user->range = $key;
                        break;
                    }
                }

                return $user;
            })
            ->mapToGroups(function ($user, $key) {
                return [$user->range => $user];
            })
            ->map(function ($group) {
                return count($group);
            })
            ->sortKeys();
        $index=0;
        $colors = ['#00A3FF', '#50CD89', '#E4E6EF',"#dc10b9"];
        $finalColors = [];
        $ranges = [];
        $counts=[];
        foreach ($output as $key=>$o){
            array_push($ranges,$key."سال");
            array_push($counts,$o);
            array_push($finalColors,$colors[$index]);
            $index++;
        }
        //return response(['ranges'=>$ranges,'counts'=>$counts,'colors'=>$finalColors]);
        return Helper::ApiResponse(1,"اطلاعات دریافت شد.",[
            'ranges'=>$ranges,
            'counts'=>$counts,
            'colors'=>$finalColors
        ]);
    }

    public function getCustomersByGender(){
        $owner = auth('sanctum')->user();

        $customers = Customers::where('user_id',$owner->id)->get()->groupBy(function($data) {
            return $data->gender;
        });
        $genders = ["آقا","خانم","نامشخص"];
        $counter = [];
        foreach ($customers as $key=>$customer){
            array_push($counter,sizeof($customer));
        }
        if (!isset($counter[2])){
            $counter[2]=0;
        }
        if (!isset($counter[1])){
            $counter[1]=0;
        }
        if (!isset($counter[0])){
            $counter[0]=0;
        }

        //return response(['genders'=>$genders,'counts'=>$counter]);
        return Helper::ApiResponse(1,"اطلاعات دریافت شد.",['genders'=>$genders,'counts'=>$counter]);
    }

    public function getMainChart(){
        $owner = auth('sanctum')->user();

        $all_this_year = shoping_history::where('user_id',$owner->id)->get()->groupBy(function($date) {
            return Carbon::parse($date->created_at)->format('F');
        });

        $months=[];
        $sums=[];
        foreach ($all_this_year as $key=>$value){
            //$all_this_year[$key]=sizeof($value);
            $sum=0;
            foreach ($value as $v){
                $sum+=$v->price;
            }
            array_push($months,$key);
            array_push($sums,$sum);
        }
        //return response(['months'=>$months,'sums'=>$sums]);
        return Helper::ApiResponse(1,'اطلاعات دریافت شد.',['months'=>$months,'sums'=>$sums]);
    }

    public function getActivity(){
        $Customers = Customers::orderBy('created_at', 'DESC')->get();
        $shoping_history = shoping_history::orderBy('created_at', 'DESC')->get();

        $merged = $shoping_history->merge($Customers);
        $sorted = $merged->sortByDesc('created_at');
        $results = $sorted->take(10);
        $list = [];
        foreach($results as $res){
            array_push($list,$res);
        }
        return Helper::ApiResponse(1,'اطلاعات دریافت شد.',['activities'=>$list]);

    }

    public function addCustomerStep1(Request $request){
        $request->phone = Helper::toEnglishNum($request->phone);
        $owner = auth('sanctum')->user();
        $user=Customers::where('user_id',$owner->id)->where('phone',$request->phone)->first();

        if (isset($user->id)){
            if(isset($user->birthday) && $user->birthday !== ""){
                $user->birthday = Helper::toJalaliCustom($user->birthday);
            }

            return Helper::ApiResponse(1,'اطلاعات دریافت شد.',['user'=>$user]);
        }else{
            $user=Customers::create([
                'user_id'=>$owner->id,
                'phone'=>$request->phone
            ]);
            if ($owner->is_welcome_verified == 1) {
                Helper::sendSimpleSms($owner,$request->phone, Helper::get_option($owner,'welcome_sms'));
            }

            return Helper::ApiResponse(0,"کاربر جدید ثبت شد.",['user'=>$user]);
        }
    }

    public function addCustomerStep2(Request $request){
        $owner = auth('sanctum')->user();

        $user=Customers::where('user_id',$owner->id)->where('id',$request->cid)->first();
        $user->name = $request->name;
        $user->gender = $request->gender;
        if(isset($request->birthday) && $request->birthday!== "" && $request->birthday!== null){
            $user->birthday = Helper::toGreagorianCustom($request->birthday);
        }
        $user->save();
        return Helper::ApiResponse(1,'اطلاعات بروز شد.',['user'=>$user]);
    }

    public function addCustomerStep3(Request $request){
        $owner = auth('sanctum')->user();

        $state=$request->state;
        //$state=$request->shopping_status;
        if($request->price != null && $request->price !== ""){
        $price = $request->price;
        }else{
            $price = 0;
        }
        
        $sms_text = Helper::get_option($owner,'shopping_text');
        $user=Customers::where('user_id',$owner->id)->where('id',$request->cid)->first();
        $msg="ثبت انجام شد اما خریدی برای کاربر ثبت نشد.";

        if($state != 1){
            $shop = shoping_history::create([
                'user_id'=>$owner->id,
                'customer_id'=>$user->id,
                'price'=>$price,
                'sms_text'=>$sms_text
            ]);
            if(Helper::get_option($owner,'score_state')=="on"){
                Helper::calculateScore($owner,$user,$price);
            }

            $msg="ثبت خرید نیز با موفقیت انجام شد.";
            if ($state == 2){
                //send sms
                if ($owner->is_shopping_verified == 1) {
                    Helper::sendSimpleSms($owner,$user->phone, Helper::fixDefaultText($owner,$user, $price, $sms_text));
                    $shop->sms=1;
                    $shop->save();
                    $msg="ثبت خرید انجام شد و اس ام اس خرید نیز ارسال شد.";
                }else{
                    $shop->sms=0;
                    $shop->save();
                    $msg="ثبت خرید انجام شد و اس ام اس خرید بدلیل عدم تایید متن پیامک توسط ادمین ارسال نشد.";
                }
                //update shop history sms state

            }
            if (isset($request->services) && $request->services !== null && $request->services !== ""){
                foreach (json_decode($request->services) as $service){
                    service_shop::create([
                        'user_id'=>$owner->id,
                        'service_id'=>$service->id,
                        'shop_id'=>$shop->id
                    ]);
                }
                $msg.="خدمات درخواستی نیز به سفارش اضافه شد.";
            }
        }
        if($shop){
            return Helper::ApiResponse(1,$msg,['shop'=>$shop]);
        }else{
            return Helper::ApiResponse(1,$msg,[]);
        }
        
    }
    
    public function addUserRequest(Request $request){
        $owner = auth('sanctum')->user();
        $req = client_requests::create([
            'user_id'=>$owner->id,
            'title'=>$request->title,
            'text'=>$request->text,
            ]);
            if($req){
                 Helper::sendToBot("اعلان سرور sms1\nیک درخواست جدید توسط کاربر:".$owner->phone." ایجاد شد.\n"."نام کاربر:".$owner->name."\n"."\nآیدی درخواست:".$req->id."\n"."\nعنوان درخواست:".$req->title."\n"." متن درخواست ایجاد شده:\n".$req->text);
                 
                $msg = "درخواست شما با موفقیت ثبت شد.";
                 return Helper::ApiResponse(1,$msg,['clientrequest'=>$req]);
            }else{
                $msg = "در ثبت درخواست خطایی رخ داد!";
                 return Helper::ApiResponse(0,$msg,[]);
            }
    }
    
    public function getUserRequests(Request $request){
        $owner = auth('sanctum')->user();
        $reqs = client_requests::where('user_id',$owner->id)->orderBy('id','desc')->get();
        $msg="لیست با موفقیت دریافت شد.";
        return Helper::ApiResponse(1,$msg,['clientrequest'=>$reqs]);
    }
    
    public function editUserRequest($rid,Request $request){
        $owner = auth('sanctum')->user();
        $req = client_requests::where('user_id',$owner->id)->find($rid);
        $req->title = $request->title;
        $req->text = $request->text;
        $req->save();
            if($req){
                $msg = "ویرایش با موفقیت انجام شد.";
                 return Helper::ApiResponse(1,$msg,['clientrequest'=>$req]);
            }else{
                $msg = "در ویرایش خطایی رخ داد!";
                 return Helper::ApiResponse(0,$msg,[]);
            }
    }
    
    public function deleteUserRequest($rid,Request $request){
         $owner = auth('sanctum')->user();
        $req = client_requests::where('user_id',$owner->id)->find($rid);
        $req->delete();
        $msg="درخواست با موفقیت حذف شد";
         return Helper::ApiResponse(1,$msg,['clientrequest'=>$req]);
    }
}
