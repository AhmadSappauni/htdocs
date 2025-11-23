<?php
require_once __DIR__ . '/../Core/Database.php';

class Mahasiswa extends Database {

    // Ambil semua data mahasiswa
    public function getAll() {
        $result = $this->conn->query("SELECT * FROM mahasiswa");
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    // Ambil data mahasiswa berdasarkan ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM mahasiswa WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Tambah data mahasiswa
    public function create($nama, $nim, $prodi): mixed {
        $stmt = $this->conn->prepare("INSERT INTO mahasiswa (nama, nim, prodi) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $nim, $prodi);
        return $stmt->execute();
    }

    // Update data mahasiswa
    public function update($id, $nama, $nim, $prodi): mixed {
        $stmt = $this->conn->prepare("UPDATE mahasiswa SET nama = ?, nim = ?, prodi = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nama, $nim, $prodi, $id);
        return $stmt->execute();
    }

    // Hapus data mahasiswa
    public function delete($id): mixed {
        $stmt = $this->conn->prepare("DELETE FROM mahasiswa WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
