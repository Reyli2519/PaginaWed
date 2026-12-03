<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class BcvRateService
{
    public const CACHE_KEY = 'bcv_usd_official_rate_v1';

    public const FALLBACK_RATE = 62.50;

    /**
     * Obtiene la tasa oficial USD/Bs del BCV (cacheada 30 minutos).
     *
     * @return array{rate: float, source: string, updated_at: string, is_live: bool}
     */
    public function getOfficialRate(bool $forceRefresh = false): array
    {
        if ($forceRefresh) {
            Cache::forget(self::CACHE_KEY);
        }

        return Cache::remember(self::CACHE_KEY, now()->addMinutes(30), function (): array {
            return $this->fetchFromApi();
        });
    }

    /**
     * @return array{rate: float, source: string, updated_at: string, is_live: bool}
     */
    protected function fetchFromApi(): array
    {
        // Fuente principal: DolarAPI Venezuela (Tasa Oficial BCV)
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->get('https://ve.dolarapi.com/v1/dolares/oficial');

            if ($response->successful()) {
                $data = $response->json();
                $rate = (float) ($data['promedio'] ?? 0);

                if ($rate > 0) {
                    $updatedAt = ! empty($data['fechaActualizacion'])
                        ? Carbon::parse($data['fechaActualizacion'])->setTimezone('America/Caracas')->format('d/m/Y H:i')
                        : now('America/Caracas')->format('d/m/Y H:i');

                    return [
                        'rate' => round($rate, 2),
                        'source' => 'BCV Oficial (DolarAPI)',
                        'updated_at' => $updatedAt,
                        'is_live' => true,
                    ];
                }
            }
        } catch (\Throwable) {
            // Continuar al respaldo
        }

        // Fuente de respaldo: ExchangeRate API (VES)
        try {
            $fallback = Http::timeout(5)
                ->acceptJson()
                ->get('https://open.er-api.com/v6/latest/USD');

            if ($fallback->successful()) {
                $rate = (float) ($fallback->json('rates.VES') ?? 0);
                if ($rate > 0) {
                    return [
                        'rate' => round($rate, 2),
                        'source' => 'Referencia USD/VES',
                        'updated_at' => now('America/Caracas')->format('d/m/Y H:i'),
                        'is_live' => true,
                    ];
                }
            }
        } catch (\Throwable) {
            // Usar valor de respaldo local
        }

        return [
            'rate' => self::FALLBACK_RATE,
            'source' => 'Respaldo local',
            'updated_at' => now('America/Caracas')->format('d/m/Y H:i'),
            'is_live' => false,
        ];
    }
}
