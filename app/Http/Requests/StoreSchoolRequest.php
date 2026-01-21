<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nama_sekolah' => 'required|string|max:255',
            'alamat' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'tahun_pembangunan' => 'required|integer|min:1900|max:' . date('Y'),
            'jumlah_siswa' => 'required|integer|min:1',
            'kepala_sekolah' => 'required|string|max:255',
            'jenis_sekolah' => 'required|in:SMA,SMK,MAN',
            'status' => 'required|in:Negeri,Swasta',
            'guru_bersertifikat' => 'required|integer|min:0',
            'fasilitas_lengkap' => 'nullable|boolean',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nama_sekolah.required' => 'Nama sekolah wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'latitude.required' => 'Latitude wajib diisi.',
            'latitude.numeric' => 'Latitude harus berupa angka.',
            'longitude.required' => 'Longitude wajib diisi.',
            'longitude.numeric' => 'Longitude harus berupa angka.',
            'tahun_pembangunan.required' => 'Tahun pembangunan wajib diisi.',
            'tahun_pembangunan.integer' => 'Tahun pembangunan harus berupa angka bulat.',
            'jumlah_siswa.required' => 'Jumlah siswa wajib diisi.',
            'jumlah_siswa.integer' => 'Jumlah siswa harus berupa angka bulat.',
            'kepala_sekolah.required' => 'Nama kepala sekolah wajib diisi.',
            'jenis_sekolah.required' => 'Jenis sekolah wajib diisi.',
            'jenis_sekolah.in' => 'Jenis sekolah harus SMA, SMK, atau MAN.',
            'status.required' => 'Status sekolah wajib diisi.',
            'status.in' => 'Status sekolah harus Negeri atau Swasta.',
            'guru_bersertifikat.required' => 'Jumlah guru bersertifikat wajib diisi.',
            'guru_bersertifikat.integer' => 'Jumlah guru bersertifikat harus berupa angka bulat.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
