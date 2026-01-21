<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSchoolRequest;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class SchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = School::query();
        
        // Search functionality
        $search = $request->input('search', '');
        if ($search) {
            $query->where('nama_sekolah', 'LIKE', "%{$search}%")
                  ->orWhere('alamat', 'LIKE', "%{$search}%")
                  ->orWhere('kepala_sekolah', 'LIKE', "%{$search}%");
        }
        
        // Sort/Filter functionality
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'ASC');
                break;
            case 'name_asc':
                $query->orderBy('nama_sekolah', 'ASC');
                break;
            case 'name_desc':
                $query->orderBy('nama_sekolah', 'DESC');
                break;
            case 'students_asc':
                $query->orderBy('jumlah_siswa', 'ASC');
                break;
            case 'students_desc':
                $query->orderBy('jumlah_siswa', 'DESC');
                break;
            default: // newest
                $query->orderBy('created_at', 'DESC');
        }
        
        $schools = $query->paginate(15)->appends($request->query());
        
        return view('schools.index', compact('schools', 'search', 'sort'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('schools.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSchoolRequest $request): RedirectResponse
    {
        $data = $request->validated();
        
        // Handle file upload
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('schools', $filename, 'public');
            $data['foto'] = 'schools/' . $filename;
        }
        
        School::create($data);
        
        return redirect()
            ->route('schools.index')
            ->with('success', 'Data sekolah berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(School $school): View
    {
        return view('schools.show', compact('school'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(School $school): View
    {
        return view('schools.edit', compact('school'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreSchoolRequest $request, School $school): RedirectResponse
    {
        $data = $request->validated();
        
        // Handle file upload
        if ($request->hasFile('foto')) {
            // Delete old file if exists
            if ($school->foto && Storage::disk('public')->exists($school->foto)) {
                Storage::disk('public')->delete($school->foto);
            }
            
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('schools', $filename, 'public');
            $data['foto'] = 'schools/' . $filename;
        }
        
        $school->update($data);
        
        return redirect()
            ->route('schools.index')
            ->with('success', 'Data sekolah berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(School $school): RedirectResponse
    {
        $school->delete();
        
        return redirect()
            ->route('schools.index')
            ->with('success', 'Data sekolah berhasil dihapus.');
    }
}
