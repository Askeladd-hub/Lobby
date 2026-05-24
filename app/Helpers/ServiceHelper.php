<?php

namespace App\Helpers;

class ServiceHelper
{
    /**
     * Get Font Awesome icon based on service name
     */
    public static function getServiceIcon($serviceName)
    {
        $icons = [
            'Administrasi' => 'building',
            'BK (Bimbingan Konseling)' => 'comments',
            'Kepala Sekolah' => 'crown',
            'TU (Tata Usaha)' => 'file-alt',
        ];

        return $icons[$serviceName] ?? 'briefcase';
    }
}
