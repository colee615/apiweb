<?php

namespace App\Console\Commands;

use App\Services\BisaExchangeRateService;
use Illuminate\Console\Command;
use Throwable;

class SyncBisaExchangeRate extends Command
{
    protected $signature = 'postalshopper:sync-bisa-rate';

    protected $description = 'Consulta y guarda las tasas de compra y venta del dólar publicadas por BISA.';

    public function handle(BisaExchangeRateService $exchangeRateService): int
    {
        try {
            $rate = $exchangeRateService->fetchAndStore();
        } catch (Throwable $exception) {
            report($exception);
            $this->error('No se pudo actualizar el tipo de cambio BISA: ' . $exception->getMessage());

            return self::FAILURE;
        }

        $this->info(sprintf(
            'Tipo de cambio BISA guardado. Compra: Bs %s · Venta: Bs %s · Consultado: %s',
            $rate->buy_rate,
            $rate->sell_rate,
            $rate->fetched_at->timezone('America/La_Paz')->format('d/m/Y H:i:s')
        ));

        return self::SUCCESS;
    }
}
