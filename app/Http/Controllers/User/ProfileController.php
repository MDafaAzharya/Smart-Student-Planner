<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\ProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    /**
     * Display the authenticated student's profile page.
     */
    public function index(Request $request): View
    {
        $account = $request->user();
        $student = $account->resolveUserProfile();

        return view('dashboard.pages.user.profile.index', [
            'account' => $account,
            'student' => $student,
        ]);
    }

    /**
     * Update the authenticated student's profile, email, and profile picture.
     */
    public function update(ProfileRequest $request): RedirectResponse
    {
        $account = $request->user();
        $student = $account->resolveUserProfile();
        $validated = $request->validated();

        $profilePicturePath = $student->profile_picture;

        if ($request->boolean('hapus_profile_picture') && $profilePicturePath) {
            $this->deleteProfilePicture($profilePicturePath);
            $profilePicturePath = null;
        }

        if ($request->hasFile('profile_picture')) {
            $this->deleteProfilePicture($profilePicturePath);
            $profilePicturePath = $this->storeProfilePicture($request->file('profile_picture'), $student->id);
        }

        DB::transaction(function () use ($account, $student, $validated, $profilePicturePath): void {
            $newEmail = strtolower(trim($validated['email']));
            if ($account->email !== $newEmail) {
                $account->editEmail($newEmail);
            }

            $student->editProfile([
                'nama' => trim($validated['nama']),
                'pekerjaan' => isset($validated['pekerjaan']) ? (trim((string) $validated['pekerjaan']) ?: null) : null,
                'no_telepon' => isset($validated['no_telepon']) ? (trim((string) $validated['no_telepon']) ?: null) : null,
                'institusi' => isset($validated['institusi']) ? (trim((string) $validated['institusi']) ?: null) : null,
                'profile_picture' => $profilePicturePath,
            ]);
        });

        return redirect()
            ->route('user.profile.index')
            ->with('status', 'Profil berhasil diperbarui.');
    }

    /**
     * Stream the authenticated student's stored profile picture.
     */
    public function avatar(Request $request): StreamedResponse
    {
        $student = $request->user()->resolveUserProfile();

        if (! $student->profile_picture || ! Storage::disk('public')->exists($student->profile_picture)) {
            abort(404);
        }

        return Storage::disk('public')->response($student->profile_picture);
    }

    /**
     * Store uploaded profile picture inside storage/app/public/uploads/user/profile.
     */
    private function storeProfilePicture(UploadedFile $file, int $studentId): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'user_' . $studentId . '_' . time() . '_' . Str::lower(Str::random(6)) . '.' . $extension;

        return $file->storeAs('uploads/user/profile', $filename, 'public');
    }

    /**
     * Delete an existing profile picture file from public storage if present.
     */
    private function deleteProfilePicture(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
