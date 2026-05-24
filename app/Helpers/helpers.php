<?php

if (!function_exists('getServiceIcon')) {
    /**
     * Get Font Awesome icon based on service name
     */
    function getServiceIcon($serviceName)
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
