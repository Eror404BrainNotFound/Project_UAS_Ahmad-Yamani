<?php

namespace App\Http\Requests;

use App\Models\HeroSlide;
use Illuminate\Foundation\Http\FormRequest;

class HeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        $hero = $this->route('hero');

        return $hero instanceof HeroSlide
            ? $this->user()->can('update', $hero)
            : $this->user()->can('create', HeroSlide::class);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'status_aktif' => $this->boolean('status_aktif'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $hero = $this->route('hero');
        $baru = ! ($hero instanceof HeroSlide);

        return [
            'judul' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
            'gambar' => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gambar_alt' => ['nullable', 'string', 'max:255'],
            'tautan' => ['nullable', 'url', 'max:255'],
            'teks_tautan' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'status_aktif' => ['boolean'],
        ];
    }
}
