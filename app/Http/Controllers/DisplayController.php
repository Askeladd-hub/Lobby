<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DisplayController extends Controller
{
    /**
     * Tampilkan halaman display antrian
     */
    public function index()
    {
        $currentQueue = Queue::getCurrentQueue();
        $upcomingQueues = Queue::getUpcomingQueues();
        $waitingCount = Queue::today()->waiting()->count();
        $estimatedWaitTime = Queue::estimateWaitTime();

        return view('display.index', [
            'currentQueue' => $currentQueue,
            'upcomingQueues' => $upcomingQueues,
            'waitingCount' => $waitingCount,
            'estimatedWaitTime' => $estimatedWaitTime,
        ]);
    }

    /**
     * Tampilkan dashboard dengan desain modern
     */
    public function dashboard()
    {
        // Get current queue (being called)
        $currentQueue = Queue::with('user')->find(Queue::getCurrentQueue()?->id);

        // Get waiting queues for today
        $waitingQueues = Queue::today()
            ->with('user')
            ->where('status', 'waiting')
            ->orderBy('queue_number')
            ->limit(10)
            ->get();

        // Get all services
        $services = Service::active()->get();

        // Get history (last 10 served/skipped queues today)
        $history = Queue::today()
            ->with('user')
            ->whereIn('status', ['served', 'skipped'])
            ->latest('updated_at')
            ->limit(10)
            ->get();

        return view('display.dashboard', [
            'currentQueue' => $currentQueue,
            'waitingQueues' => $waitingQueues,
            'services' => $services,
            'history' => $history,
        ]);
    }

    /**
     * Get current and waiting queues via AJAX (untuk live update)
     */
    public function getQueueData()
    {
        $currentQueue = Queue::with('user')->find(Queue::getCurrentQueue()?->id);
        $waitingQueues = Queue::today()
            ->with('user')
            ->where('status', 'waiting')
            ->orderBy('queue_number')
            ->limit(10)
            ->get();

        $history = Queue::today()
            ->with('user')
            ->whereIn('status', ['served', 'skipped'])
            ->latest('updated_at')
            ->limit(10)
            ->get();

        return response()->json([
            'current' => $currentQueue,
            'waiting' => $waitingQueues,
            'history' => $history,
        ]);
    }

    /**
     * Ambil nomor antrian via AJAX
     */
    public function takeQueue(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $queueNumber = Queue::getNextQueueNumber();

        $queueData = [
            'queue_number' => $queueNumber,
            'service_id' => $validated['service_id'],
            'status' => 'waiting',
            'queue_date' => Carbon::today(),
        ];

        if ($user = auth()->user()) {
            $queueData['user_id'] = $user->id;
            $queueData['guest_name'] = $user->name;
        } else {
            $queueData['guest_name'] = 'Tamu ' . $queueNumber;
        }

        $queue = Queue::create($queueData);

        return response()->json([
            'success' => true,
            'queue_number' => str_pad($queueNumber, 3, '0', STR_PAD_LEFT),
            'message' => 'Nomor antrian berhasil diambil',
        ]);
    }
}
