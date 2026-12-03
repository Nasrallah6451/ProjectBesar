<?php

namespace App\Http\Controllers;

use App\Models\ModelUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    /**
     * Daftar peran resmi pada aplikasi SmartKebun.
     *
     * @var array<int, string>
     */
    protected const ROLES = [
        'admin',
        'petugas',
        'pengunjung',
    ];

    /**
     * Mengambil data pengguna yang sedang login.
     */
    protected function currentUser(): ?ModelUser
    {
        $user = Auth::user();

        return $user instanceof ModelUser ? $user : null;
    }

    /**
     * Mengambil nama peran pengguna aktif (default: pengunjung).
     */
    protected function currentRole(): string
    {
        return $this->currentUser()?->role ?? 'pengunjung';
    }

    /**
     * Memeriksa apakah peran pengguna aktif termasuk dalam daftar peran yang diizinkan.
     *
     * @param  string  ...$roles
     */
    protected function hasRole(string ...$roles): bool
    {
        return in_array($this->currentRole(), $roles, true);
    }

    /**
     * Mengembalikan redirect dengan pesan sukses terstandar.
     */
    protected function redirectSuccess(string $routeName, string $message, array $parameters = []): RedirectResponse
    {
        return redirect()
            ->route($routeName, $parameters)
            ->with('success', $message);
    }

    /**
     * Mengembalikan redirect dengan pesan error terstandar.
     */
    protected function redirectError(string $routeName, string $message, array $parameters = []): RedirectResponse
    {
        return redirect()
            ->route($routeName, $parameters)
            ->with('error', $message);
    }

    /**
     * Mengembalikan respons JSON terstandar untuk kebutuhan endpoint/API internal.
     */
    protected function jsonSuccess(mixed $data = null, string $message = 'Berhasil', int $status = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    /**
     * Mengembalikan respons JSON error terstandar.
     */
    protected function jsonError(string $message = 'Terjadi kesalahan', int $status = 400, mixed $errors = null): JsonResponse
    {
        $payload = [
            'status' => 'error',
            'message' => $message,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }
}