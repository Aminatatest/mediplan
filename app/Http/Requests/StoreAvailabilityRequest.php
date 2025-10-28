<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAvailabilityRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check() && in_array(auth()->user()->role, ['doctor','admin']); }
public function rules(): array {
  return [
    'date' => ['required','date'],
    'start_time' => ['required','date_format:H:i'],
    'end_time' => ['required','date_format:H:i','after:start_time'],
    'slot_duration_minutes' => ['required','integer','between:10,120'],
  ];
}
}
