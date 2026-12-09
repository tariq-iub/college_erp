<?php
namespace App\Http\Controllers;
class FinanceController extends Controller {
 public function index(){return view('placeholder',['title'=>'Finance','message'=>'Finance workspace protected by the finance.* menu route pattern.']);}
}
