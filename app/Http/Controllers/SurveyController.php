<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Survey;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SurveyController extends Controller
{
    public function showForm()
    {
        $staffs = Staff::all();
        $services = Service::all();
        return view('survey_form', compact('staffs', 'services'));
    }

    public function submitForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'submission_date' => 'required|date',
            'staff_id' => 'required|exists:staffs,id',
            'service_id' => 'required|exists:services,id',
            'responsiveness_rating' => 'required|string',
            'timeliness_rating' => 'required|string',
            'communication_rating' => 'required|string',
            'suggestions' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Survey::create([
            'submission_date' => now(),
            'service_id' => $request->input('service_id'),
            'staff_id' => $request->input('staff_id'),
            'responsiveness_rating' => $request->input('responsiveness_rating'),
            'timeliness_rating' => $request->input('timeliness_rating'),
            'communication_rating' => $request->input('communication_rating'),
            'suggestions' => $request->input('suggestions'),
        ]);

        return redirect()->back()->with('success', 'Thank you for your feedback!');
    }
}
