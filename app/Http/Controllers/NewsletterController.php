<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email', 'max:255'],
        ]);

        if ($validator->fails()) {
            return back()
                ->with('newsletter_error', 'Please enter a valid email address.')
                ->withInput();
        }

        NewsletterSubscriber::firstOrCreate([
            'email' => strtolower(trim($request->input('email'))),
        ]);

        return back()->with('newsletter_success', 'Thank you for subscribing!');
    }
}
