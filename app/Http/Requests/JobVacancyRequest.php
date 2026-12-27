<?php

namespace App\Http\Requests;

use App\Models\JobVacancy;
use App\Support\Slug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class JobVacancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        $job = $this->route('job');

        return $job instanceof JobVacancy
            ? $this->user()->can('update', $job)
            : $this->user()->can('create', JobVacancy::class);
    }

    protected function prepareForValidation(): void
    {
        $job = $this->route('job');
        $id = $job instanceof JobVacancy ? $job->getKey() : null;
        $slug = Str::slug((string) $this->input('slug'));

        $this->merge([
            'slug' => $slug !== '' ? $slug : Slug::unik((string) $this->input('judul'), JobVacancy::class, $id),
            'tautan_lamar' => $this->filled('tautan_lamar') ? $this->input('tautan_lamar') : null,
            'status_aktif' => $this->boolean('status_aktif'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $job = $this->route('job');
        $id = $job instanceof JobVacancy ? $job->getKey() : null;

        return [
            'judul' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('jobs', 'slug')->ignore($id)],
            'perusahaan' => ['required', 'string', 'max:255'],
            'lokasi' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', Rule::in(JobVacancy::JENIS)],
            'deskripsi' => ['required', 'string'],
            'batas_lamaran' => ['required', 'date'],
            'tautan_lamar' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status_aktif' => ['boolean'],
        ];
    }
}
