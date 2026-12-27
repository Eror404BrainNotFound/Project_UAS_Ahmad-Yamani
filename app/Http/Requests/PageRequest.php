<?php

namespace App\Http\Requests;

use App\Models\Page;
use App\Support\Slug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $page = $this->route('page');

        return $page instanceof Page
            ? $this->user()->can('update', $page)
            : $this->user()->can('create', Page::class);
    }

    protected function prepareForValidation(): void
    {
        $page = $this->route('page');
        $id = $page instanceof Page ? $page->getKey() : null;
        $slug = Str::slug((string) $this->input('slug'));

        $this->merge([
            'slug' => $slug !== '' ? $slug : Slug::unik((string) $this->input('judul'), Page::class, $id),
            'status_aktif' => $this->boolean('status_aktif'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $page = $this->route('page');
        $id = $page instanceof Page ? $page->getKey() : null;

        return [
            'judul' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('pages', 'slug')->ignore($id)],
            'ringkasan' => ['nullable', 'string'],
            'konten' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'meta_judul' => ['nullable', 'string', 'max:255'],
            'meta_deskripsi' => ['nullable', 'string'],
            'status_aktif' => ['boolean'],
        ];
    }
}
