<?php

namespace App\Http\Requests;

use App\Models\Post;
use App\Support\Slug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');

        return $post instanceof Post
            ? $this->user()->can('update', $post)
            : $this->user()->can('create', Post::class);
    }

    protected function prepareForValidation(): void
    {
        $post = $this->route('post');
        $id = $post instanceof Post ? $post->getKey() : null;
        $slug = Str::slug((string) $this->input('slug'));

        $this->merge([
            'slug' => $slug !== '' ? $slug : Slug::unik((string) $this->input('judul'), Post::class, $id),
            'menit_baca' => $this->filled('menit_baca') ? $this->input('menit_baca') : null,
            'published_at' => $this->filled('published_at') ? $this->input('published_at') : null,
            'penting' => $this->boolean('penting'),
            'status_aktif' => $this->boolean('status_aktif'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $post = $this->route('post');
        $id = $post instanceof Post ? $post->getKey() : null;

        return [
            'judul' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('posts', 'slug')->ignore($id)],
            'kategori' => ['nullable', 'string', 'max:100'],
            'ringkasan' => ['nullable', 'string'],
            'isi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gambar_alt' => ['nullable', 'string', 'max:255'],
            'penulis' => ['nullable', 'string', 'max:255'],
            'menit_baca' => ['nullable', 'integer', 'min:1', 'max:600'],
            'penting' => ['boolean'],
            'status_aktif' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
