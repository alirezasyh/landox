<?php

namespace App\Http\Controllers\APIcontrollers\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use function PHPUnit\Framework\result;

class AppApiController extends Controller
{
    public function appVersion(){
        return response(
            [
                'status'=>1,
                'latest_version'=>"1.6.6",
                'required'=>0,
                'latest_version_android_url'=>'',
                'latest_version_ios_url'=>'',
                'latest_version_windows_url'=>'',
                'latest_version_mac_url'=>'',
                'latest_version_linux_url'=>''
            ]
        );
    }
}
