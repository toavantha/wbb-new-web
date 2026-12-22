<?php

$proxies = env('TRUSTED_PROXIES', '*');

if (! is_string($proxies) || trim($proxies) === '') {
    $proxies = '*';
}

return [
    /*
     * * trusts whichever address connects to the application.
     * Replace it with a comma-separated list of proxy IP addresses or CIDR
     * ranges once the hosting proxy addresses are known.
     */
    'proxies' => trim($proxies),
];
