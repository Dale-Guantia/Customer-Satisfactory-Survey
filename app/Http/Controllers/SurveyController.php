<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SurveyController extends Controller
{
    public function showForm()
    {
        $staffs = Staff::all();
        return view('survey_form', compact('staffs'));
    }

    public function submitForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'service_received' => 'required|string|max:255',
            'staff_id' => 'required|exists:staffs,id',
            'responsiveness_rating' => 'required|string',
            'timeliness_rating' => 'required|string',
            'communication_rating' => 'required|string',
            'suggestions' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Survey::create([
            'date' => $request->input('date'),
            'service_received' => $request->input('service_received'),
            'staff_id' => $request->input('staff_id'),
            'responsiveness_rating' => $request->input('responsiveness_rating'),
            'timeliness_rating' => $request->input('timeliness_rating'),
            'communication_rating' => $request->input('communication_rating'),
            'suggestions' => $request->input('suggestions'),
        ]);

        return redirect()->back()->with('success', 'Thank you for your feedback!');
    }
}
