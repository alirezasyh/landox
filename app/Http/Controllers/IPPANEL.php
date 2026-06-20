<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IPPANEL
{
    public function getLines(){
        $param = array
        (
            'uname' => config('integrations.melipayamak.username'),
            'pass' => config('integrations.melipayamak.password'),
            'op'=>'lines'
        );
        $res = $this->requestIppanel($param);
        return $res;
    }

    public function sendSms($to,$message){

        $rcpt_nm = $to;
        $param = array
        (
            'uname' => config('integrations.melipayamak.username'),
            'pass' => config('integrations.melipayamak.password'),
            'from'=>config('integrations.melipayamak.sender'),
            'message'=>$message,
            'to'=>json_encode($rcpt_nm),
            'op'=>'send'
        );
        $res = $this->requestIppanel($param);
        return $res;
    }

    private function requestIppanel($param){
        $url = "https://ippanel.com/services.jspd";

        $handler = curl_init($url);
        curl_setopt($handler, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($handler, CURLOPT_POSTFIELDS, $param);
        curl_setopt($handler, CURLOPT_RETURNTRANSFER, true);
        $response2 = curl_exec($handler);

        $response2 = json_decode($response2);
        $res_code = $response2[0];
        $res_data = $response2[1];


        return $res_data;
    }
}
