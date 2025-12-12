<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrganizerRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules(): array
    {
        $organizerId = $this->route('organizer') ? $this->route('organizer')->id ?? $this->route('organizer') : null;

        return [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:organizers,email,' . $organizerId,
            'phone'      => 'required|string|max:50',
        ];
    }
}
