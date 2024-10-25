<?php

namespace App\Http\Middleware;

use App\Helper\BookingStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateBookingStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $status = $request->route('booking');

        // Check if the status is valid and not 'CONFIRM' or 'ONSITE'
        if (!BookingStatus::tryFrom($status) || in_array($status, [BookingStatus::CONFIRM->value, BookingStatus::ONSITE->value])) {
            abort(404);
        }

        return $next($request);
    }
}
