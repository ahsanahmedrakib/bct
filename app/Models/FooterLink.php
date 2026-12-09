<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterLink extends Model
{
    protected $fillable = [
        'section',
        'menu_key',
        'label',
        'url',
        'is_visible',
        'sort_order',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
    ];

    /**
     * Top-level mega menu entries available to show in the footer.
     * The admin can toggle each of these on or off.
     */
    public static function menuItems(): array
    {
        return [
            ['key' => 'it', 'label' => 'IT', 'url' => '/it-support'],
            ['key' => 'web', 'label' => 'Web', 'url' => '/web'],
            ['key' => 'internet', 'label' => 'Internet', 'url' => '/internet'],
            ['key' => 'cloud', 'label' => 'Cloud', 'url' => '/cloud'],
            ['key' => 'voice', 'label' => 'Voice', 'url' => '/voice'],
            ['key' => 'industries', 'label' => 'Industries', 'url' => '/industries'],
            ['key' => 'pages', 'label' => 'Pages', 'url' => '/about'],
            ['key' => 'contact', 'label' => 'Contact', 'url' => '/contact'],
        ];
    }

    public static function defaults(): array
    {
        return [
            'navigation' => array_map(
                fn (array $item) => $item + ['is_visible' => true],
                static::menuItems()
            ),
            'bottom' => [
                ['label' => 'Terms & Conditions', 'url' => '/terms-conditions', 'is_visible' => true],
                ['label' => 'Privacy Policy', 'url' => '/privacy-policy', 'is_visible' => true],
                ['label' => 'Refund Policy', 'url' => '/refund-policy', 'is_visible' => true],
            ],
        ];
    }
}
