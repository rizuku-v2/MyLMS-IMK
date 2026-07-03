<?php

namespace App\Services;

final class Ktm
{
    private const W = 1000;
    private const H = 620;

    public static function image(array $d): array
    {
        if (!function_exists('imagecreatetruecolor')) {
            return ['mime' => 'image/svg+xml', 'body' => self::svg($d)];
        }
        $W = self::W; $H = self::H;
        $im = imagecreatetruecolor($W, $H);
        imageantialias($im, true);
        $card = imagecolorallocate($im, 17, 24, 39);
        $line = imagecolorallocate($im, 40, 52, 80);
        $white = imagecolorallocate($im, 255, 255, 255);
        $head = imagecolorallocate($im, 224, 231, 247);
        $muted = imagecolorallocate($im, 139, 147, 167);
        $text = imagecolorallocate($im, 230, 237, 247);
        $blue = imagecolorallocate($im, 37, 99, 235);
        $footbg = imagecolorallocate($im, 11, 17, 32);

        // Background gradient
        for ($y = 0; $y < $H; $y++) {
            $t = $y / $H;
            $c = imagecolorallocate($im, (int)(9 + (6 - 9) * $t), (int)(13 + (9 - 13) * $t), (int)(24 + (17 - 24) * $t));
            imageline($im, 0, $y, $W, $y, $c);
        }

        $mx = 60; $my = 60;
        $x1 = $mx; $y1 = $my; $x2 = $W - $mx; $y2 = $H - $my; $r = 28;
        self::roundRect($im, $x1, $y1, $x2, $y2, $r, $card);

        // Header band with gradient + rounded top corners
        $headBottom = $y1 + 128;
        for ($x = $x1; $x <= $x2; $x++) {
            $t = ($x - $x1) / max(1, ($x2 - $x1));
            $col = imagecolorallocate($im, (int)(37 + (124 - 37) * $t), (int)(99 + (58 - 99) * $t), (int)(235 + (237 - 235) * $t));
            $top = $y1;
            $dxl = $x - $x1; $dxr = $x2 - $x;
            if ($dxl < $r) $top = $y1 + ($r - sqrt(max(0, $r * $r - ($r - $dxl) ** 2)));
            elseif ($dxr < $r) $top = $y1 + ($r - sqrt(max(0, $r * $r - ($r - $dxr) ** 2)));
            imageline($im, $x, (int)$top, $x, $headBottom, $col);
        }

        $font = self::font(); $fontB = self::fontBold();
        self::t($im, $x1 + 34, $y1 + 58, 'KARTU TANDA MAHASISWA', 26, $white, $fontB, 5);
        self::t($im, $x1 + 34, $y1 + 98, 'MyLMS University  -  Institutional Academic Portal', 15, $head, $font, 3);
        imagefilledellipse($im, $x2 - 60, $y1 + 60, 64, 64, $white);
        self::t($im, $x2 - 76, $y1 + 76, 'M', 30, $blue, $fontB, 5);

        // Avatar
        $ax = $mx + 40; $ay = $my + 180; $as = 200;
        $av1 = imagecolorallocate($im, 51, 65, 85);
        self::roundRect($im, $ax, $ay, $ax + $as, $ay + $as, 26, $av1);
        self::roundRectOutline($im, $ax, $ay, $ax + $as, $ay + $as, 26, $blue);
        $ini = strtoupper(mb_substr((string)($d['nama'] ?? 'U'), 0, 1));
        self::t($im, $ax + 66, $ay + 132, $ini, 96, $head, $fontB, 5);

        // Details
        $tx = $ax + 240;
        self::t($im, $tx, $ay + 44, (string)($d['nama'] ?? '-'), 40, $white, $fontB, 5);
        self::field($im, $tx, $ay + 84, 'NIM', (string)($d['nim'] ?? '-'), $muted, $text, $font, $fontB);
        self::field($im, $tx + 300, $ay + 84, 'SEMESTER', (string)($d['semester'] ?? '-'), $muted, $text, $font, $fontB);
        self::field($im, $tx, $ay + 154, 'PROGRAM STUDI', (string)($d['program_studi'] ?? '-'), $muted, $text, $font, $fontB);
        self::field($im, $tx + 300, $ay + 154, 'STATUS', ucfirst((string)($d['status'] ?? '-')), $muted, $text, $font, $fontB);

        // Footer
        $fy = $H - $my - 54;
        imagefilledrectangle($im, $x1 + 1, $fy, $x2 - 1, $y2 - 1, $footbg);
        self::t($im, $x1 + 34, $fy + 34, 'Kartu ini sah sebagai identitas mahasiswa aktif MyLMS University.', 15, $muted, $font, 3);
        // Faux barcode
        $bx = $x2 - 230; $bar = imagecolorallocate($im, 200, 210, 230);
        mt_srand(crc32((string)($d['nim'] ?? 'x')));
        for ($i = 0; $i < 80 && $bx < $x2 - 30; $i++) {
            if (mt_rand(0, 10) > 4) { $bw = mt_rand(2, 4); imagefilledrectangle($im, $bx, $fy + 14, $bx + $bw, $fy + 40, $bar); $bx += $bw + 3; }
            else $bx += 3;
        }

        ob_start(); imagepng($im); $png = ob_get_clean(); imagedestroy($im);
        return ['mime' => 'image/png', 'body' => $png];
    }

