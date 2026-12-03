<?php
/**
 * JenisController - pengurus mengelola master data jenis sampah dan harga per kg (CRUD).
 * Perubahan harga berlaku untuk setoran berikutnya; setoran lama menyimpan harga saat itu.
 */
class JenisController extends Controller
{
    public function __construct()
    {
        $this->requireRole('admin');
    }

    public function index(): void
    {
        $this->view('jenis/index', [
            'title' => 'Master data sampah',
            'nav'   => 'jenis',
            'rows'  => JenisSampah::semua(),
        ]);
    }

    public function tambah(): void
    {
        $this->form('tambah', ['nama_jenis' => '', 'catatan_pemilahan' => '', 'harga_per_kg' => '', 'status_aktif' => 1], []);
    }

    public function simpan(): void
    {
        $this->requirePost('jenis/index');

        [$errors, $d] = $this->validasi(0);
        if ($errors) {
            $this->form('tambah', $d, $errors);
            return;
        }

        JenisSampah::create($d['nama_jenis'], $d['catatan_pemilahan'], (float) $d['harga_per_kg'], (int) $d['status_aktif']);
        Flash::set('sukses', 'Jenis sampah ' . $d['nama_jenis'] . ' ditambahkan.');
        $this->redirect('jenis/index');
    }

    public function ubah(): void
    {
        $row = $this->cari((int) ($_GET['id'] ?? 0));
        $this->form('ubah', $row, []);
    }

    public function update(): void
    {
        $this->requirePost('jenis/index');
        $id = (int) ($_POST['id'] ?? 0);
        $this->cari($id);

        [$errors, $d] = $this->validasi($id);
        if ($errors) {
            $d['id_jenis'] = $id;
            $this->form('ubah', $d, $errors);
            return;
        }

        JenisSampah::update($id, $d['nama_jenis'], $d['catatan_pemilahan'], (float) $d['harga_per_kg'], (int) $d['status_aktif']);
        Flash::set('sukses', 'Jenis sampah ' . $d['nama_jenis'] . ' diperbarui.');
        $this->redirect('jenis/index');
    }

    public function hapus(): void
    {
        $this->requirePost('jenis/index');
        $id  = (int) ($_POST['id'] ?? 0);
        $row = $this->cari($id);

        try {
            JenisSampah::delete($id);
            Flash::set('sukses', 'Jenis sampah ' . $row['nama_jenis'] . ' dihapus.');
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1451) {
                Flash::set('error', 'Jenis sampah sudah dipakai pada setoran sehingga tidak dapat dihapus. Nonaktifkan lewat tombol Ubah.');
            } else {
                throw $e;
            }
        }
        $this->redirect('jenis/index');
    }

    private function validasi(int $except): array
    {
        $errors  = [];
        $nama    = trim((string) ($_POST['nama_jenis'] ?? ''));
        $catatan = trim((string) ($_POST['catatan_pemilahan'] ?? ''));
        $harga   = parseRupiah((string) ($_POST['harga_per_kg'] ?? ''));
        $aktif   = isset($_POST['status_aktif']) ? 1 : 0;

        if ($nama === '') {
            $errors[] = 'Nama jenis wajib diisi.';
        } elseif (mb_strlen($nama) > 100) {
            $errors[] = 'Nama jenis maksimal 100 karakter.';
        } elseif (JenisSampah::namaTerpakai($nama, $except)) {
            $errors[] = 'Nama jenis sudah ada.';
        }
        if (mb_strlen($catatan) > 255) {
            $errors[] = 'Catatan pemilahan maksimal 255 karakter.';
        }
        if ($harga <= 0) {
            $errors[] = 'Harga per kg wajib diisi dan lebih dari 0.';
        }

        return [$errors, [
            'nama_jenis'        => $nama,
            'catatan_pemilahan' => $catatan === '' ? null : $catatan,
            'harga_per_kg'      => $harga,
            'status_aktif'      => $aktif,
        ]];
    }

    private function cari(int $id): array
    {
        $row = $id > 0 ? JenisSampah::find($id) : null;
        if (!$row) {
            throw new RuntimeException('Jenis sampah tidak ditemukan.', 404);
        }
        return $row;
    }

    private function form(string $mode, array $row, array $errors): void
    {
        $this->view('jenis/form', [
            'title'  => $mode === 'tambah' ? 'Tambah jenis sampah' : 'Ubah jenis sampah',
            'nav'    => 'jenis',
            'mode'   => $mode,
            'row'    => $row,
            'errors' => $errors,
        ]);
    }
}
