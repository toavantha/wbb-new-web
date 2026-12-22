<?php

namespace App\Http\Middleware;

use App\Support\DisplayDate;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NormalizeDisplayDates
{
    /**
     * Convert dd/mm/yyyy form dates to the yyyy-mm-dd values stored by the application.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $dates = [];

        foreach (DisplayDate::REQUEST_FIELDS as $field) {
            $value = $request->input($field);

            if (! is_string($value)) {
                continue;
            }

            $isoDate = DisplayDate::toIso($value);

            if ($isoDate !== null) {
                $dates[$field] = $isoDate;
            }
        }

        if ($dates !== []) {
            $request->merge($dates);
        }

        return $next($request);
    }
}
