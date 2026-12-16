<?php

namespace App\Http\Requests\User;

use App\Models\JadwalBelajar;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JadwalBelajarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $account = $this->user();
        if (! $account || ! $account->isUser()) {
            return false;
        }

        $jadwal = $this->route('jadwal_belajar');
        if ($jadwal !== null) {
            $student = $account->resolveUserProfile();

            return (int) $jadwal->user_id === (int) $student->id;
        }

        return true;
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
            'id_matakuliah' => [
                'required',
                'integer',
                Rule::exists('mata_kuliah', 'id_mata_kuliah')
                    ->where(fn ($query) => $query->where('user_id', $student->id)),
            ],
            'materi' => ['required', 'string', 'max:255'],
            'tanggal_belajar' => ['required', 'date'],
            'durasi_belajar' => ['required', 'integer', 'min:5', 'max:1440'],
            'status' => ['required', 'string', Rule::in(JadwalBelajar::STATUS_OPTIONS)],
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
            'id_matakuliah.required' => 'Mata kuliah wajib dipilih.',
            'id_matakuliah.exists' => 'Mata kuliah yang dipilih tidak valid.',
            'materi.required' => 'Materi pembelajaran wajib diisi.',
            'materi.max' => 'Materi pembelajaran maksimal 255 karakter.',
            'tanggal_belajar.required' => 'Tanggal belajar wajib diisi.',
            'tanggal_belajar.date' => 'Format tanggal belajar tidak valid.',
            'durasi_belajar.required' => 'Durasi belajar wajib diisi.',
            'durasi_belajar.integer' => 'Durasi belajar harus berupa angka menit.',
            'durasi_belajar.min' => 'Durasi belajar minimal 5 menit.',
            'durasi_belajar.max' => 'Durasi belajar maksimal 1440 menit.',
            'status.required' => 'Status penyelesaian wajib dipilih.',
            'status.in' => 'Status penyelesaian tidak valid.',
        ];
    }
}
