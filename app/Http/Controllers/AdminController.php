<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function dashboard()
    {
        $today = \Carbon\Carbon::today();

        // Statistik hari ini
        $totalQueueToday = Queue::today()->count();
        $servedToday = Queue::today()->served()->count();
        $waitingToday = Queue::today()->waiting()->count();

        // Per layanan
        $queueByService = Queue::today()
            ->with('service')
            ->groupBy('service_id')
            ->selectRaw('service_id, count(*) as total')
            ->get()
            ->map(function ($item) {
                return [
                    'service' => $item->service->name,
                    'total' => $item->total,
                ];
            });

        // Per operator
        $queueByOperator = Queue::today()
            ->with('operator')
            ->whereNotNull('operator_id')
            ->groupBy('operator_id')
            ->selectRaw('operator_id, count(*) as total')
            ->get()
            ->map(function ($item) {
                return [
                    'operator' => $item->operator->name,
                    'total' => $item->total,
                ];
            });

        return view('admin.dashboard', [
            'totalQueueToday' => $totalQueueToday,
            'servedToday' => $servedToday,
            'waitingToday' => $waitingToday,
            'queueByService' => $queueByService,
            'queueByOperator' => $queueByOperator,
        ]);
    }
}
