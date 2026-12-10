<?php

namespace App\Helpers;

class ChartHelper
{
    /**
     * Dapatkan warna berdasarkan jenjang pendidikan
     * 
     * @param string $lembaga Nama lembaga pendidikan
     * @return array ['color' => 'rgb(...)', 'borderColor' => 'rgb(...)']
     */
    public static function getJenjangColor($lembaga)
    {
        $lembaga = strtoupper($lembaga);
        
        // SD / MI -> Biru
        // Cek "MI " (dengan spasi) atau dimulai dengan "MI" untuk hindari match "MADRASAH" atau "MAMB..."
        if (preg_match('/\b(SD|MI)\s|\b(SD|MI)$/i', $lembaga)) {
            return [
                'color' => 'rgb(37, 99, 235)',
                'borderColor' => 'rgb(29, 78, 216)'
            ];
        }
        
        // SMP / MTS / MTSN -> Hijau
        if (preg_match('/\b(SMP|MTS|MTSN)\b/i', $lembaga)) {
            return [
                'color' => 'rgb(22, 163, 74)',
                'borderColor' => 'rgb(21, 128, 61)'
            ];
        }
        
        // SMA / MA / SMK / MAN -> Ungu
        if (preg_match('/\b(SMA|MA|SMK|MAN)\b/i', $lembaga)) {
            return [
                'color' => 'rgb(147, 51, 234)',
                'borderColor' => 'rgb(126, 34, 206)'
            ];
        }
        
        // Default -> Abu-abu
        return [
            'color' => 'rgba(100, 100, 100, 0.8)',
            'borderColor' => 'rgba(80, 80, 80, 1)'
        ];
    }
}