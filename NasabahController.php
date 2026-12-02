<?php
/**
 * NasabahController - pengurus mengelola data nasabah (CRUD).
 * Saldo hanya DITAMPILKAN; tidak ada form untuk mengubah saldo.
 */
class NasabahController extends Controller
{
    public function __construct()
    {
        $this->requireRole('admin');
    }

    public function index(): void
    {
        $this->view('nasabah/index', [
            'title' => 'Data nasabah',
            'nav'   => 'nasabah',
            'rows'  => Nasabah::all(),
        ]);
    }

    public function tambah(): void
    {
        $this->form('tambah', ['nama' => '', 'rt' => '', 'no_hp' => ''], []);
    }

    public function simpan(): void
    {
        $this->requirePost('nasabah/index');

        [$errors, $data] = Nasabah::validasi($_POST, 0, true);
        if ($errors) {
            $this->form('tambah', $data, $errors);
            return;
        }

        Nasabah::create($data['nama'], $data['rt'], $data['no_hp'], password_hash($data['password'], PASSWORD_DEFAULT));
        Flash::set('sukses', 'Nasabah ' . $data['nama'] . ' berhasil ditambahkan.');
        $this->redirect('nasabah/index');
    }

    public function ubah(): void
    {
        $row = $this->cari((int) ($_GET['id'] ?? 0));
        $this->form('ubah', $row, []);
    }

    public function update(): void
    {
        $this->requirePost('nasabah/index');
        $id  = (int) ($_POST['id'] ?? 0);
        $row = $this->cari($id);

        [$errors, $data] = Nasabah::validasi($_POST, $id, false);
        if ($errors) {
            $data['id_nasabah'] = $id;
            $this->form('ubah', $data, $errors);
            return;
        }

        Nasabah::update($id, $data['nama'], $data['rt'], $data['no_hp']);
        if ($data['password'] !== '') {
            Nasabah::updatePassword($id, password_hash($data['password'], PASSWORD_DEFAULT));
        }
        Flash::set('sukses', 'Data ' . $row['nama'] . ' berhasil diperbarui.');
        $this->redirect('nasabah/index');
    }

    public function hapus(): void
    {
        $this->requirePost('nasabah/index');
        $id  = (int) ($_POST['id'] ?? 0);
        $row = $this->cari($id);

        try {
            Nasabah::delete($id);
            Flash::set('sukses', 'Nasabah ' . $row['nama'] . ' dihapus.');
        } catch (mysqli_sql_exception $e) {
            // 1451 = masih dipakai tabel lain (punya riwayat setoran/penarikan)
            if ($e->getCode() === 1451) {
                Flash::set('error', 'Nasabah tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
            } else {
                throw $e;
            }
        }
        $this->redirect('nasabah/index');
    }

    /** Ambil nasabah berdasarkan id; 404 jika tidak ada. */
    private function cari(int $id): array
    {
        $row = $id > 0 ? Nasabah::find($id) : null;
        if (!$row) {
            throw new RuntimeException('Data nasabah tidak ditemukan.', 404);
        }
        return $row;
    }

    private function form(string $mode, array $row, array $errors): void
    {
        $this->view('nasabah/form', [
            'title'  => $mode === 'tambah' ? 'Tambah nasabah' : 'Ubah nasabah',
            'nav'    => 'nasabah',
            'mode'   => $mode,
            'row'    => $row,
            'errors' => $errors,
        ]);
    }
}
