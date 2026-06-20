<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use function PHPUnit\Framework\result;
use App\Models\Customers;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Helpers\Helper;
use App\Models\shoping_history;
use App\Models\sms_marketing_history;
use App\Models\sms_templates;
use App\Models\Services;
use Carbon\Carbon;

class AdminApiController extends Controller
{
    
     public function GetDashboard(){
        $owner = auth('sanctum')->user();
        if($owner->role == 0){
            $usersCount = User::count();
            $customersCount =  DB::table('customers')->select('phone', DB::raw('count(*) as total'))->groupBy('phone')->get()->count();
           // $latestCustomers = Customers::groupBy('phone')->get();
          $latestCustomers = DB::table('customers')->select('phone', DB::raw('count(*) as total'))->groupBy('phone')->orderBy('id','desc')->take(7)->get();
          
          foreach($latestCustomers as $key=>$lc){
              $customers = Customers::where('phone',$lc->phone)->get();
              $shops = [];
              foreach($customers as $c){
                  array_push($shops,Helper::get_option($c->getShop,'brand'));
                 if($c->name!== null && $c->name!==""){
                     $latestCustomers[$key]->name=$c->name;
                 }
                 if($c->gender!== null && $c->gender!==""){
                     $latestCustomers[$key]->gender=$c->gender;
                 }
                  $latestCustomers[$key]->created_at=$c->created_at;
              }
               $latestCustomers[$key]->shops=$shops;
          }
          
          
          $shoppingHistoryByDay = shoping_history::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
                ->groupBy('date')
                ->orderBy('date', 'ASC')
                ->get();
            $days = [];
            $shcounts = [];
            foreach ($shoppingHistoryByDay as $history) {
                //echo $history->date . ': ' . $history->total . ' purchases' . PHP_EOL;
                array_push($days,$history->date);
                array_push($shcounts,$history->total);
                
            }
            return response(['usersCount'=>$usersCount,'customersCount'=>$customersCount,'purchaseDayChart'=>['days'=>$days,'purchase_counts'=>$shcounts],'customers'=>$latestCustomers]);
        }else{
            return response(['status' => 0, 'msg' => "unauthorized"],403);
        }
    }
    
    public function GetAllShops(){
        $owner = auth('sanctum')->user();
        if($owner->role == 0){
             $users = User::orderBy('id','desc')->get();
             foreach($users as $key=>$user){
                 if($user==$owner){
                     unset($users[$key]);
                 }
             }
             
             return response(['shops'=>$users]);
        }else{
            return response(['status' => 0, 'msg' => "unauthorized"],403);
        }
    }
    
