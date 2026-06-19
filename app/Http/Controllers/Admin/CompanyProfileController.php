<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CompanyProfileRequest;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function index(Request $request)
    {
        $profiles = CompanyProfile::orderBy('order')->paginate(10)->withQueryString();
        return view('admin.profiles.index', compact('profiles'));
    }

    public function create()
    {
        return view('admin.profiles.create');
    }

    public function store(CompanyProfileRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'profiles');
        }
        CompanyProfile::create($data);
        return redirect()->route('admin.profiles.index')
            ->with('success', 'Data profil berhasil ditambahkan.');
    }

    public function show(CompanyProfile $profile)
    {
        return view('admin.profiles.show', compact('profile'));
    }

    public function edit(CompanyProfile $profile)
    {
        return view('admin.profiles.edit', compact('profile'));
    }

    public function update(CompanyProfileRequest $request, CompanyProfile $profile)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $this->deleteImage($profile->image, 'profiles');
            $data['image'] = $this->uploadImage($request->file('image'), 'profiles');
        }
        $profile->update($data);
        return redirect()->route('admin.profiles.index')
            ->with('success', 'Data profil berhasil diperbarui.');
    }

    public function destroy(CompanyProfile $profile)
    {
        $this->deleteImage($profile->image, 'profiles');
        $profile->delete();
        return redirect()->route('admin.profiles.index')
            ->with('success', 'Data profil berhasil dihapus.');
    }

    private function uploadImage($file, string $folder): string
    {
        $name = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/'.$folder), $name);
        return $name;
    }

    private function deleteImage(?string $filename, string $folder): void
    {
        if ($filename) {
            $path = public_path('uploads/'.$folder.'/'.$filename);
            if (file_exists($path)) { unlink($path); }
        }
    }
}
