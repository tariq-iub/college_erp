<?php
namespace App\Http\Controllers;
class FinanceController extends Controller {
 public function index(){return view('placeholder',['title'=>'Finance','message'=>'Finance workspace protected by the finance.* menu route pattern.']);}
 public function paymentVouchers(){return view('placeholder',['title'=>'Payment Vouchers','message'=>'Only roles with the Payment Vouchers menu can reach this route.']);}
}
