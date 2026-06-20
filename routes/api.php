<?php

use App\Http\Controllers\APIcontrollers\AjaxFormController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\APIcontrollers\v1\AuthApiController;
use App\Http\Controllers\APIcontrollers\v1\AutomationApiController;
use App\Http\Controllers\APIcontrollers\v1\CustomersApiController;
use App\Http\Controllers\APIcontrollers\v1\DeviceApiController;
use App\Http\Controllers\APIcontrollers\v1\GroupsApiController;
use App\Http\Controllers\APIcontrollers\v1\MainApiController;
use App\Http\Controllers\APIcontrollers\v1\MarketingApiController;
use App\Http\Controllers\APIcontrollers\v1\ProfileApiController;
use App\Http\Controllers\APIcontrollers\v1\ServicesApiController;
use App\Http\Controllers\APIcontrollers\v1\SettingsApiController;
use App\Http\Controllers\APIcontrollers\v1\ShopingHistoryApiController;
use App\Http\Controllers\APIcontrollers\v1\SmsTemplateApiController;
use App\Http\Controllers\APIcontrollers\v1\AppApiController;
use App\Http\Controllers\APIcontrollers\v1\AdminApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/checkUser',[AjaxFormController::class,'checkUser'])->name('checkUser');
Route::get('/search',[AjaxFormController::class,'search'])->name('search');
Route::get('/updateUser',[AjaxFormController::class,'updateUser'])->name('updateUser');
Route::get('/submitShopping',[AjaxFormController::class,'submitShopping'])->name('submitShopping');
Route::get('/getGroupUsers/{gid}',[AjaxFormController::class,'getGroupUsers'])->name('getGroupUsers');
Route::get('/getServiceShop/{sid}',[AjaxFormController::class,'getServiceShop'])->name('getServiceShop');
Route::get('/getDashboardChart',[AjaxFormController::class,'get_shop_history_chart_data'])->name('getDashboardChart');
Route::get('/getCustomersByGender',[AjaxFormController::class,'getCustomersByGender'])->name('getCustomersByGender');
Route::get('/getCustomersByAge',[AjaxFormController::class,'getCustomersByAge'])->name('getCustomersByAge');
Route::get('/convertg2j/{date}',[AjaxFormController::class,'convertDateg2j'])->name('convertDateg2j');


Route::get('/registerClient',[AuthController::class,'registerClient'])->name('registerClient');

//device api

Route::post('/addOrGetCustomer', [DeviceApiController::class, 'createOrRetriveCustomer'])->name('createOrRetriveCustomerApi');
Route::post('/sendWelcome', [DeviceApiController::class, 'sendWelcome'])->name('sendWelcomeApi');
Route::post('/submitPurchase', [DeviceApiController::class, 'submitPurchase'])->name('submitPurchaseApi');
Route::post('/getGroups', [DeviceApiController::class, 'getGroups'])->name('getGroupsApi');
Route::post('/addToGp', [DeviceApiController::class, 'addToGp'])->name('addToGpApi');
Route::post('/getServices', [DeviceApiController::class, 'getServices'])->name('getServicesApi');
Route::post('/updateProfile', [DeviceApiController::class, 'updateProfile'])->name('updateProfileApi');



Route::post('/addBalanceByApi', [ProfileApiController::class, 'addBalanceByApi'])->name('addBalanceByApi');

//end

Route::post('/login',[AuthApiController::class,'login'])->name('apilogin');
Route::post('/loginotp1',[AuthApiController::class,'loginnotp1'])->name('loginnotp1');
Route::post('/loginotp2',[AuthApiController::class,'loginnotp2'])->name('loginnotp2');

