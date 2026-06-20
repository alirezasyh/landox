<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class ProfileRepository.
 */
class ProfileRepository extends BaseRepository
{
    /**
     * @return string
     *  Return the model
     */
    public function model()
    {
        //return YourModel::class;
    }

    public static function updateUser($owner,$email="",$phone="",$name=""){
        $user = User::find($owner->id);
        if($email!=="" && $email!==null){
            $user->email = $email;
        }
        //if($phone!=="" && $phone!==null){
        //    $user->phone = $phone;
        //}
        if($name!=="" && $name!==null){
            $user->name = $name;
        }
        $user->save();
        return $user;
    }

    public static function changePassword($owner,$password,$password_confrim){
        $user = User::find($owner->id);
        if ($password == $password_confrim){
            $user->password = bcrypt($password);
            $user->save();
            return true;
        }
        return false;
    }

    public static function addBalanceSubmit($owner,$amount){
        $amount = (int)$amount;
        $price = $amount * config('integrations.balance.sms_price');
        $paymentUrl = config('integrations.payment.api_url');
        $paymentKey = config('integrations.payment.api_key');

        if (!$paymentUrl || !$paymentKey) {
            return null;
        }

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $paymentUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'apikey' => $paymentKey,
                'name' => $owner->name,
                'amount' => (int) $price,
                'phone' => $owner->phone,
                'srvadr' => config('integrations.server.address'),
                'submit' => 'true',
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        return $response;
    }

    public static function returnBank($refid,$clientrefid){
        $price = config('integrations.balance.sms_price');
        $paypingToken = config('integrations.payment.payping_token');

        if (!$paypingToken) {
            return [null, null];
        }

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://api.payping.ir/v2/pay/verify");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(array('amount' => (int) $price, 'refId' => $refid)));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer '.$paypingToken, 'Content-Type:application/json',));

        $result = curl_exec($ch);
        $result = json_decode($result);
        $user = null;
        if(isset($result->cardNumber) && $result->cardNumber !== "" && $result->cardNumber !== null){
            $user = User::find($clientrefid);
            $user->balance = $user->balance + 20;
            $user->save();
        }
        return [$result,$user];
    }
}
