<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('about-rbac', fn()=> $this->info('Custom User → Role → Menu RBAC foundation.'))->purpose('Describe the RBAC foundation');
