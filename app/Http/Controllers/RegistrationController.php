<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterScrimRequest;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function store(RegisterScrimRequest $request)
    {
        Registration::create($request->validated());

        return redirect()->back()->with('success', 'Successfully registered for the scrim.');
    }

    public function update(Request $request, Registration $registration)
    {
        $request->validate([
            'match_score'      => 'nullable|string|max:50',
            'proof_screenshot' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status'           => 'required|in:pending,approved,rejected',
        ]);

        $data = $request->only(['match_score', 'status']);

        if ($request->hasFile('proof_screenshot')) {
            $data['proof_screenshot'] = $request->file('proof_screenshot')->store('screenshots', 'public');
        }

        $registration->update($data);

        return redirect()->back()->with('success', 'Registration updated successfully.');
    }
}
