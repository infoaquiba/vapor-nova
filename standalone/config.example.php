<?php
return [
    'username' => 'admin',
    // Generate with: php -r "echo password_hash('YOUR_LONG_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
    'password_hash' => 'REPLACE_WITH_PASSWORD_HASH',
    'aria2_rpc_url' => 'http://127.0.0.1:6800/jsonrpc',
    'aria2_rpc_secret' => 'REPLACE_WITH_ARIA2_RPC_SECRET',
];