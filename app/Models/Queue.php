<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\User;

class Queue extends Model
{
    use HasFactory;

    protected $table = 'queues';

    protected $fillable = [
        'queue_number',
        'guest_name',
        'user_id',
        'service_id',
        'status',
        'operator_id',
        'queue_date',
    ];

    protected $appends = [
        'display_name',
    ];

    protected static function booted()
    {
        static::saving(function (self $queue) {
            if ($queue->user_id) {
                $hasTamuName = $queue->guest_name === null || str_starts_with($queue->guest_name, 'Tamu ');
                if ($hasTamuName) {
                    $name = $queue->user?->name ?: \App\Models\User::find($queue->user_id)?->name;
                    if ($name) {
                        $queue->guest_name = $name;
                    }
                }
            }
        });
    }

    protected $casts = [
        'queue_date' => 'date',
    ];

    /**
     * Relasi ke Service
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Relasi ke User (operator)
     */
    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    /**
     * Relasi ke User (pemilik antrian)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope untuk mendapatkan antrian hari ini
     */
    public function scopeToday($query)
    {
        return $query->whereDate('queue_date', Carbon::today());
    }

    /**
     * Scope untuk mendapatkan antrian yang masih menunggu
     */
    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }

    /**
     * Scope untuk mendapatkan antrian yang sedang dipanggil
     */
    public function scopeCalled($query)
    {
        return $query->where('status', 'called');
    }

    /**
     * Scope untuk mendapatkan antrian yang sudah dilayani
     */
    public function scopeServed($query)
    {
        return $query->where('status', 'served');
    }

    /**
     * Scope untuk mendapatkan antrian yang di-skip
     */
    public function scopeSkipped($query)
    {
        return $query->where('status', 'skipped');
    }

    /**
     * Dapatkan antrian yang sedang dipanggil hari ini
     */
    public static function getCurrentQueue()
    {
        return self::today()
            ->with(['user', 'service'])
            ->where('status', 'called')
            ->latest('updated_at')
            ->first();
    }

    /**
     * Akses nama tampil untuk antrian
     */
    public function getDisplayNameAttribute()
    {
        // If user_id exists, try to get the user's name
        if ($this->user_id) {
            // Try to use the loaded relationship first
            if ($this->relationLoaded('user') && $this->user) {
                return $this->user->name;
            }
            // If relationship not loaded, fetch it
            $user = User::find($this->user_id);
            if ($user) {
                return $user->name;
            }
        }
        // Fall back to guest_name
        return $this->guest_name;
    }

    /**
     * Dapatkan nomor antrian berikutnya untuk hari ini
     */
    public static function getNextQueueNumber()
    {
        $lastQueue = self::today()->max('queue_number');
        return ($lastQueue ?? 0) + 1;
    }

    /**
     * Dapatkan daftar 5 antrian berikutnya setelah yang sedang dipanggil
     */
    public static function getUpcomingQueues()
    {
        return self::today()
            ->with('user')
            ->where('status', 'waiting')
            ->orderBy('queue_number')
            ->limit(5)
            ->get();
    }

    /**
     * Hitung estimasi waktu tunggu (dalam menit)
     */
    public static function estimateWaitTime()
    {
        $waitingCount = self::today()->waiting()->count();
        return $waitingCount * 5; // 5 menit per antrian
    }
}
