<?php

namespace App\Http\Requests;

use App\Models\Alumni;
use App\Models\StudyProgram;
use App\Support\Slug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AlumniRequest extends FormRequest
{
    public function authorize(): bool
    {
        $alumni = $this->route('alumni');

        return $alumni instanceof Alumni
            ? $this->user()->can('update', $alumni)
            : $this->user()->can('create', Alumni::class);
    }

    protected function prepareForValidation(): void
    {
        $alumni = $this->route('alumni');
        $id = $alumni instanceof Alumni ? $alumni->getKey() : null;
        $slug = Str::slug((string) $this->input('slug'));

        $programStudi = trim((string) $this->input('program_studi'));
        $programId = $this->input('study_program_id');

        if ($programStudi === '' && $programId) {
            $nama = StudyProgram::query()->whereKey($programId)->value('nama');
            if ($nama) {
                $programStudi = (string) $nama;
            }
        }

        $this->merge([
            'slug' => $slug !== '' ? $slug : Slug::unik((string) $this->input('nama'), Alumni::class, $id),
            'study_program_id' => $programId ?: null,
            'program_studi' => $programStudi,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $alumni = $this->route('alumni');
        $id = $alumni instanceof Alumni ? $alumni->getKey() : null;

        return [
            'nama' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('alumni', 'slug')->ignore($id)],
            'study_program_id' => ['nullable', 'integer', 'exists:study_programs,id'],
            'program_studi' => ['required', 'string', 'max:255'],
            'tahun_lulus' => ['required', 'integer', 'min:1950', 'max:2100'],
            'pekerjaan' => ['nullable', 'string', 'max:255'],
            'instansi' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
