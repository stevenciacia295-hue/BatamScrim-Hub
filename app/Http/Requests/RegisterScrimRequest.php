<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class RegisterScrimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'scrim_id' => 'required|integer|exists:scrims,id',
            'team_id'  => 'required|integer|exists:teams,id',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $scrim = \App\Models\Scrim::withCount('registrations')->find($this->scrim_id);

            if (!$scrim) {
                return;
            }

            if ($scrim->status !== 'open') {
                $validator->errors()->add('scrim_id', 'Scrim is not open for registration.');
            }

            if ($scrim->registrations_count >= $scrim->max_teams) {
                $validator->errors()->add('scrim_id', 'Scrim has reached the maximum number of teams.');
            }

            $alreadyRegistered = \App\Models\Registration::where('scrim_id', $this->scrim_id)
                ->where('team_id', $this->team_id)
                ->exists();

            if ($alreadyRegistered) {
                $validator->errors()->add('team_id', 'Your team is already registered for this scrim.');
            }
        });
    }
}
