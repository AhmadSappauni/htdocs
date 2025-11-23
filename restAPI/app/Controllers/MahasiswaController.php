<?php
require_once __DIR__ . '/../Models/Mahasiswa.php';

class MahasiswaController {
    private $model;

    public function __construct() {
        $this->model = new Mahasiswa();
    }

    // Ambil semua data mahasiswa
    public function index(): void {
        $data = $this->model->getAll();
        echo json_encode($data);
    }

    // Ambil satu data mahasiswa berdasarkan ID
    public function show($id): void {
        $data = $this->model->getById($id);
        echo json_encode($data);
    }

    // Tambah data mahasiswa
    public function store(): void {
        $nama = $_POST['nama'];
        $nim = $_POST['nim'];
        $prodi = $_POST['prodi'];

        if ($this->model->create($nama, $nim, $prodi)) {
            echo json_encode(["message" => "Mahasiswa berhasil ditambahkan."]);
        } else {
            echo json_encode(["error" => "Gagal menambahkan mahasiswa."]);
        }
    }
    // Update data mahasiswa berdasarkan ID
    public function update($id): void {
        // Ambil data dari form-data ($_POST)
        $nama = $_POST['nama'] ?? null;
        $nim = $_POST['nim'] ?? null;
        $prodi = $_POST['prodi'] ?? null;

        if ($nama && $nim && $prodi) {
            if ($this->model->update($id, $nama, $nim, $prodi)) {
                echo json_encode(["message" => "Data berhasil diperbarui."]);
            } else {
                echo json_encode(["error" => "Gagal memperbarui data."]);
            }
        } else {
            echo json_encode(["error" => "Data tidak lengkap."]);
        }
    }

    // Hapus data mahasiswa berdasarkan ID
    public function destroy($id): void {
        if ($this->model->delete($id)) {
            echo json_encode(["message" => "Data berhasil dihapus."]);
        } else {
            echo json_encode(["error" => "Gagal menghapus data."]);
        }
    }

}
