<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAccountRequest;
use App\Models\Account;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class UserManagementController extends Controller
{
    /**
     * Display the account management page or return Yajra DataTables JSON.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $currentAdminId = (int) $request->user()->id;

            $query = Account::query()
                ->leftJoin('users', 'users.account_id', '=', 'accounts.id')
                ->leftJoin('admins', 'admins.account_id', '=', 'accounts.id')
                ->select([
                    'accounts.id',
                    'accounts.email',
                    'accounts.role',
                    'accounts.created_at',
                    DB::raw('COALESCE(users.nama, admins.nama, accounts.email) as nama'),
                    'users.pekerjaan',
                    'users.no_telepon',
                    'users.institusi',
                ]);

            if ($request->filled('role') && in_array($request->input('role'), [Account::ROLE_USER, Account::ROLE_ADMIN], true)) {
                $query->where('accounts.role', (string) $request->input('role'));
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->editColumn('nama', function (Account $account): string {
                    return '<span class="fw-semibold">' . e($account->nama) . '</span>';
                })
                ->filterColumn('nama', function ($query, string $keyword): void {
                    $query->where(function ($sub) use ($keyword) {
                        $sub->where('users.nama', 'like', "%{$keyword}%")
                            ->orWhere('admins.nama', 'like', "%{$keyword}%")
                            ->orWhere('accounts.email', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('pekerjaan', function ($query, string $keyword): void {
                    $query->where('users.pekerjaan', 'like', "%{$keyword}%");
                })
                ->filterColumn('no_telepon', function ($query, string $keyword): void {
                    $query->where('users.no_telepon', 'like', "%{$keyword}%");
                })
                ->filterColumn('institusi', function ($query, string $keyword): void {
                    $query->where('users.institusi', 'like', "%{$keyword}%");
                })
                ->editColumn('pekerjaan', fn (Account $account): string => e($account->pekerjaan ?: '-'))
                ->editColumn('no_telepon', fn (Account $account): string => e($account->no_telepon ?: '-'))
                ->editColumn('institusi', fn (Account $account): string => e($account->institusi ?: '-'))
                ->editColumn('role', function (Account $account): string {
                    $isAdmin = $account->role === Account::ROLE_ADMIN;
                    $class = $isAdmin ? 'ssp-role-admin' : 'ssp-role-user';
                    $label = $isAdmin ? 'Admin' : 'Mahasiswa';

                    return '<span class="ssp-role-pill ' . $class . '">' . $label . '</span>';
                })
                ->addColumn('aksi', function (Account $account) use ($currentAdminId): string {
                    $nama = e($account->nama);
                    $email = e($account->email);
                    $roleLabel = $account->role === Account::ROLE_ADMIN ? 'Admin' : 'Mahasiswa';
                    $pekerjaan = e($account->pekerjaan ?: '-');
                    $telepon = e($account->no_telepon ?: '-');
                    $institusi = e($account->institusi ?: '-');
                    $createdAt = e($account->created_at?->translatedFormat('j F Y H:i') ?? '-');
                    $deleteUrl = e(route('admin.users.destroy', $account->id));
                    $isSelf = (int) $account->id === $currentAdminId;

                    $viewBtn = '<button type="button" class="ssp-action-btn ssp-action-view btn-lihat-akun" '
                        . 'title="Lihat Detail" aria-label="Lihat Detail ' . $nama . '" '
                        . 'data-bs-toggle="modal" data-bs-target="#lihatAkunModal" '
                        . 'data-nama="' . $nama . '" data-email="' . $email . '" '
                        . 'data-role="' . e($roleLabel) . '" data-pekerjaan="' . $pekerjaan . '" '
                        . 'data-telepon="' . $telepon . '" data-institusi="' . $institusi . '" '
                        . 'data-created="' . $createdAt . '">'
                        . '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                        . '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>'
                        . '</svg></button>';

                    if ($isSelf) {
                        $deleteBtn = '<button type="button" class="ssp-action-btn ssp-action-delete opacity-50" '
                            . 'title="Tidak dapat menghapus akun yang sedang aktif" aria-label="Akun aktif" disabled>'
                            . '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                            . '<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>'
                            . '</svg></button>';
                    } else {
                        $deleteBtn = '<button type="button" class="ssp-action-btn ssp-action-delete btn-hapus-akun" '
                            . 'title="Hapus Akun" aria-label="Hapus Akun ' . $nama . '" '
                            . 'data-bs-toggle="modal" data-bs-target="#hapusAkunModal" '
                            . 'data-nama="' . $nama . '" data-email="' . $email . '" '
                            . 'data-url="' . $deleteUrl . '">'
                            . '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                            . '<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>'
                            . '</svg></button>';
                    }

                    return '<div class="d-flex align-items-center justify-content-center gap-1">'
                        . $viewBtn . $deleteBtn
                        . '</div>';
                })
                ->rawColumns(['nama', 'role', 'aksi'])
                ->toJson();
        }

        return view('dashboard.pages.admin.management-user.index');
    }

    /**
     * Store a newly created user or admin account.
     */
    public function store(StoreAccountRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated): void {
            $account = Account::create([
                'email' => strtolower(trim($validated['email'])),
                'password' => $validated['password'],
                'role' => $validated['role'],
            ]);

            if ($validated['role'] === Account::ROLE_ADMIN) {
                $account->admin()->create([
                    'nama' => trim($validated['nama']),
                ]);
            } else {
                $account->user()->create([
                    'nama' => trim($validated['nama']),
                    'pekerjaan' => isset($validated['pekerjaan']) ? (trim((string) $validated['pekerjaan']) ?: null) : null,
                    'no_telepon' => isset($validated['no_telepon']) ? (trim((string) $validated['no_telepon']) ?: null) : null,
                    'institusi' => isset($validated['institusi']) ? (trim((string) $validated['institusi']) ?: null) : null,
                ]);
            }
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Akun baru berhasil ditambahkan.');
    }

    /**
     * Delete the specified account (except the currently logged-in admin).
     */
    public function destroy(Request $request, Account $account): RedirectResponse
    {
        if ((int) $account->id === (int) $request->user()->id) {
            return redirect()
                ->route('admin.users.index')
                ->withErrors(['account' => 'Anda tidak dapat menghapus akun yang sedang Anda gunakan.']);
        }

        $account->loadMissing('user');
        $profilePicture = $account->user?->profile_picture;

        if ($profilePicture && Storage::disk('public')->exists($profilePicture)) {
            Storage::disk('public')->delete($profilePicture);
        }

        $account->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Akun berhasil dihapus.');
    }
}