    public function GetSingleShop($id){
        $owner = auth('sanctum')->user();
        if($owner->role == 0){
             $user = User::find($id);
             $customers2 = Customers::where('user_id',$id)->get();
             $customersCount=Customers::where('user_id',$id)->count();
             $shoppingHistoryCount=shoping_history::where('user_id',$id)->count();
             $todayShoppingHistoryCount=shoping_history::where('user_id',$id)->count();//needs edit
             
             $services = Services::where('user_id',$id)->orderBy('id','desc')->get();
             
             
             
             //customers by Age
             $customers = Customers::where('user_id',$id)->get()->groupBy(function($data) {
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
             
             //end customers by age
             
             
             
             $ranges = [ // the start of each age-range.
                '18-24' => 18,
                '25-35' => 25,
                '36-45' => 36,
                '46+' => 46
            ];
    
            $output = Customers::where('user_id',$id)->get()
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
            $colors = ['#00A3FF', '#50CD89', '#E4E6EF',"#dc10b9","#dc1789"];
            $finalColors = [];
            $ranges = [];
            $counts=[];
            foreach ($output as $key=>$o){
                array_push($ranges,$key."سال");
                array_push($counts,$o);
                array_push($finalColors,$colors[$index]);
                $index++;
                if($index==4){
                    $index=0;
                }
                
            }
            
            
            
            $shoppingHistoryByDay = shoping_history::where('user_id',$id)->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
                ->groupBy('date')
                ->orderBy('date', 'ASC')
                ->get();
            $days = [];
            $shcounts = [];
            foreach ($shoppingHistoryByDay as $history) {
                //echo $history->date . ': ' . $history->total . ' purchases' . PHP_EOL;
                array_push($days,$history->date);
                array_push($shcounts,$history->total);
                
            }
           
             
             
             
             return response([
                 'shop'=>$user,
                 'customersCount'=>$customersCount,
                 'shoppingHistoryCount'=>$shoppingHistoryCount,
                 'todayShoppingHistoryCount'=>$todayShoppingHistoryCount,
                 'services'=>$services,
                 'purchaseDayChart'=>[
                     'days'=>$days,
                     'purchase_counts'=>$shcounts
                     ],
                 'customersByGender'=>['genders'=>$genders,'counts'=>$counter],
                 'customersByAge'=>['ranges'=>$ranges,'counts'=>$counts,'colors'=>$finalColors],
                 'customers'=>$customers2,
                 ]);
        }else{
            return response(['status' => 0, 'msg' => "unauthorized"],403);
        }
    }
    
    public function GetReport(Request $requests){
       $owner = auth('sanctum')->user();
        if($owner->role == 0){
            $startDate = Helper::toGreagorianCustom($requests->startDate);
            $endDate = Helper::toGreagorianCustom($requests->endDate);
            //dd($startDate);
           
            $stores = json_decode($requests->stores);
             
            $storesArr = [];
            foreach($stores as $store){
                if($store->value == "all"){
                    $users = User::get();
                    foreach($users as $user){
                        array_push($storesArr,$user->id);
                    }
                }else{
                    array_push($storesArr,$store->value);
                }
            }
           // dd($storesArr);
            
            $users = User::whereIn('id',$storesArr)->get();
             $customers2 = Customers::whereIn('user_id',$storesArr)->whereDate("created_at",">=",$startDate)->whereDate("created_at","<=",$endDate)->get();
             $customersCount=Customers::whereIn('user_id',$storesArr)->whereDate("created_at",">=",$startDate)->whereDate("created_at","<=",$endDate)->count();
             $shoppingHistoryCount=shoping_history::whereIn('user_id',$storesArr)->whereDate("created_at",">=",$startDate)->whereDate("created_at","<=",$endDate)->count();
             $todayShoppingHistoryCount=shoping_history::whereIn('user_id',$storesArr)->whereDate("created_at",">=",$startDate)->whereDate("created_at","<=",$endDate)->count();//needs edit
             
             $services = Services::whereIn('user_id',$storesArr)->whereDate("created_at",">=",$startDate)->whereDate("created_at","<=",$endDate)->orderBy('id','desc')->get();
             
             
             
             //customers by Age
             $customers = Customers::whereIn('user_id',$storesArr)->whereDate("created_at",">=",$startDate)->whereDate("created_at","<=",$endDate)->get()->groupBy(function($data) {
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
             
             //end customers by age
             
             
             
             $ranges = [ // the start of each age-range.
                '18-24' => 18,
                '25-35' => 25,
                '36-45' => 36,
                '46+' => 46
            ];
    
            $output = Customers::whereIn('user_id',$storesArr)->whereDate("created_at",">=",$startDate)->whereDate("created_at","<=",$endDate)->get()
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
            $colors = ['#00A3FF', '#50CD89', '#E4E6EF',"#dc10b9","#dc1789"];
            $finalColors = [];
            $ranges = [];
            $counts=[];
            foreach ($output as $key=>$o){
                array_push($ranges,$key."سال");
                array_push($counts,$o);
                array_push($finalColors,$colors[$index]);
                $index++;
                if($index==4){
                    $index=0;
                }
                
            }
            
            
            
            $shoppingHistoryByDay = shoping_history::whereIn('user_id',$storesArr)->whereDate("created_at",">=",$startDate)->whereDate("created_at","<=",$endDate)->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
                ->groupBy('date')
                ->orderBy('date', 'ASC')
                ->get();
            $days = [];
            $shcounts = [];
            foreach ($shoppingHistoryByDay as $history) {
                //echo $history->date . ': ' . $history->total . ' purchases' . PHP_EOL;
                array_push($days,$history->date);
                array_push($shcounts,$history->total);
                
            }
           
             
             
             
             return response([
                 'shops'=>$users,
                 'customersCount'=>$customersCount,
                 'shoppingHistoryCount'=>$shoppingHistoryCount,
                 'todayShoppingHistoryCount'=>$todayShoppingHistoryCount,
                 'services'=>$services,
                 'purchaseDayChart'=>[
                     'days'=>$days,
                     'purchase_counts'=>$shcounts
                     ],
                 'customersByGender'=>['genders'=>$genders,'counts'=>$counter],
                 'customersByAge'=>['ranges'=>$ranges,'counts'=>$counts,'colors'=>$finalColors],
                 'customers'=>$customers2,
                 ]);
        }else{
            return response(['status' => 0, 'msg' => "unauthorized"],403);
        }
    }
    
    public function addCampaign(Request $requests){
       $owner = auth('sanctum')->user();
        if($owner->role == 0){
        $title = $requests->title;
        $gender = $requests->gender;
        $date = $requests->date;
        $age = $requests->age;
        $pattern_id = $requests->pattern_id;
        $templateID = $pattern_id;
         $stores = json_decode($requests->stores);
         $fields = json_decode($requests->fields);
            $storesArr = [];
            foreach($stores as $store){
                if($store->value == "all"){
                    $users = User::get();
                    foreach($users as $user){
                        array_push($storesArr,$user->id);
                    }
                }else{
                    array_push($storesArr,$store->value);
                }
            }
        
        $template = sms_templates::where('status',1)->find($templateID);
        $text=$template->text;
        $sms_text = $text;

        switch ($gender){
            case 0:
                switch ($date){
                    case 0:
                        switch ($age){
                            case 0:
                                $users = Customers::whereIn('user_id',$storesArr)->get();
                                break;
                            case 1:
                                $users = Customers::whereIn('user_id',$storesArr)->whereDate('birthday','>=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                break;
                            case 2:
                                $users = Customers::whereIn('user_id',$storesArr)->whereDate('birthday','>=',Carbon::now()->subYears(30)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                break;
                            case 3:
                                $users = Customers::whereIn('user_id',$storesArr)->whereDate('birthday','>=',Carbon::now()->subYears(40)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(30)->format("Y-m-d"))->get();
                                break;
                            case 4:
                                $users = Customers::whereIn('user_id',$storesArr)->whereDate('birthday','<=',Carbon::now()->subYears(40)->format("Y-m-d"))->get();
                                break;
                        }
                        break;
                    case 1:
                        switch ($age){
                            case 0:
                                $users = Customers::whereIn('user_id',$storesArr)->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 1:
                                $users = Customers::whereIn('user_id',$storesArr)->whereDate('birthday','>=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 2:
                                $users = Customers::whereIn('user_id',$storesArr)->whereDate('birthday','>=',Carbon::now()->subYears(30)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 3:
                                $users = Customers::whereIn('user_id',$storesArr)->whereDate('birthday','>=',Carbon::now()->subYears(40)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(30)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 4:
                                $users = Customers::whereIn('user_id',$storesArr)->whereDate('birthday','<=',Carbon::now()->subYears(40)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                        }
                        break;
                }
                break;
            case 1:
                switch ($date){
                    case 0:
                        switch ($age){
                            case 0:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',1)->get();
                                break;
                            case 1:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',1)->whereDate('birthday','>=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                break;
                            case 2:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',1)->whereDate('birthday','>=',Carbon::now()->subYears(30)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                break;
                            case 3:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',1)->whereDate('birthday','>=',Carbon::now()->subYears(40)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(30)->format("Y-m-d"))->get();
                                break;
                            case 4:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',1)->whereDate('birthday','<=',Carbon::now()->subYears(40)->format("Y-m-d"))->get();
                                break;
                        }
                        break;
                    case 1:
                        switch ($age){
                            case 0:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',1)->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 1:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',1)->whereDate('birthday','>=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 2:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',1)->whereDate('birthday','>=',Carbon::now()->subYears(30)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 3:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',1)->whereDate('birthday','>=',Carbon::now()->subYears(40)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(30)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 4:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',1)->whereDate('birthday','<=',Carbon::now()->subYears(40)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                        }
                        break;
                }
                break;
            case 2:
                switch ($date){
                    case 0:
                        switch ($age){
                            case 0:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',2)->get();
                                break;
                            case 1:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',2)->whereDate('birthday','>=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                break;
                            case 2:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',2)->whereDate('birthday','>=',Carbon::now()->subYears(30)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                break;
                            case 3:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',2)->whereDate('birthday','>=',Carbon::now()->subYears(40)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(30)->format("Y-m-d"))->get();
                                break;
                            case 4:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',2)->whereDate('birthday','<=',Carbon::now()->subYears(40)->format("Y-m-d"))->get();
                                break;
                        }
                        break;
                    case 1:
                        switch ($age){
                            case 0:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',2)->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 1:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',2)->whereDate('birthday','>=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 2:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',2)->whereDate('birthday','>=',Carbon::now()->subYears(30)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(20)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 3:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',2)->whereDate('birthday','>=',Carbon::now()->subYears(40)->format("Y-m-d"))->whereDate('birthday','<=',Carbon::now()->subYears(30)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                            case 4:
                                $users = Customers::whereIn('user_id',$storesArr)->where('gender',2)->whereDate('birthday','<=',Carbon::now()->subYears(40)->format("Y-m-d"))->get();
                                foreach ($users as $key=>$user){
                                    if (!Carbon::create($user->birthday)->isBirthday()){
                                        unset($users[$key]);
                                    }
                                }
                                break;
                        }
                        break;
                }
                break;
        }

        if (isset($fields) ){
            foreach ($users as $user){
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
                
                $res = Helper::sendSimpleSms($owner,$user->phone,$sms_text);
                
            }
        }else{
            $phones=[];
            foreach ($users as $user){
                array_push($phones,$user->phone);
            }
            
                $res = Helper::sendSimpleSms($owner,$phones,$sms_text);
     
        }




        if ($res>=20){
            $sms = 1;
        }else{
            $sms = 0;
        }
        $customersArr = [];
        foreach($users as $user){
            array_push($customersArr,$user->id);
        }


        $marketing = sms_marketing_history::create([
            'user_id'=>$owner->id,
            'title'=>$title,
            'text'=>$text,
            'count'=>sizeof($users),
            'sms'=>$sms,
            'sms_text'=>$sms_text,
            'shop_list'=>$storesArr."",
            'rec_list'=>$customersArr."",
        ]);
        }else{
            return response(['status' => 0, 'msg' => "unauthorized"],403);
        }
    }
    
    public function getAllUsers(){
         $owner = auth('sanctum')->user();
        if($owner->role == 0){
             $users = User::orderBy('id','desc')->get();
             foreach($users as $key=>$user){
                 if($user==$owner){
                     unset($users[$key]);
                 }
                 $users[$key]->welcome_text=Helper::get_option($user,'welcome_sms');
                 $users[$key]->shopping_text=Helper::get_option($user,'shopping_text');
                 $users[$key]->brand=Helper::get_option($user,'brand');
             }
             
             return response(['shops'=>$users]);
        }else{
            return response(['status' => 0, 'msg' => "unauthorized"],403);
        }
    }
    
    public function getAllTemplates(){
        $owner = auth('sanctum')->user();
        if($owner->role == 0){
            $templates = sms_templates::orderBy('id','desc')->get();
             foreach($templates as $key=>$template){
                 $templates[$key]->user = $template->getUser;
             }
             
             return response(['templates'=>$templates]);
        }else{
            return response(['status' => 0, 'msg' => "unauthorized"],403);
        }
    }
    
    public function changeStatusTemplate($tid,Request $request){
        $owner = auth('sanctum')->user();
        if($owner->role == 0){
             $template = sms_templates::find($tid);
             $template->status = $request->status;
             $template->save();
             return response(['template'=>$template]);
        }else{
            return response(['status' => 0, 'msg' => "unauthorized"],403);
        }
    }
    
    public function editTemplate($tid,Request $request){
        $owner = auth('sanctum')->user();
        if($owner->role == 0){
            $template = sms_templates::find($tid);
             $template->text = $request->text;
             $template->save();
             return response(['template'=>$template]);
        }else{
            return response(['status' => 0, 'msg' => "unauthorized"],403);
        }
    }
    
    public function changeStatusWelcome($cid,Request $request){
        $owner = auth('sanctum')->user();
        if($owner->role == 0){
            $user = User::find($cid);
            $user->is_welcome_verified=$request->welcomeStatus;
            $user->save();
            return response(['user'=>$user]);
        }else{
            return response(['status' => 0, 'msg' => "unauthorized"],403);
        }
    }
    
    public function changeStatusShopping($cid,Request $request){
        $owner = auth('sanctum')->user();
        if($owner->role == 0){
            $user = User::find($cid);
            $user->is_shopping_verified=$request->shoppingStatus;
            $user->save();
            return response(['user'=>$user]);
        }else{
            return response(['status' => 0, 'msg' => "unauthorized"],403);
        }
    }
    
    public function editWelcome($cid,Request $request){
        $owner = auth('sanctum')->user();
        if($owner->role == 0){
            $user = User::find($cid);
            $welcomeText = Helper::set_option($user,'welcome_sms',$request->welcomeText);
            return response(['welcome_text'=>$welcomeText]);
        }else{
            return response(['status' => 0, 'msg' => "unauthorized"],403);
        }
    }
    
    public function editShopping($cid,Request $request){
        $owner = auth('sanctum')->user();
        if($owner->role == 0){
            $user = User::find($cid);
            $shoppingText = Helper::set_option($user,'shopping_text',$request->shoppingText);
            return response(['shopping_text'=>$shoppingText]);
        }else{
            return response(['status' => 0, 'msg' => "unauthorized"],403);
        }
    }
    
}
