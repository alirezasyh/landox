<?php

namespace App\Repositories;

use App\Helpers\Helper;
use App\Models\Device;
use App\Models\Options;
use Illuminate\Support\Facades\Auth;
use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class SettingsRepository.
 */
class SettingsRepository extends BaseRepository
{
    /**
     * @return string
     *  Return the model
     */
    public function model()
    {
        //return YourModel::class;
    }

    public static function saveStoreSettings($owner,$data){
        $option = null;
        unset($data['_token']);
        foreach ($data as $key=>$value){
            $option = Options::where('user_id',$owner->id)->where('key',$key)->first();
            if ($key=="welcome_sms"){
                if ($option->value !== $value){
                    $user = $owner;
                    $user->is_welcome_verified = 0;
                    $user->save();
                    Helper::sendToBot("اعلان سرور ".env("SMSSRV","sms1")."\nمتن خوش آمد گویی توسط کاربر:".$owner->phone." ویرایش شد.\n"."نام کاربر:".$owner->name."\n"."متن مورد نظر:\n".$value);
                }
            }
            if ($key=="shopping_text"){
                if ($option->value !== $value){
                    $user = $owner;
                    $user->is_shopping_verified = 0;
                    $user->save();
                    Helper::sendToBot("اعلان سرور ".env("SMSSRV","sms1")."\nمتن تشکر از خرید توسط کاربر:".$owner->phone." ویرایش شد.\n"."نام کاربر:".$owner->name."\n"."متن مورد نظر:\n".$value);
                }
            }
            $option->update([
                'value'=>$value
            ]);
        }
        return $option;
    }
    public static function saveSmsSettings($owner,$data){
        unset($data['_token']);
        foreach ($data as $key=>$value){
            $option = Options::where('user_id',$owner->id)->where('key',$key)->first();
            $option->update([
                'value'=>$value
            ]);
        }
        return $data;
    }

    public static function addDevice($user,$mac){
        $registryUrl = rtrim((string) config('integrations.device_registry.url'), '/');
        $apiKey = config('integrations.device_registry.api_key');

        if (!$registryUrl || !$apiKey) {
            $code = strtoupper(substr(md5($mac.$user->id), 0, 8));
        } else {
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => $registryUrl.'/api/device',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => array(
                    'apikey' => $apiKey,
                    'mac' => $mac,
                    'hash' => md5(md5(md5($mac))),
                    'serveraddr' => $_SERVER['SERVER_NAME'],
                    'user_id' => $user->id,
                    'slug' => $user->id.substr($user->phone, 6),
                    'phone' => $user->phone,
                ),
            ));

            $response = curl_exec($curl);
            curl_close($curl);
            $res = json_decode($response);
            $code = $res->code ?? strtoupper(substr(md5($mac.$user->id), 0, 8));
        }

        //add recor in db
        $device = Device::create([
            'user_id'=>$user->id,
            'mac'=>strtoupper($mac),
            'code'=>$code
        ]);

        return $device;
    }
    
    public static function deleteDevice($user,$did){
        $device = Device::find($did);
        $registryUrl = rtrim((string) config('integrations.device_registry.url'), '/');
        $apiKey = config('integrations.device_registry.api_key');

        if ($registryUrl && $apiKey) {
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => $registryUrl.'/api/device/delete/'.$apiKey.'/'.$device->mac.'/'.md5(md5(md5($device->mac))),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
            ));

            $response = curl_exec($curl);
            curl_close($curl);
            $res = json_decode($response);
        } else {
            $res = null;
        }

        $device->delete();
        return $res;
    }
}
