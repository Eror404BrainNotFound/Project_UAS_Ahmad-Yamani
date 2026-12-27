<?php

namespace App\Http\Requests;

use App\Models\StudyProgram;
use App\Support\Slug;
use App\Support\Teks;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        $program = $this->route('program');

        return $program instanceof StudyProgram
            ? $this->user()->can('update', $program)
            : $this->user()->can('create', StudyProgram::class);
    }

    protected function prepareForValidation(): void
    {
        $program = $this->route('program');
        $id = $program instanceof StudyProgram ? $program->getKey() : null;
        $slug = Str::slug((string) $this->input('slug'));

        $prospek = $this->input('prospek_karier');
        if (is_string($prospek)) {
            $prospek = Teks::baris($prospek);
        }

        $this->merge([
            'slug' => $slug !== '' ? $slug : Slug::unik((string) $this->input('nama'), StudyProgram::class, $id),
            'prospek_karier' => is_array($prospek) ? array_values($prospek) : [],
            'status_aktif' => $this->boolean('status_aktif'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $program = $this->route('program');
        $id = $program instanceof StudyProgram ? $program->getKey() : null;

        return [
            'nama' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('study_programs', 'slug')->ignore($id)],
            'jenjang' => ['required', 'string', 'in:D3,S1,S2,S3'],
            'deskripsi' => ['nullable', 'string'],
            'prospek_karier' => ['nullable', 'array'],
            'prospek_karier.*' => ['string', 'max:255'],
            'persentase_terserap' => ['nullable', 'integer', 'min:0', 'max:100'],
            'mitra' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'status_aktif' => ['boolean'],
        ];
    }
}
