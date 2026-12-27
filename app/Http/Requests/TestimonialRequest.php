<?php

namespace App\Http\Requests;

use App\Models\Testimonial;
use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        $testimonial = $this->route('testimonial');

        return $testimonial instanceof Testimonial
            ? $this->user()->can('update', $testimonial)
            : $this->user()->can('create', Testimonial::class);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'alumni_id' => $this->filled('alumni_id') ? $this->input('alumni_id') : null,
            'status_aktif' => $this->boolean('status_aktif'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'alumni_id' => ['nullable', 'integer', 'exists:alumni,id'],
            'kutipan' => ['required', 'string'],
            'nama' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'status_aktif' => ['boolean'],
        ];
    }
}
