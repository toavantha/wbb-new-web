<?php

$proxies = env('TRUSTED_PROXIES');

if (is_string($proxies) && trim($proxies) !== '') {
    $proxies = array_values(array_filter(
        array_map('trim', explode(',', $proxies)),
        static fn (string $proxy): bool => $proxy !== '',
    ));

    if (in_array('*', $proxies, true) || in_array('**', $proxies, true)) {
        throw new RuntimeException('TRUSTED_PROXIES must contain explicit proxy IP addresses or CIDR ranges.');
    }
} else {
    $proxies = null;
}

return [
    'proxies' => $proxies ?: null,
];
