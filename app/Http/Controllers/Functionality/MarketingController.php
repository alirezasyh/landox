<?php

namespace App\Http\Controllers\Functionality;

use App\Http\Controllers\Controller;
use App\Repositories\MarketingRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarketingController extends Controller
{
    public function sendMarketingSMS(Request $request){
        $gender = $request->gender;
        $date = $request->date;
        $age = $request->age;
        $title = $request->title;
        $sms_text = $request->sms_text;
        $fields = $request->fields;
        $pattern_id = $request->sms_template;
        $owner = Auth::user();

        MarketingRepository::submitMarketing($owner,$pattern_id,$title,$gender,$date,$age,$fields);

        return back()->withErrors("کمپین با موفقیت ایجاد شد.");

    }
}
