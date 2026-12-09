<?php

namespace Database\Seeders;

use App\Models\FooterLink;
use App\Models\FooterSetting;
use Illuminate\Database\Seeder;

class FooterSeeder extends Seeder
{
    public function run(): void
    {
        if (! FooterSetting::query()->exists()) {
            FooterSetting::create(FooterSetting::defaults());
        }

        // Footer navigation follows the top-level mega menu items. Match any
        // rows created before menu keys existed by their label as well.
        foreach (FooterLink::menuItems() as $index => $item) {
            $link = FooterLink::query()
                ->where('section', 'navigation')
                ->where(function ($query) use ($item) {
                    $query->where('menu_key', $item['key'])
                        ->orWhere('label', $item['label']);
                })
                ->first();

            if ($link) {
                $link->update([
                    'menu_key' => $item['key'],
                    'label' => $item['label'],
                    'url' => $item['url'],
                    'sort_order' => $index + 1,
                ]);
            } else {
                FooterLink::create([
                    'section' => 'navigation',
                    'menu_key' => $item['key'],
                    'label' => $item['label'],
                    'url' => $item['url'],
                    'is_visible' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        // Remove leftover custom navigation links now that navigation is
        // driven by the fixed mega menu list.
        FooterLink::query()
            ->where('section', 'navigation')
            ->whereNull('menu_key')
            ->delete();

        foreach (FooterLink::defaults()['bottom'] as $index => $link) {
            $existing = FooterLink::query()
                ->where('section', 'bottom')
                ->where('label', $link['label'])
                ->first();

            if ($existing) {
                // Keep the admin-configured visibility, but make sure the link
                // points at the real legal page.
                $existing->update([
                    'url' => $link['url'],
                    'sort_order' => $index + 1,
                ]);
            } else {
                FooterLink::create([
                    'section' => 'bottom',
                    'label' => $link['label'],
                    'url' => $link['url'],
                    'is_visible' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}
