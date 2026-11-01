<?php
namespace App\Listeners;
use Modules\IdentityAccess\Services\AuditService;
use Illuminate\Auth\Events\Failed;
class LogFailedLogin { public function __construct(private readonly AuditService $audit){} public function handle(Failed $event):void{$this->audit->log('login_failed','Failed login attempt.',null,['email'=>$event->credentials['email']??null]);} }
