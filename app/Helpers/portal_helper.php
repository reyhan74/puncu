<?php

if (! function_exists('portal_settings')) {
    /**
     * Seluruh pengaturan situs (di-cache per request).
     *
     * @return array<string, string>
     */
    function portal_settings(bool $refresh = false): array
    {
        static $cache = null;

        if ($cache !== null && ! $refresh) {
            return $cache;
        }

        $defaults = [
            'site_name'        => 'Kecamatan Puncu',
            'site_tagline'     => 'Portal Informasi Kecamatan Puncu',
            'site_description' => 'Portal informasi Kecamatan Puncu, Kabupaten Kediri.',
            'hero_badge'       => 'Kabupaten Kediri, Jawa Timur',
            'address'          => 'Kecamatan Puncu, Kabupaten Kediri, Jawa Timur',
            'phone'            => '',
            'whatsapp'         => '',
            'email'            => '',
            'hours'            => '',
            'map_query'        => 'Puncu, Kediri, East Java, Indonesia',
            'stat_jarak_kelud' => '7',
            'stat_rw'          => '13',
            'stat_rt'          => '43',
            'stat_mdpl'        => '1731',
        ];

        try {
            $rows = model(\App\Models\SettingModel::class)->findAll();
            foreach ($rows as $row) {
                $defaults[$row['key']] = (string) ($row['value'] ?? '');
            }
        } catch (\Throwable) {
            // Tampilkan nilai bawaan bila database belum siap.
        }

        $cache = $defaults;

        return $cache;
    }
}

if (! function_exists('setting')) {
    function setting(string $key, string $default = ''): string
    {
        $settings = portal_settings();
        $value    = $settings[$key] ?? $default;

        return $value === '' ? $default : $value;
    }
}

if (! function_exists('portal_media')) {
    function portal_media(?string $path, string $fallback = 'assets/img/hero-kelud.jpg'): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return base_url($fallback);
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return base_url(ltrim($path, '/'));
    }
}

if (! function_exists('tanggal_id')) {
    function tanggal_id(?string $datetime, bool $withTime = false): string
    {
        if (empty($datetime) || $datetime === '0000-00-00 00:00:00') {
            return '—';
        }
        $ts = strtotime($datetime);
        if ($ts === false) {
            return '—';
        }
        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $out   = date('j', $ts) . ' ' . $bulan[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
        if ($withTime) {
            $out .= ', ' . date('H:i', $ts) . ' WIB';
        }

        return $out;
    }
}

if (! function_exists('excerpt_text')) {
    function excerpt_text(?string $text, int $limit = 140): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)) ?? '');

        return mb_strlen($clean) > $limit ? rtrim(mb_substr($clean, 0, $limit)) . '…' : $clean;
    }
}

if (! function_exists('portal_slug')) {
    function portal_slug(string $text): string
    {
        $slug = strtolower(trim($text));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
        $slug = trim($slug, '-');

        return $slug !== '' ? $slug : 'item-' . time();
    }
}

if (! function_exists('portal_wa_number')) {
    function portal_wa_number(?string $number): string
    {
        $digits = preg_replace('/\D+/', '', (string) $number) ?? '';
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return $digits;
    }
}

if (! function_exists('portal_wa_link')) {
    function portal_wa_link(?string $number, string $text = ''): string
    {
        $digits = portal_wa_number($number);
        $url    = 'https://wa.me/' . $digits;
        if ($text !== '') {
            $url .= '?text=' . rawurlencode($text);
        }

        return $url;
    }
}

if (! function_exists('portal_icon')) {
    function portal_icon(?string $icon, string $fallback = 'bi-building'): string
    {
        $icon = trim((string) $icon);
        if ($icon === '' || ! preg_match('/^bi-[a-z0-9-]+$/', $icon)) {
            $icon = $fallback;
        }

        return 'bi ' . $icon;
    }
}

if (! function_exists('portal_date_input')) {
    function portal_date_input(?string $datetime): string
    {
        if (empty($datetime)) {
            return '';
        }
        $ts = strtotime($datetime);

        return $ts ? date('Y-m-d\TH:i', $ts) : '';
    }
}
