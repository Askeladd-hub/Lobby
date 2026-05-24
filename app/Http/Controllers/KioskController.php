<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KioskController extends Controller
{
    /**
     * Tampilkan halaman kiosk
     */
    public function index()
    {
        $services = Service::active()->get();
        return view('kiosk.index', compact('services'));
    }

    /**
     * Ambil nomor antrian
     */
    public function take(Request $request)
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

        $waitingCount = Queue::today()
            ->where('service_id', $validated['service_id'])
            ->where('status', 'waiting')
            ->count();

        // Estimasi waktu tunggu
        $estimatedWaitTime = ($waitingCount - 1) * 5; // -1 karena ini yang baru

        return view('kiosk.result', [
            'queueNumber' => $queueNumber,
            'serviceName' => $service->name,
            'estimatedWaitTime' => max(0, $estimatedWaitTime),
            'queue' => $queue,
        ]);
    }

    /**
     * Tampilkan halaman untuk mengecek status antrian
     */
    public function checkStatus()
    {
        return view('kiosk.check-status');
    }

    /**
     * Proses pencarian status antrian
     */
    public function statusResult(Request $request)
    {
        $validated = $request->validate([
            'queue_number' => 'required|integer|min:1',
        ]);

        $queue = Queue::where('queue_number', $validated['queue_number'])
            ->today()
            ->first();

        if (!$queue) {
            return view('kiosk.status-not-found', [
                'queueNumber' => $validated['queue_number'],
            ]);
        }

        $statusMessages = [
            'waiting' => 'Anda masih dalam antrian dan menunggu untuk dipanggil',
            'called' => 'Anda sudah dipanggil! Silakan pergi ke counter yang ditunjukkan',
            'served' => 'Anda sudah selesai dilayani',
            'skipped' => 'Antrian Anda di-skip, silakan hubungi petugas',
        ];

        $statusColors = [
            'waiting' => 'yellow',
            'called' => 'red',
            'served' => 'green',
            'skipped' => 'gray',
        ];

        return view('kiosk.status-result', [
            'queue' => $queue,
            'statusMessage' => $statusMessages[$queue->status] ?? 'Status tidak diketahui',
            'statusColor' => $statusColors[$queue->status] ?? 'gray',
        ]);
    }
}
