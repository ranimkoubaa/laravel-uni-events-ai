<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsletterRequest;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;

class NewsletterController extends Controller
{
    public function subscribe(NewsletterRequest $request): RedirectResponse
    {
        $email = strtolower(trim($request->validated('email')));

        $subscriber = Subscriber::firstOrCreate(['email' => $email]);

        if (! $subscriber->wasRecentlyCreated && ! $subscriber->is_active) {
            $subscriber->update(['is_active' => true]);
        }

        return back()->with('success', 'Merci, vous êtes inscrit à la newsletter.');
    }
}