Route::get('/checkupdate',[AppApiController::class,'appVersion'])->name('checkupdateapp');

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/addCustomerStep1', [MainApiController::class, 'addCustomerStep1'])->name('addCustomerStep1Api');
    Route::post('/addCustomerStep2', [MainApiController::class, 'addCustomerStep2'])->name('addCustomerStep2Api');
    Route::post('/addCustomerStep3', [MainApiController::class, 'addCustomerStep3'])->name('addCustomerStep3Api');
    
    
    Route::get('/getClientRequests', [MainApiController::class, 'getUserRequests'])->name('getUserRequestsApi');
    
    Route::post('/addClientRequest', [MainApiController::class, 'addUserRequest'])->name('addUserRequestApi');
    
    Route::post('/editClientRequest/{rid}', [MainApiController::class, 'editUserRequest'])->name('editUserRequestApi');
    
    Route::post('/deleteClientRequest/{rid}', [MainApiController::class, 'deleteUserRequest'])->name('deleteUserRequestApi');

    //admin analysis apis
    Route::get('/GetDashboard', [AdminApiController::class, 'GetDashboard'])->name('GetDashboardApi');
    Route::get('/GetAllShops', [AdminApiController::class, 'GetAllShops'])->name('GetAllShopsApi');
    Route::get('/GetSingleShop/{id}', [AdminApiController::class, 'GetSingleShop'])->name('GetSingleShopApi');
    
    Route::get('/GetReport', [AdminApiController::class, 'GetReport'])->name('GetReportApi');
    Route::post('/AddCampaign', [AdminApiController::class, 'addCampaign'])->name('addCampaignApi');
    
    
    //admin webmaso api
    Route::get('/getAllUsersAdmin', [AdminApiController::class, 'getAllUsers'])->name('getAllUsersApi');
    
    Route::get('/getAllTemplatesAdmin', [AdminApiController::class, 'getAllTemplates'])->name('getAllTemplatesApi');
    
    Route::post('/changeStatusTemplateAdmin/{tid}', [AdminApiController::class, 'changeStatusTemplate'])->name('changeStatusTemplateAdminApi');
    
    Route::post('/editTemplateAdmin/{tid}', [AdminApiController::class, 'editTemplate'])->name('editTemplateAdminApi');
    
    Route::post('/changeStatusWelcomeAdmin/{cid}', [AdminApiController::class, 'changeStatusWelcome'])->name('changeStatusWelcomeAdminApi');
    
    Route::post('/changeStatusShoppingAdmin/{cid}', [AdminApiController::class, 'changeStatusShopping'])->name('changeStatusShoppingAdminApi');
    
    Route::post('/editWelcomeAdmin/{cid}', [AdminApiController::class, 'editWelcome'])->name('editWelcomeAdminApi');
    
    Route::post('/editShoppingAdmin/{cid}', [AdminApiController::class, 'editShopping'])->name('editShoppingAdminApi');
    
    //end admin apis


    Route::get('/analytics', [MainApiController::class, 'analitycsApi'])->name('analyticsApi');
    Route::get('/overview', [MainApiController::class, 'overviewApi'])->name('overviewApi');
    Route::get('/BirthdayList', [MainApiController::class, 'BirthdayList'])->name('BirthdayListApi');
    Route::get('/getCustomersByAge', [MainApiController::class, 'getCustomersByAge'])->name('getCustomersByAgeApi');
    Route::get('/getCustomersByGender', [MainApiController::class, 'getCustomersByGender'])->name('getCustomersByGenderApi');
    Route::get('/getMainChart', [MainApiController::class, 'getMainChart'])->name('getMainChartApi');
    Route::get('/getActivities', [MainApiController::class, 'getActivity'])->name('getActivitiesApi');

    Route::get('/settings', [SettingsApiController::class, 'allSettings'])->name('allSettingsApi');
    Route::post('/saveStoreSettings', [SettingsApiController::class, 'saveStoreSettings'])->name('saveStoreSettingsApi');
    Route::post('/saveSmsSettings', [SettingsApiController::class, 'saveSmsSettings'])->name('saveSmsSettingsApi');

    Route::post('/returnBank', [ProfileApiController::class, 'returnBank'])->name('returnBankApi');
    Route::post('/addBalanceSubmit', [ProfileApiController::class, 'addBalanceSubmit'])->name('addBalanceSubmitApi');

    Route::get('/profile', [ProfileApiController::class, 'myProfile'])->name('myProfileApi');
    Route::post('/profileUpdate', [ProfileApiController::class, 'updateUser'])->name('updateUserApi');
    Route::post('/profilePasswordUpdate', [ProfileApiController::class, 'changePassword'])->name('changePasswordApi');

    Route::get('/marketing', [MarketingApiController::class, 'allMarketing'])->name('allMarketingApi');
    Route::post('/marketing', [MarketingApiController::class, 'sendMarketingSMS'])->name('sendMarketingSMSApi');

    Route::get('/getDevices', [SettingsApiController::class, 'getDevices'])->name('getApiDevice');
    Route::post('/addDevice', [SettingsApiController::class, 'addDevice'])->name('addApiDevice');

    Route::get('/automation', [AutomationApiController::class, 'getAutomations'])->name('automationApiPage');
    Route::post('/automation/delete/{id}', [AutomationApiController::class, 'deleteAutomation'])->name('deleteApiAutomation');
    Route::post('/automation', [AutomationApiController::class, 'addAutomation'])->name('submitApiAutomation');

    Route::get('/smsTemplates', [SmsTemplateApiController::class, 'allSmsTemplates'])->name('allSmsTemplatesApi');
    Route::post('/addSmsTemplates', [SmsTemplateApiController::class, 'addTemplate'])->name('addTemplateApi');
    Route::post('/deleteSmsTemplates', [SmsTemplateApiController::class, 'deleteSmsTemplates'])->name('deleteSmsTemplatesApi');
    Route::post('/editSmsTemplate', [SmsTemplateApiController::class, 'editSmsTemplate'])->name('editSmsTemplateApi');
    Route::post('/sendSmsTemplates', [SmsTemplateApiController::class, 'sendSmsPattern'])->name('sendSmsTemplatesApi');

    Route::get('/shoppingHistory', [ShopingHistoryApiController::class, 'allShoppingHistory'])->name('allShoppingHistoryApi');
    Route::get('/shoppingHistory/{id}', [ShopingHistoryApiController::class, 'shopHistoryDetails'])->name('shopHistoryDetailsApi');
    Route::post('/editShoppingHistory', [ShopingHistoryApiController::class, 'editShoppingHistory'])->name('editShoppingHistoryApi');
    Route::post('/deleteShopingHistory', [ShopingHistoryApiController::class, 'deleteShopingHistory'])->name('deleteShopingHistoryApi');

    Route::get('/customers', [CustomersApiController::class, 'allCustomers'])->name('allCustomersApi');
    Route::get('/customers/{id}', [CustomersApiController::class, 'customerDetails'])->name('customerDetailsApi');
    Route::post('/customers', [CustomersApiController::class, 'searchCustomers'])->name('searchCustomersApi');
    Route::post('/customersUpdate', [CustomersApiController::class, 'customersUpdate'])->name('customersUpdateApi');
    Route::post('/customersSendSms', [CustomersApiController::class, 'customersSendSms'])->name('customersSendSmsApi');
    Route::post('/customersAddShop', [CustomersApiController::class, 'customersAddShop'])->name('customersAddShopApi');
    Route::post('/deleteCustomer', [CustomersApiController::class, 'deleteCustomer'])->name('deleteCustomerApi');

    Route::get('/services', [ServicesApiController::class, 'allServices'])->name('allServicesApi');
    Route::get('/services/{sid}', [ServicesApiController::class, 'getSingleService'])->name('getSingleServiceApi');
    Route::post('/addService', [ServicesApiController::class, 'addService'])->name('addServiceApi');
    Route::post('/sendSmsToService', [ServicesApiController::class, 'sendSmsToService'])->name('sendSmsToServiceApi');
    Route::post('/deleteFromService', [ServicesApiController::class, 'deleteFromService'])->name('deleteFromServiceApi');
    Route::post('/deleteService', [ServicesApiController::class, 'deleteService'])->name('deleteServiceApi');
    Route::post('/deleteFromServiceSingle/{sid}/{shopid}', [ServicesApiController::class, 'deleteFromServiceSingle'])->name('deleteFromServiceSingleApi');

    Route::get('/groups', [GroupsApiController::class, 'allGroups'])->name('allGroupsApi');
    Route::post('/addGroup', [GroupsApiController::class, 'addGroup'])->name('addGroupApi');
    Route::post('/addUserToGroup', [GroupsApiController::class, 'addUserToGroup'])->name('addUserToGroupApi');
    Route::post('/sendSmsToGroup', [GroupsApiController::class, 'sendSmsToGroup'])->name('sendSmsToGroupApi');
    Route::post('/deleteGroup', [GroupsApiController::class, 'deleteGroup'])->name('deleteGroupApi');
    Route::post('/deleteFromGroup', [GroupsApiController::class, 'deleteFromGroup'])->name('deleteFromGroupApi');
    Route::post('/deleteFromGroupSinge/{gid}/{cid}', [GroupsApiController::class, 'deleteFromGroupSinge'])->name('deleteFromGroupSingeApi');

});
