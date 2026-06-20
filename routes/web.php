<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Functionality\AutomationController;
use App\Http\Controllers\Functionality\CustomersController;
use App\Http\Controllers\Functionality\GroupsController;
use App\Http\Controllers\Functionality\MarketingController;
use App\Http\Controllers\Functionality\ProfileController;
use App\Http\Controllers\Functionality\ServicesController;
use App\Http\Controllers\Functionality\SettingsController;
use App\Http\Controllers\Functionality\ShopingHistoryController;
use App\Http\Controllers\Functionality\SmsTemplateController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('dashboard');
    }else{
        return view('login');
    }
});


Route::get('/login',[AuthController::class,'login'])->name('login');
Route::post('/login',[AuthController::class,'loginPost'])->name('loginPost');
Route::get('/loginOtp1',[AuthController::class,'loginOtp1'])->name('loginOtp1');
Route::post('/loginOtp2',[AuthController::class,'loginOtp2'])->name('loginOtp2');
Route::post('/loginOtp3',[AuthController::class,'loginOtp3'])->name('loginOtp3');

Route::get('/logout',[AuthController::class,'logout'])->name('logout');
//Route::get('/register',[AuthController::class,'register'])->name('register');



Route::group(['middleware' => 'auth'], function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboardShow'])->name('dashboard');
    Route::get('/submitShoppingPage', [DashboardController::class, 'submitShoppingPage'])->name('submitShoppingPage');

    Route::get('/settings', [PageController::class, 'settingsPage'])->name('settingsPage');
    Route::post('/addDevice', [SettingsController::class, 'addDevice'])->name('addDevice');
    Route::post('/deleteDevice', [SettingsController::class, 'deleteDevice'])->name('deleteDevice');
    
    Route::post('/saveStoreSettings', [SettingsController::class, 'saveStoreSettings'])->name('saveStoreSettings');
    Route::post('/saveSmsSettings', [SettingsController::class, 'saveSmsSettings'])->name('saveSmsSettings');

    Route::get('/profile', [PageController::class, 'profilePage'])->name('profilePage');
    Route::post('/profileUpdateَ', [ProfileController::class, 'updateUser'])->name('updateUser');
    Route::post('/profilePasswordUpdate', [ProfileController::class, 'changePassword'])->name('changePassword');

    Route::post('/returnBank', [ProfileController::class, 'returnBank'])->name('returnBank');
    Route::post('/addBalanceSubmit', [ProfileController::class, 'addBalanceSubmit'])->name('addBalanceSubmit');

    Route::get('/marketing', [PageController::class, 'marketingPage'])->name('marketingPage');
    Route::post('/marketing', [MarketingController::class, 'sendMarketingSMS'])->name('sendMarketingSMS');

    Route::get('/automation', [AutomationController::class, 'automationPage'])->name('automationPage');
    Route::get('/automation/delete/{id}', [AutomationController::class, 'deleteAutomation'])->name('deleteAutomation');
    Route::post('/automation', [AutomationController::class, 'submitAutomation'])->name('submitAutomation');


    Route::get('/smsTemplates', [PageController::class, 'smsTemplatesPage'])->name('smsTemplatesPage');
    Route::post('/addSmsTemplates', [SmsTemplateController::class, 'addTemplate'])->name('addTemplate');
    Route::post('/deleteSmsTemplates', [SmsTemplateController::class, 'deleteSmsTemplates'])->name('deleteSmsTemplates');
    Route::post('/editSmsTemplate', [SmsTemplateController::class, 'editSmsTemplate'])->name('editSmsTemplate');
    Route::post('/sendSmsTemplates', [SmsTemplateController::class, 'sendSmsPattern'])->name('sendSmsTemplates');

    Route::get('/shoppingHistory', [PageController::class, 'shoppingHistoryPage'])->name('shoppingHistoryPage');
    Route::get('/shoppingHistory/{id}', [ShopingHistoryController::class, 'shopHistoryDetails'])->name('shopHistoryDetails');
    Route::post('/editShoppingHistory', [ShopingHistoryController::class, 'editShoppingHistory'])->name('editShoppingHistory');
    Route::post('/deleteShopingHistory', [ShopingHistoryController::class, 'deleteShopingHistory'])->name('deleteShopingHistory');

    Route::get('/customers', [PageController::class, 'customersPage'])->name('customersPage');
    Route::get('/customers/{id}', [CustomersController::class, 'customerDetails'])->name('customerDetails');
    Route::post('/customers', [CustomersController::class, 'searchCustomers'])->name('searchCustomers');
    Route::post('/customersUpdate', [CustomersController::class, 'customersUpdate'])->name('customersUpdate');
    Route::post('/customersSendSms', [CustomersController::class, 'customersSendSms'])->name('customersSendSms');
    Route::post('/customersAddShop', [CustomersController::class, 'customersAddShop'])->name('customersAddShop');
    Route::post('/deleteCustomer', [CustomersController::class, 'deleteCustomer'])->name('deleteCustomer');


    Route::get('/overview', [PageController::class, 'overviewPage'])->name('overview');


    Route::get('/services', [ServicesController::class, 'showPage'])->name('servicesPage');
    Route::post('/addService', [ServicesController::class, 'addService'])->name('addService');
    Route::post('/sendSmsToService', [ServicesController::class, 'sendSmsToService'])->name('sendSmsToService');
    Route::post('/deleteFromService', [ServicesController::class, 'deleteFromService'])->name('deleteFromService');
    Route::post('/deleteService', [ServicesController::class, 'deleteService'])->name('deleteService');
    Route::post('/deleteFromServiceSingle/{sid}/{shopid}', [ServicesController::class, 'deleteFromServiceSingle'])->name('deleteFromServiceSingle');

    Route::get('/groups', [GroupsController::class, 'showPage'])->name('groupsPage');
    Route::post('/addGroup', [GroupsController::class, 'addGroup'])->name('addGroup');
    Route::post('/addUserToGroup', [GroupsController::class, 'addUserToGroup'])->name('addUserToGroup');
    Route::post('/sendSmsToGroup', [GroupsController::class, 'sendSmsToGroup'])->name('sendSmsToGroup');
    Route::post('/deleteGroup', [GroupsController::class, 'deleteGroup'])->name('deleteGroup');
    Route::post('/deleteFromGroup', [GroupsController::class, 'deleteFromGroup'])->name('deleteFromGroup');
    Route::post('/deleteFromGroupSinge/{gid}/{cid}', [GroupsController::class, 'deleteFromGroupSinge'])->name('deleteFromGroupSinge');

    Route::get('/birthdays', [PageController::class, 'birthdaysPage'])->name('birthdaysPage');
    Route::get('/analyze', [PageController::class, 'analyzePage'])->name('analyzePage');

});
