
<?php

namespace Modules\Feedback\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Feedback\Models\CustomerFeedback;

class FeedbackController extends Controller
{
    public function store(Request $request, $subdomain)
    {
        $restaurant = \App\Models\Company::where('subdomain', $subdomain)->firstOrFail();

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:500',
        ]);

        CustomerFeedback::create([
            'restaurant_id' => $restaurant->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Feedback submitted successfully!');
    }

    public function index($subdomain)
    {
        $restaurant = \App\Models\Company::where('subdomain', $subdomain)->firstOrFail();
        $feedbacks = CustomerFeedback::where('restaurant_id', $restaurant->id)->get();

        return view('feedback::index', compact('restaurant', 'feedbacks'));
    }
}
