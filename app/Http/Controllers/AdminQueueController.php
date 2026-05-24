<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use Illuminate\Http\Request;
use App\Models\User;

class AdminQueueController extends Controller
{
    /**
     * Tampilkan daftar antrian hari ini dengan filter
     */
    public function index(Request $request)
    {
        $query = Queue::today()->with(['service', 'operator', 'user']);

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by service
        if ($request->has('service_id') && $request->service_id !== '') {
            $query->where('service_id', $request->service_id);
        }

        // Filter by operator
        if ($request->has('operator_id') && $request->operator_id !== '') {
            $query->where('operator_id', $request->operator_id);
        }

        $queues = $query->orderBy('queue_number')->paginate(20);
        $services = \App\Models\Service::active()->get();
        $operators = \App\Models\User::where('role', 'admin')->get();

        return view('admin.queues.index', compact('queues', 'services', 'operators'));
    }

    /**
     * Reset antrian hari ini
     */
    public function reset(Request $request)
    {
        $request->validate([]);

        Queue::today()->update(['status' => 'skipped']);

        return redirect()->route('admin.queues.index')->with('success', 'Antrian hari ini berhasil direset.');
    }
}
