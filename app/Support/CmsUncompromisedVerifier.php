<?php

namespace App\Support;

use Illuminate\Contracts\Validation\UncompromisedVerifier;
use Illuminate\Support\Facades\Http;
use UnexpectedValueException;

final class CmsUncompromisedVerifier implements UncompromisedVerifier
{
    private const API_URL = 'https://api.pwnedpasswords.com/range/';

    private const REQUEST_TIMEOUT_SECONDS = 30;

    /**
     * @param  array{value: mixed, threshold: int}  $data
     */
    public function verify(mixed $data): bool
    {
        $password = is_array($data) ? ($data['value'] ?? null) : null;

        if (! is_string($password) || $password === '') {
            return false;
        }

        $hash = strtoupper(sha1($password));
        $prefix = substr($hash, 0, 5);
        $threshold = (int) ($data['threshold'] ?? 0);

        $request = Http::withHeaders(['Add-Padding' => 'true'])
            ->timeout(self::REQUEST_TIMEOUT_SECONDS);
        $caBundle = config('services.pwned_passwords.ca_bundle');

        if (is_string($caBundle) && $caBundle !== '') {
            $request->withOptions(['verify' => $caBundle]);
        }

        $response = $request->get(self::API_URL.$prefix)->throw();

        $lines = preg_split('/\r\n|\n|\r/', trim($response->body()));

        if (! is_array($lines) || $lines === ['']) {
            throw new UnexpectedValueException('The compromised-password service returned an invalid response.');
        }

        foreach ($lines as $line) {
            if (preg_match('/\A([A-F0-9]{35}):(\d+)\z/i', $line, $matches) !== 1) {
                throw new UnexpectedValueException('The compromised-password service returned an invalid response.');
            }

            if (
                hash_equals($hash, $prefix.strtoupper($matches[1]))
                && (int) $matches[2] > $threshold
            ) {
                return false;
            }
        }

        return true;
    }
}
