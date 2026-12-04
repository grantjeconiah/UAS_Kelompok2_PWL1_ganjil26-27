<?php
/**
 * helpers.php - fungsi bantu yang dipakai di seluruh aplikasi.
 */

/** Baca pengaturan dari app/config/config.php, contoh: config('db.name'). */
function config(string $key, $default = null)
{
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require APP_PATH . '/config/config.php';
    }
    $v = $cfg;
    foreach (explode('.', $key) as $k) {
        if (!is_array($v) || !array_key_exists($k, $v)) {
            return $default;
        }
        $v = $v[$k];
    }
    return $v;
}

/** htmlspecialchars singkat: dipakai SETIAP kali menampilkan data ke HTML (cegah XSS). */
function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function base_url(): string
{
    static $b = null;
    if ($b === null) {
        $b = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    }
    return $b;
}

/** Bangun URL halaman: url('warga/beranda') -> /sibaksa/index.php?r=warga/beranda */
function url(string $route = '', array $params = []): string
{
    $q = ($route !== '') ? (['r' => $route] + $params) : $params;
    return base_url() . '/index.php' . ($q ? '?' . http_build_query($q) : '');
}

function asset(string $path): string
{
    return base_url() . '/assets/' . ltrim($path, '/');
}

/** 31100 -> "Rp31.100" */
function rupiah($n): string
{
    return 'Rp' . number_format((float) $n, 0, ',', '.');
}

/** 20.20 -> "20,2" ; 9.00 -> "9" */
function kg($n): string
{
    return rtrim(rtrim(number_format((float) $n, 2, ',', '.'), '0'), ',');
}

function namaBulan(int $bulan): string
{
    $b = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
          'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return $b[$bulan - 1] ?? '';
}

/** "2026-11-15 09:00:00" -> "15 Nov 2026" */
function tanggal(?string $dt): string
{
    if (!$dt) {
        return '-';
    }
    $t = strtotime($dt);
    $b = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return date('j', $t) . ' ' . $b[(int) date('n', $t) - 1] . ' ' . date('Y', $t);
}

/** "2026-11" -> "November 2026" */
function bulanTahun(string $ym): string
{
    [$y, $m] = array_pad(explode('-', $ym), 2, '1');
    return namaBulan((int) $m) . ' ' . $y;
}

/** Nomor telepon disimpan sebagai angka saja: "0812-3456-7801" -> "081234567801", "+62812..." -> "0812..." */
function normalisasiHp(string $hp): string
{
    $d = preg_replace('/\D/', '', $hp);
    if (strpos($d, '62') === 0) {
        $d = '0' . substr($d, 2);
    }
    return $d;
}

/** Nomor telepon valid: diawali 0, panjang 10-14 digit. */
function hpValid(string $hp): bool
{
    return (bool) preg_match('/^0\d{9,13}$/', $hp);
}

/** "2,5" atau "2.5" -> 2.5 ; null jika bukan angka desimal valid (maks. 2 desimal). */
function parseBerat(string $s): ?float
{
    $s = str_replace(',', '.', trim($s));
    if (!preg_match('/^\d{1,6}(\.\d{1,2})?$/', $s)) {
        return null;
    }
    return (float) $s;
}

/** "Rp 20.000" -> 20000 (angka rupiah bulat). */
function parseRupiah(string $s): int
{
    return (int) preg_replace('/\D/', '', $s);
}

/** Warna aksen kartu jenis sampah (hanya tampilan), ditebak dari namanya. */
function warnaJenis(string $nama): string
{
    $peta = ['plastik' => '#E0A100', 'kardus' => '#2F6FB8', 'kertas' => '#2F6FB8',
             'kaleng' => '#6B7280', 'logam' => '#6B7280', 'kaca' => '#1AA3A3',
             'minyak' => '#C77F1A', 'baterai' => '#D43D3D', 'elektronik' => '#D43D3D'];
    foreach ($peta as $kata => $warna) {
        if (stripos($nama, $kata) !== false) {
            return $warna;
        }
    }
    return '#0F7B4E';
}

/** Menu navigasi per peran. Format: kunci => [label, rute]. */
function navItems(string $role): array
{
    if ($role === 'admin') {
        return [
            'dashboard' => ['Dashboard', 'admin/dashboard'],
            'setoran'   => ['Setoran', 'setoran/index'],
            'nasabah'   => ['Nasabah', 'nasabah/index'],
            'jenis'     => ['Master sampah', 'jenis/index'],
            'laporan'   => ['Laporan', 'laporan/index'],
        ];
    }
    return [
        'beranda' => ['Beranda', 'warga/beranda'],
        'riwayat' => ['Riwayat', 'warga/riwayat'],
        'harga'   => ['Harga sampah', 'warga/harga'],
    ];
}
