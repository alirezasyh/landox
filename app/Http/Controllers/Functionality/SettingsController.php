<?php

namespace App\Http\Controllers\Functionality;

use App\Http\Controllers\Controller;
use App\Repositories\SettingsRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    public function saveStoreSettings(Request $request){
        $owner = Auth::user();

        $res = SettingsRepository::saveStoreSettings($owner,$request->all());
        //$options = Options::get()->update($request->all());
        return back();
    }

    public function saveSmsSettings(Request $request){
        $owner = Auth::user();

        $res = SettingsRepository::saveSmsSettings($owner,$request->all());
        //$options = Options::get()->update($request->all());
        return back();
    }

    public function addDevice(Request $request){
        $mac = $request->mac;
        SettingsRepository::addDevice(Auth::user(),$mac);
        return back()->withErrors("دستگاه با موفقیت افزوده شد.");
    }
    
    public function deleteDevice(Request $request){
        $did = $request->did;
        SettingsRepository::deleteDevice(Auth::user(),$did);
        return back()->withErrors("دستگاه با موفقیت حذف شد.");
    }
}
