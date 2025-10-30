<?php
namespace Src\Controllers;

class UserController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        $stmt = $this->pdo->query("SELECT id, nama, email, created_at, updated_at FROM tabel_admin");
        $admins = $stmt->fetchAll();
        echo json_encode(["success" => true, "data" => $admins]);
    }

    public function show($id) {
        $stmt = $this->pdo->prepare("SELECT id, nama, email, created_at, updated_at FROM tabel_admin WHERE id = ?");
        $stmt->execute([$id]);
        $admin = $stmt->fetch();
        if ($admin) {
            echo json_encode(["success" => true, "data" => $admin]);
        } else {
            echo json_encode(["success" => false, "error" => "Data tidak ditemukan"]);
        }
    }
}
