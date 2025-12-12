<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules(): array
    {
        return [
            'name'         => 'required|string|max:255',
            'description'  => 'required|string|min:20',
            'type'         => 'required|string|in:seminar,workshop,lecture,other',
            'date'         => 'required|date|after_or_equal:today',
            'organizer_id' => 'required|exists:organizers,id',
        ];
    }
}
