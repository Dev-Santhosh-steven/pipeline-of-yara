<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor;
use App\Models\DemoDetail;

class DemoController extends Controller
{
    public function create($visitorId)
    {
        // Retrieve the visitor details by ID
        $visitor = Visitor::findOrFail($visitorId);

        // Pass the visitor's customer_name to the view
        return view('visitor.demo', [
            'customer_name' => $visitor->customer_name, 
            'visitorId' => $visitor->id
        ]);
    }

    public function store(Request $request)
    {
        // Validate the form data
        $request->validate([
            'demo_given_at' => 'required|date',
            'dealer_name' => 'required|string',
            'place_of_demo' => 'required|string',
            'district' => 'required|string',
            'product' => 'required|string',
            'attendees' => 'nullable|string',
            'requirement' => 'nullable|string',
            'category' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        // Store the demo details
        DemoDetail::create([
            'visitor_id' => $request->visitor_id, // Link to the visitor
            'dealer_name' => $request->dealer_name,
            'place_of_demo' => $request->place_of_demo,
            'district' => $request->district,
            'product' => $request->product,
            'attendees' => $request->attendees,
            'requirement' => $request->requirement,
            'category' => $request->category,
            'status' => $request->status,
            'demo_given_at' => $request->demo_given_at,
        ]);

        // Redirect to a success page
        return redirect()->route('demo.form')->with('success', 'Demo details saved successfully!');
    }
}
