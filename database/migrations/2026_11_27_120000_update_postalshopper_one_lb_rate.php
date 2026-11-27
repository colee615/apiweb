<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->replaceDefaultOnePoundRate(10.59, 10.57);
    }

    public function down(): void
    {
        $this->replaceDefaultOnePoundRate(10.57, 10.59);
    }

    private function replaceDefaultOnePoundRate(float $fromPrice, float $toPrice): void
    {
        $pageId = DB::table('site_pages')->where('slug', 'postalshopper')->value('id');
        if (! $pageId) {
            return;
        }

        $sectionId = DB::table('site_sections')
            ->where('site_page_id', $pageId)
            ->where('key', 'postalshopper_calculator')
            ->value('id');
        if (! $sectionId) {
            return;
        }

        $items = DB::table('site_section_items')
            ->where('site_section_id', $sectionId)
            ->where('type', 'postalshopper_rate')
            ->get(['id', 'data']);

        DB::transaction(function () use ($items, $fromPrice, $toPrice): void {
            foreach ($items as $item) {
                $data = is_array($item->data)
                    ? $item->data
                    : json_decode((string) $item->data, true);

                if (! is_array($data)
                    || (int) ($data['weight'] ?? 0) !== 1
                    || ! is_numeric($data['price'] ?? null)
                    || abs((float) $data['price'] - $fromPrice) > 0.001) {
                    continue;
                }

                $data['price'] = $toPrice;
                DB::table('site_section_items')->where('id', $item->id)->update([
                    'data' => json_encode($data, JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]);
            }
        });
    }
};
