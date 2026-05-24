<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Tampilkan daftar semua user
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Tampilkan form tambah user
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Simpan user baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,user',
            'is_active' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', false);

        User::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit user
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|in:admin,user',
            'is_active' => 'boolean',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->boolean('is_active', false);

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Hapus user
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }

    /**
     * Tampilkan dashboard user
     */
    public function dashboard()
    {
        $services = \App\Models\Service::active()->get();
        $notifications = auth()->user()->unreadNotifications->take(10);
        return view('user.dashboard', compact('services'))->with('notifications', $notifications);
    }

    /**
     * Ambil nomor antrian untuk user yang login
     */
    public function takeQueue(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
        ]);

        $service = \App\Models\Service::findOrFail($validated['service_id']);
        $queueNumber = \App\Models\Queue::getNextQueueNumber();

        // Ensure we have the authenticated user
        $authenticatedUser = auth()->user();
        if (!$authenticatedUser) {
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
        }

        $queue = \App\Models\Queue::create([
            'queue_number' => $queueNumber,
            'guest_name' => $authenticatedUser->name,
            'user_id' => $authenticatedUser->id,
            'service_id' => $validated['service_id'],
            'status' => 'waiting',
            'queue_date' => \Carbon\Carbon::today(),
        ]);

        $waitingCount = \App\Models\Queue::today()
            ->where('service_id', $validated['service_id'])
            ->where('status', 'waiting')
            ->count();

        // Estimasi waktu tunggu
        $estimatedWaitTime = ($waitingCount - 1) * 5; // -1 karena ini yang baru

        return view('user.result', [
            'queueNumber' => $queueNumber,
            'serviceName' => $service->name,
            'estimatedWaitTime' => max(0, $estimatedWaitTime),
            'queue' => $queue,
        ]);
    }
}
