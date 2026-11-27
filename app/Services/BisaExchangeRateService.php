<?php

namespace App\Services;

use App\Models\PostalShopperExchangeRate;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class BisaExchangeRateService
{
    public function fetchAndStore(): PostalShopperExchangeRate
    {
        $url = (string) config('services.bisa.exchange_rates_url');
        if ($url === '') {
            throw new RuntimeException('No se configuró la URL de tipo de cambio BISA.');
        }

        $response = Http::withHeaders([
            'Accept' => 'text/html',
            'User-Agent' => 'Mozilla/5.0 (compatible; PostalShopperRateBot/1.0)',
        ])
            ->timeout(30)
            ->get($url)
            ->throw();

        $html = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', ' ', $response->body()) ?? $response->body();
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[\p{Z}\s]+/u', ' ', $text) ?? $text;

        $pattern = '/D[oó]lar\s+Compra[^0-9]{0,20}([0-9][0-9.,]*)[^0-9]{0,40}D[oó]lar\s+Venta[^0-9]{0,20}([0-9][0-9.,]*)/iu';
        if (! preg_match($pattern, $text, $matches)) {
            throw new RuntimeException('No se encontraron las tasas de compra y venta de dólar en BISA.');
        }

        $buyRate = $this->parseRate($matches[1]);
        $sellRate = $this->parseRate($matches[2]);

        return PostalShopperExchangeRate::query()->create([
            'buy_rate' => $buyRate,
            'sell_rate' => $sellRate,
            'source_url' => $url,
            'fetched_at' => now('UTC'),
        ]);
    }

    private function parseRate(string $value): float
    {
        $normalized = str_replace(',', '.', trim($value));
        if (! is_numeric($normalized)) {
            throw new RuntimeException('BISA publicó un valor de tipo de cambio no numérico.');
        }

        $rate = (float) $normalized;
        if (! is_finite($rate) || $rate <= 0 || $rate > 1000) {
            throw new RuntimeException('BISA publicó un valor de tipo de cambio fuera de rango.');
        }

        return round($rate, 6);
    }
}
