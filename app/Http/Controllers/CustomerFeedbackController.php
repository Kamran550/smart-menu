<?php

namespace App\Http\Controllers;

use App\Models\CustomerFeedback;
use App\Models\Company; // Restoran modeli
use Illuminate\Http\Request;

class CustomerFeedbackController extends Controller
{
    // Yorumları listeleme

public function index($id)
{
    // İlgili restoranı bul
    $restaurant = Company::findOrFail($id);

    // Restoran ile ilişkili yorumları al
    $feedbacks = $restaurant->customerFeedbacks;


    // Blade şablonuna verileri gönder
    return view('customer_feedbacks.index', compact('restaurant', 'feedbacks'));
}




    // Yorum ekleme
    public function store(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:500',
        ]);

        CustomerFeedback::create([
            'restaurant_id' => $id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Your feedback has been submitted.');
    }
}




