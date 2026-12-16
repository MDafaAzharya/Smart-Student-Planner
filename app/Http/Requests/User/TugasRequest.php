<?php

namespace App\Http\Requests\User;

use App\Models\Tugas;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TugasRequest extends FormRequest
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

        return [
            'id_matkul' => [
                'required',
                'integer',
                Rule::exists('mata_kuliah', 'id_mata_kuliah')
                    ->where(fn ($query) => $query->where('user_id', $student->id)),
            ],
            'nama_tugas' => ['required', 'string', 'max:255'],
            'jenis_tugas' => ['required', 'string', Rule::in(Tugas::JENIS_OPTIONS)],
            'tempat_pengumpulan' => ['nullable', 'string', 'max:255'],
            'deadline' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'file_tugas' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,jpg,jpeg,png,zip,rar',
                'max:10240',
            ],
            'file_jawaban_tugas' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,jpg,jpeg,png,zip,rar',
                'max:10240',
            ],
            'status' => ['required', 'string', Rule::in(Tugas::STATUS_OPTIONS)],
            'hapus_file_tugas' => ['nullable', 'boolean'],
            'hapus_file_jawaban_tugas' => ['nullable', 'boolean'],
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
            'id_matkul.required' => 'Mata kuliah wajib dipilih.',
            'id_matkul.exists' => 'Mata kuliah yang dipilih tidak valid.',
            'nama_tugas.required' => 'Nama tugas wajib diisi.',
            'nama_tugas.max' => 'Nama tugas maksimal 255 karakter.',
            'jenis_tugas.required' => 'Jenis tugas wajib dipilih.',
            'jenis_tugas.in' => 'Jenis tugas tidak valid.',
            'tempat_pengumpulan.max' => 'Tempat pengumpulan maksimal 255 karakter.',
            'deadline.required' => 'Deadline wajib diisi.',
            'deadline.date' => 'Format deadline tidak valid.',
            'notes.max' => 'Catatan maksimal 2000 karakter.',
            'file_tugas.file' => 'File tugas harus berupa berkas yang valid.',
            'file_tugas.mimes' => 'Format file tugas tidak didukung (pdf, doc/x, xls/x, ppt/x, txt, jpg, png, zip, rar).',
            'file_tugas.max' => 'Ukuran file tugas maksimal 10 MB.',
            'file_jawaban_tugas.file' => 'File jawaban harus berupa berkas yang valid.',
            'file_jawaban_tugas.mimes' => 'Format file jawaban tidak didukung (pdf, doc/x, xls/x, ppt/x, txt, jpg, png, zip, rar).',
            'file_jawaban_tugas.max' => 'Ukuran file jawaban maksimal 10 MB.',
            'status.required' => 'Status tugas wajib dipilih.',
            'status.in' => 'Status tugas tidak valid.',
        ];
    }
}
