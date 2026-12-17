<?php

return [
    'session_key' => 'impersonated_by',
    'session_guard' => 'impersonator_guard',
    'session_guard_using' => 'impersonator_guard_using',
    'default_impersonator_guard' => 'web',
    'take_redirect_to' => 'my-account.show',
    'leave_redirect_to' => 'admin.users.index',
];
