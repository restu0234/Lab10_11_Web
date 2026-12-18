<?php
class Database
{
    public $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        try {
            return $this->conn->query($sql);
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    // --- Method Users (Latihan 3) ---
    public function getAllUsers()
    {
        try {
            $result = $this->conn->query("SELECT * FROM users");
            $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
            if (!empty($rows)) {
                usort($rows, function ($a, $b) {
                    $idA = (int)($a['id'] ?? $a['id_user'] ?? 0);
                    $idB = (int)($b['id'] ?? $b['id_user'] ?? 0);
                    return $idB <=> $idA;
                });
            }
            return $rows;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            return [];
        }
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        if (!$stmt) {
            error_log($this->conn->error);
            return false;
        }
        $stmt->bind_param("ss", $nama, $email);
        $ok = $stmt->execute();
        if (!$ok) {
            error_log($stmt->error);
        }
        $stmt->close();
        return $ok;
    }

    public function deleteUser($id)
    {
        $id = (int)$id;
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        if (!$stmt) {
            error_log($this->conn->error);
            return false;
        }
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        if (!$ok) {
            error_log($stmt->error);
        }
        $stmt->close();
        return $ok;
    }

    // --- Method Artikel (Latihan Pengayaan C) ---
    public function getAllArtikel()
    {
        try {
            $result = $this->conn->query("SELECT * FROM artikel");
            $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
            if (!empty($rows)) {
                usort($rows, function ($a, $b) {
                    $idA = (int)($a['id'] ?? $a['id_artikel'] ?? 0);
                    $idB = (int)($b['id'] ?? $b['id_artikel'] ?? 0);
                    return $idB <=> $idA;
                });
            }
            return $rows;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            return [];
        }
    }

    public function getArtikelById($id)
    {
        $id = (int)$id;
        $stmt = $this->conn->prepare("SELECT id, judul, kategori, status, tag, isi FROM artikel WHERE id = ?");
        if (!$stmt) {
            error_log($this->conn->error);
            return null;
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $row;
    }

    public function insertArtikel($judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            error_log($this->conn->error);
            return false;
        }
        $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);
        $ok = $stmt->execute();
        if (!$ok) {
            error_log($stmt->error);
        }
        $stmt->close();
        return $ok;
    }

    public function updateArtikel($id, $judul, $kategori, $status, $tag, $isi)
    {
        $id = (int)$id;
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, kategori = ?, status = ?, tag = ?, isi = ? WHERE id = ?"
        );
        if (!$stmt) {
            error_log($this->conn->error);
            return false;
        }
        $stmt->bind_param("sssssi", $judul, $kategori, $status, $tag, $isi, $id);
        $ok = $stmt->execute();
        if (!$ok) {
            error_log($stmt->error);
        }
        $stmt->close();
        return $ok;
    }

    public function deleteArtikel($id)
    {
        $id = (int)$id;
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        if (!$stmt) {
            error_log($this->conn->error);
            return false;
        }
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        if (!$ok) {
            error_log($stmt->error);
        }
        $stmt->close();
        return $ok;
    }

    // --- Method Kategori (Latihan Pengayaan D) ---
    public function getAllKategori()
    {
        try {
            $result = $this->conn->query("SELECT * FROM kategori");
            $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
            if (!empty($rows)) {
                usort($rows, function ($a, $b) {
                    $idA = (int)($a['id'] ?? $a['id_kategori'] ?? 0);
                    $idB = (int)($b['id'] ?? $b['id_kategori'] ?? 0);
                    return $idB <=> $idA;
                });
            }
            return $rows;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            return [];
        }
    }

    public function getKategoriById($id)
    {
        $id = (int)$id;
        $stmt = $this->conn->prepare("SELECT id, nama_kategori, keterangan FROM kategori WHERE id = ?");
        if (!$stmt) {
            error_log($this->conn->error);
            return null;
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $row;
    }

    public function insertKategori($namaKategori, $keterangan)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)");
        if (!$stmt) {
            error_log($this->conn->error);
            return false;
        }
        $stmt->bind_param("ss", $namaKategori, $keterangan);
        $ok = $stmt->execute();
        if (!$ok) {
            error_log($stmt->error);
        }
        $stmt->close();
        return $ok;
    }

    public function updateKategori($id, $namaKategori, $keterangan)
    {
        $id = (int)$id;
        $stmt = $this->conn->prepare("UPDATE kategori SET nama_kategori = ?, keterangan = ? WHERE id = ?");
        if (!$stmt) {
            error_log($this->conn->error);
            return false;
        }
        $stmt->bind_param("ssi", $namaKategori, $keterangan, $id);
        $ok = $stmt->execute();
        if (!$ok) {
            error_log($stmt->error);
        }
        $stmt->close();
        return $ok;
    }

    public function deleteKategori($id)
    {
        $id = (int)$id;
        $stmt = $this->conn->prepare("DELETE FROM kategori WHERE id = ?");
        if (!$stmt) {
            error_log($this->conn->error);
            return false;
        }
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        if (!$ok) {
            error_log($stmt->error);
        }
        $stmt->close();
        return $ok;
    }

    // --- Method Data Barang ---
    public function getAllBarang()
    {
        try {
            $result = $this->conn->query("SELECT * FROM data_barang");
            $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
            if (!empty($rows)) {
                usort($rows, function ($a, $b) {
                    $idA = (int)($a['id_barang'] ?? $a['id'] ?? 0);
                    $idB = (int)($b['id_barang'] ?? $b['id'] ?? 0);
                    return $idB <=> $idA;
                });
            }
            return $rows;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            return [];
        }
    }

    public function getBarangById($id)
    {
        $id = (int)$id;
        try {
            $stmt = $this->conn->prepare("SELECT * FROM data_barang WHERE id_barang = ?");
            if (!$stmt) {
                error_log($this->conn->error);
                return null;
            }
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res ? $res->fetch_assoc() : null;
            $stmt->close();
            return $row;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function insertBarang($namaBarang, $stok, $harga)
    {
        $stok  = (int)$stok;
        $harga = (float)$harga;
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO data_barang (nama_barang, stok, harga) VALUES (?, ?, ?)"
            );
            if (!$stmt) {
                error_log($this->conn->error);
                return false;
            }
            $stmt->bind_param("sid", $namaBarang, $stok, $harga);
            $ok = $stmt->execute();
            if (!$ok) {
                error_log($stmt->error);
            }
            $stmt->close();
            return $ok;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public function updateBarang($id, $namaBarang, $stok, $harga)
    {
        $id    = (int)$id;
        $stok  = (int)$stok;
        $harga = (float)$harga;
        try {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang SET nama_barang = ?, stok = ?, harga = ? WHERE id_barang = ?"
            );
            if (!$stmt) {
                error_log($this->conn->error);
                return false;
            }
            $stmt->bind_param("sidi", $namaBarang, $stok, $harga, $id);
            $ok = $stmt->execute();
            if (!$ok) {
                error_log($stmt->error);
            }
            $stmt->close();
            return $ok;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public function deleteBarang($id)
    {
        $id = (int)$id;
        try {
            $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
            if (!$stmt) {
                error_log($this->conn->error);
                return false;
            }
            $stmt->bind_param("i", $id);
            $ok = $stmt->execute();
            if (!$ok) {
                error_log($stmt->error);
            }
            $stmt->close();
            return $ok;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public function close()
    {
        $this->conn->close();
    }
}