    public static function pdf(array $d): string
    {
        $esc = fn(string $s) => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $s);
        $W = 520; $H = 322;
        $g = "";
        // background
        $g .= "0.027 0.043 0.078 rg 0 0 {$W} {$H} re f\n";
        // card
        $g .= "0.067 0.094 0.153 rg 16 16 " . ($W - 32) . " " . ($H - 32) . " re f\n";
        // header band
        $g .= "0.145 0.388 0.921 rg 16 " . ($H - 92) . " " . ($W - 32) . " 76 re f\n";
        // avatar
        $g .= "0.20 0.255 0.333 rg 34 150 96 96 re f\n";
        // footer strip
        $g .= "0.043 0.067 0.125 rg 16 16 " . ($W - 32) . " 34 re f\n";
        // texts
        $g .= "BT 1 1 1 rg /F2 17 Tf 34 " . ($H - 52) . " Td (" . $esc('KARTU TANDA MAHASISWA') . ") Tj ET\n";
        $g .= "BT 0.878 0.906 0.968 rg /F1 9 Tf 34 " . ($H - 74) . " Td (" . $esc('MyLMS University - Institutional Academic Portal') . ") Tj ET\n";
        $g .= "BT 0.902 0.925 0.968 rg /F2 44 Tf 62 186 Td (" . $esc(strtoupper(mb_substr((string)($d['nama'] ?? 'U'), 0, 1))) . ") Tj ET\n";
        $g .= "BT 1 1 1 rg /F2 20 Tf 150 220 Td (" . $esc((string)($d['nama'] ?? '-')) . ") Tj ET\n";
        $rows = [
            ['NIM', (string)($d['nim'] ?? '-'), 150, 186],
            ['SEMESTER', (string)($d['semester'] ?? '-'), 330, 186],
            ['PROGRAM STUDI', (string)($d['program_studi'] ?? '-'), 150, 140],
            ['STATUS', ucfirst((string)($d['status'] ?? '-')), 330, 140],
        ];
        foreach ($rows as [$lab, $val, $x, $y]) {
            $g .= "BT 0.545 0.576 0.655 rg /F1 8 Tf {$x} {$y} Td (" . $esc($lab) . ") Tj ET\n";
            $g .= "BT 0.902 0.929 0.968 rg /F2 13 Tf {$x} " . ($y - 18) . " Td (" . $esc($val) . ") Tj ET\n";
        }
        $g .= "BT 0.545 0.576 0.655 rg /F1 8 Tf 34 26 Td (" . $esc('Kartu ini sah sebagai identitas mahasiswa aktif MyLMS University.') . ") Tj ET\n";
        return self::buildPdf($g, $W, $H);
    }

    private static function svg(array $d): string
    {
        $x = fn($k) => htmlspecialchars((string)($d[$k] ?? '-'), ENT_QUOTES, 'UTF-8');
        $ini = htmlspecialchars(mb_substr((string)($d['nama'] ?? 'U'), 0, 1), ENT_QUOTES, 'UTF-8');
        return "<svg xmlns='http://www.w3.org/2000/svg' width='1000' height='620' viewBox='0 0 1000 620'>"
            . "<defs><linearGradient id='h' x1='0' x2='1'><stop offset='0' stop-color='#2563eb'/><stop offset='1' stop-color='#7c3aed'/></linearGradient></defs>"
            . "<rect width='1000' height='620' fill='#070b14'/>"
            . "<rect x='60' y='60' width='880' height='500' rx='28' fill='#111827' stroke='#283450'/>"
            . "<path d='M60 88 a28 28 0 0 1 28 -28 h824 a28 28 0 0 1 28 28 v100 h-880 z' fill='url(#h)'/>"
            . "<text x='94' y='118' fill='#fff' font-family='Arial' font-size='26' font-weight='700'>KARTU TANDA MAHASISWA</text>"
            . "<text x='94' y='158' fill='#e0e7f7' font-family='Arial' font-size='15'>MyLMS University - Institutional Academic Portal</text>"
            . "<circle cx='880' cy='120' r='32' fill='#fff'/><text x='868' y='132' fill='#2563eb' font-family='Arial' font-size='30' font-weight='700'>M</text>"
            . "<rect x='100' y='240' width='200' height='200' rx='26' fill='#334155' stroke='#2563eb'/>"
            . "<text x='168' y='372' fill='#e6edf7' font-family='Arial' font-size='96' font-weight='700'>{$ini}</text>"
            . "<text x='340' y='288' fill='#fff' font-family='Arial' font-size='40' font-weight='700'>{$x('nama')}</text>"
            . "<text x='340' y='330' fill='#8b93a7' font-family='Arial' font-size='15'>NIM</text><text x='340' y='356' fill='#e6edf7' font-family='Arial' font-size='24' font-weight='700'>{$x('nim')}</text>"
            . "<text x='640' y='330' fill='#8b93a7' font-family='Arial' font-size='15'>SEMESTER</text><text x='640' y='356' fill='#e6edf7' font-family='Arial' font-size='24' font-weight='700'>{$x('semester')}</text>"
            . "<text x='340' y='400' fill='#8b93a7' font-family='Arial' font-size='15'>PROGRAM STUDI</text><text x='340' y='426' fill='#e6edf7' font-family='Arial' font-size='24' font-weight='700'>{$x('program_studi')}</text>"
            . "<text x='640' y='400' fill='#8b93a7' font-family='Arial' font-size='15'>STATUS</text><text x='640' y='426' fill='#e6edf7' font-family='Arial' font-size='24' font-weight='700'>{$x('status')}</text>"
            . "<rect x='61' y='506' width='878' height='53' fill='#0b1120'/>"
            . "<text x='94' y='540' fill='#8b93a7' font-family='Arial' font-size='15'>Kartu ini sah sebagai identitas mahasiswa aktif MyLMS University.</text>"
            . "</svg>";
    }

    // ---- helpers ----
    private static function field($im, int $x, int $y, string $label, string $val, int $muted, int $text, ?string $f, ?string $fb): void
    {
        self::t($im, $x, $y, $label, 14, $muted, $f, 2);
        self::t($im, $x, $y + 30, $val, 22, $text, $fb, 4);
    }

    private static function t($im, int $x, int $y, string $s, int $size, int $color, ?string $font, int $fallback): void
    {
        if ($font && function_exists('imagettftext')) imagettftext($im, $size, 0, $x, $y, $color, $font, $s);
        else imagestring($im, $fallback, $x, max(0, $y - $size), $s, $color);
    }

    private static function roundRect($im, int $x1, int $y1, int $x2, int $y2, int $r, int $c): void
    {
        imagefilledrectangle($im, $x1 + $r, $y1, $x2 - $r, $y2, $c);
        imagefilledrectangle($im, $x1, $y1 + $r, $x2, $y2 - $r, $c);
        imagefilledellipse($im, $x1 + $r, $y1 + $r, $r * 2, $r * 2, $c);
        imagefilledellipse($im, $x2 - $r, $y1 + $r, $r * 2, $r * 2, $c);
        imagefilledellipse($im, $x1 + $r, $y2 - $r, $r * 2, $r * 2, $c);
        imagefilledellipse($im, $x2 - $r, $y2 - $r, $r * 2, $r * 2, $c);
    }
    private static function roundRectOutline($im, int $x1, int $y1, int $x2, int $y2, int $r, int $c): void
    {
        imagearc($im, $x1 + $r, $y1 + $r, $r * 2, $r * 2, 180, 270, $c);
        imagearc($im, $x2 - $r, $y1 + $r, $r * 2, $r * 2, 270, 360, $c);
        imagearc($im, $x1 + $r, $y2 - $r, $r * 2, $r * 2, 90, 180, $c);
        imagearc($im, $x2 - $r, $y2 - $r, $r * 2, $r * 2, 0, 90, $c);
        imageline($im, $x1 + $r, $y1, $x2 - $r, $y1, $c);
        imageline($im, $x1 + $r, $y2, $x2 - $r, $y2, $c);
        imageline($im, $x1, $y1 + $r, $x1, $y2 - $r, $c);
        imageline($im, $x2, $y1 + $r, $x2, $y2 - $r, $c);
    }

    private static function font(): ?string { return self::pick(['DejaVuSans.ttf', 'LiberationSans-Regular.ttf', 'arial.ttf', 'Arial.ttf']); }
    private static function fontBold(): ?string { return self::pick(['DejaVuSans-Bold.ttf', 'LiberationSans-Bold.ttf', 'arialbd.ttf', 'Arial Bold.ttf']) ?? self::font(); }
    private static function pick(array $names): ?string
    {
        $dirs = ['/usr/share/fonts/truetype/dejavu/', '/usr/share/fonts/dejavu/', '/usr/share/fonts/liberation/', '/usr/share/fonts/truetype/liberation/', '/usr/share/fonts/msttcore/', 'C:/Windows/Fonts/', '/Library/Fonts/'];
        foreach ($names as $n) foreach ($dirs as $dir) if (is_file($dir . $n)) return $dir . $n;
        return null;
    }

    private static function buildPdf(string $stream, int $w, int $h): string
    {
        $objects = [];
        $objects[] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[] = '<< /Type /Pages /Kids [3 0 R] /Count 1 >>';
        $objects[] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$w} {$h}] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>";
        $objects[] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objects[] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>';
        $objects[] = '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . "endstream";
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $i => $obj) { $offsets[] = strlen($pdf); $pdf .= ($i + 1) . " 0 obj\n" . $obj . "\nendobj\n"; }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        $pdf .= "trailer << /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
        return $pdf;
    }
}
