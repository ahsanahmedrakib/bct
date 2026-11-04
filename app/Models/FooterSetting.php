<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    protected $fillable = [
        'about_text',
        'email',
        'phone1',
        'phone2',
        'head_office_address',
        'branch_office_address',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'instagram_url',
        'copyright_text',
    ];

    /**
     * The single footer settings row, with defaults when nothing has been
     * saved yet. Defaults mirror the original hard-coded footer content.
     */
    public static function current(): self
    {
        return static::query()->first() ?? new static(static::defaults());
    }

    public static function defaults(): array
    {
        return [
            'about_text' => 'Bismillah Computer & Technology provides modern and secure digital workplaces, focusing on the B2B and B2C market with comprehensive services in IT Managed Services, Telecommunications, Internet, Cloud, Web, Software, Domain, Hosting, and Cyber Security.',
            'email' => 'contact@bct.com.bd',
            'phone1' => '+880 1972-721388',
            'phone2' => '+880 9666-777100',
            'head_office_address' => 'House# 86, Road# Lake Drive, Sector#7, Uttara, Dhaka, Bangladesh',
            'branch_office_address' => 'House#6, Road# Shera Bangal Avenue, Block#B, Dolipara Uttara Dhaka-1230',
            'facebook_url' => 'https://www.facebook.com/bct.com.bd',
            'twitter_url' => 'https://twitter.com/bct.com.bd',
            'linkedin_url' => 'https://www.linkedin.com/company/bctbd/',
            'instagram_url' => 'https://www.instagram.com/bct.com.bd',
            'copyright_text' => 'Bismillah Computer & Technology. All Rights Reserved',
        ];
    }
}
