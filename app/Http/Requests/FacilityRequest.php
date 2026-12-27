<?php

namespace App\Http\Requests;

use App\Models\Facility;
use App\Support\Slug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $facility = $this->route('facility');

        return $facility instanceof Facility
            ? $this->user()->can('update', $facility)
            : $this->user()->can('create', Facility::class);
    }

    protected function prepareForValidation(): void
    {
        $facility = $this->route('facility');
        $id = $facility instanceof Facility ? $facility->getKey() : null;
        $slug = Str::slug((string) $this->input('slug'));

        $this->merge([
            'slug' => $slug !== '' ? $slug : Slug::unik((string) $this->input('nama'), Facility::class, $id),
            'status_aktif' => $this->boolean('status_aktif'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $facility = $this->route('facility');
        $id = $facility instanceof Facility ? $facility->getKey() : null;

        return [
            'nama' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('facilities', 'slug')->ignore($id)],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gambar_alt' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'status_aktif' => ['boolean'],
        ];
    }
}
