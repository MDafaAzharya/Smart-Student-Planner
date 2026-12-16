<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MataKuliahRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isUser();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $student = $this->user()->resolveUserProfile();
        $mataKuliah = $this->route('mata_kuliah');
        $ignoreId = is_object($mataKuliah) ? $mataKuliah->id_mata_kuliah : $mataKuliah;

        return [
            'nama_mata_kuliah' => [
                'required',
                'string',
                'max:150',
                Rule::unique('mata_kuliah', 'nama_mata_kuliah')
                    ->where(fn ($query) => $query->where('user_id', $student->id))
                    ->ignore($ignoreId, 'id_mata_kuliah'),
            ],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_mata_kuliah.required' => 'Nama mata kuliah wajib diisi.',
            'nama_mata_kuliah.max' => 'Nama mata kuliah maksimal 150 karakter.',
            'nama_mata_kuliah.unique' => 'Mata kuliah tersebut sudah ada dalam daftar Anda.',
        ];
    }
}
