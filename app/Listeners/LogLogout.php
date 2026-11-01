<?php
namespace App\Listeners;
use Modules\IdentityAccess\Services\AuditService;
use Illuminate\Auth\Events\Logout;
class LogLogout { public function __construct(private readonly AuditService $audit){} public function handle(Logout $event):void{if($event->user)$this->audit->log('logout','User logged out.',$event->user);} }
