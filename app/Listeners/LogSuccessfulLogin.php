<?php
namespace App\Listeners;
use Modules\IdentityAccess\Services\AuditService;
use Illuminate\Auth\Events\Login;
class LogSuccessfulLogin { public function __construct(private readonly AuditService $audit){} public function handle(Login $event):void{$this->audit->log('login','User logged in.',$event->user);} }
