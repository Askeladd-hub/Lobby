<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Notifications\QueueCalled;

class OperatorController extends Controller
{
    /**
     * Dashboard Operator
     */
    public function index()
    {
        $today = Carbon::today();

        // Counter
        $totalToday = Queue::today()->count();
        $servedToday = Queue::today()->served()->count();
        $waitingToday = Queue::today()->waiting()->count();

        // Antrian yang sedang dipanggil
        $currentQueue = Queue::getCurrentQueue();

        // Daftar antrian hari ini
        $queues = Queue::today()->with(['service', 'user'])->orderBy('queue_number')->get();

        return view('operator.dashboard', [
            'totalToday' => $totalToday,
            'servedToday' => $servedToday,
            'waitingToday' => $waitingToday,
            'currentQueue' => $currentQueue,
            'queues' => $queues,
        ]);
    }

    /**
     * Panggil antrian berikutnya
     */
    public function callNext(Request $request)
    {
        // Selesaikan antrian yang sedang dipanggil
        $currentQueue = Queue::getCurrentQueue();
        if ($currentQueue) {
            $currentQueue->update(['status' => 'served']);
        }

        // Ambil antrian waiting terlama
        $nextQueue = Queue::today()
            ->where('status', 'waiting')
            ->orderBy('queue_number')
            ->first();

        if ($nextQueue) {
            $nextQueue->update([
                'status' => 'called',
                'operator_id' => auth()->id(),
            ]);
            // Load user relation and notify if this queue belongs to a registered user
            $nextQueue->load('user', 'service');
            if ($nextQueue->user) {
                $nextQueue->user->notify(new QueueCalled($nextQueue));
            }
            
            // Return JSON jika AJAX, redirect jika form biasa
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'queue' => $nextQueue]);
            }
            return redirect()->back()->with('success', 'Antrian berhasil dipanggil');
        }

        $message = 'Tidak ada antrian yang menunggu';
        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'message' => $message]);
        }
        return redirect()->back()->with('error', $message);
    }

    /**
     * Ulangi panggilan
     */
    public function recall(Request $request)
    {
        $currentQueue = Queue::getCurrentQueue();

        if (!$currentQueue) {
            $message = 'Tidak ada antrian yang dipanggil';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message]);
            }
            return redirect()->back()->with('error', $message);
        }

        $currentQueue->update(['updated_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'queue' => $currentQueue]);
        }
        return redirect()->back()->with('success', 'Antrian berhasil diulangi');
    }

    /**
     * Tandai selesai
     */
    public function markServed(Request $request)
    {
        $currentQueue = Queue::getCurrentQueue();

        if (!$currentQueue) {
            $message = 'Tidak ada antrian yang dipanggil';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message]);
            }
            return redirect()->back()->with('error', $message);
        }

        $currentQueue->update(['status' => 'served']);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Antrian berhasil ditandai selesai']);
        }
        return redirect()->back()->with('success', 'Antrian berhasil ditandai selesai');
    }

    /**
     * Lewat antrian saat ini
     */
    public function skip(Request $request)
    {
        $currentQueue = Queue::getCurrentQueue();

        if (!$currentQueue) {
            $message = 'Tidak ada antrian yang dipanggil';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message]);
            }
            return redirect()->back()->with('error', $message);
        }

        $currentQueue->update(['status' => 'skipped']);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Antrian berhasil di-skip']);
        }
        return redirect()->back()->with('success', 'Antrian berhasil di-skip');
    }

    /**
     * Tambah antrian manual
     */
    public function addQueue(Request $request)
    {
        $validated = $request->validate([
            'guest_name' => 'required|string|max:255',
            'service_id' => 'required|exists:services,id',
        ]);

        $queueNumber = Queue::getNextQueueNumber();

        Queue::create([
            'queue_number' => $queueNumber,
            'guest_name' => $validated['guest_name'],
            'service_id' => $validated['service_id'],
            'status' => 'waiting',
            'queue_date' => Carbon::today(),
        ]);

        return redirect()->route('operator.dashboard')->with('success', 'Antrian baru berhasil ditambahkan.');
    }
}
