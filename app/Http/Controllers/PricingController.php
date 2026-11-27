<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\TicketType;
use Illuminate\Contracts\View\View;

class PricingController extends Controller
{
    public function index(): View
    {
        $ticketTypes = TicketType::active()->get();

        $upcomingEvent = Event::published()
            ->upcoming()
            ->first();

        return view('pricing.index', compact('ticketTypes', 'upcomingEvent'));
    }
}
