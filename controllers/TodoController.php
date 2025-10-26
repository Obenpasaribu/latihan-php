<?php
// Koreksi path include dari modul asli
require_once(__DIR__ . '/../models/TodoModel.php');

class TodoController
{
    public function index()
    {
        $todoModel = new TodoModel();
        
        // Ambil parameter untuk Fitur 2 & 3
        $filter = $_GET['filter'] ?? 'all';
        $search = $_GET['search'] ?? '';
        
        // Teruskan parameter ke model
        $todos = $todoModel->getAllTodos($filter, $search);
        
        // Ambil flash message untuk Fitur 4 (Validasi)
        $error_message = $_SESSION['error'] ?? null;
        unset($_SESSION['error']); // Hapus setelah dibaca

        // Variabel ini akan diteruskan ke view
        include(__DIR__ . '/../views/TodoView.php');
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Ambil data untuk Fitur 1
            $title = $_POST['title'];
            $description = $_POST['description'];

            $todoModel = new TodoModel();
            
            // Implementasi Fitur 4 (Error Handling)
            if (!$todoModel->createTodo($title, $description)) {
                // Gagal (kemungkinan karena UNIQUE constraint)
                $_SESSION['error'] = 'Gagal menambah data. Judul todo mungkin sudah ada atau input tidak valid.';
            }
        }
        // Redirect kembali (URL bersih tanpa parameter error)
        header('Location: index.php');
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Ambil data untuk Fitur 1
            $id = $_POST['id'];
            $title = $_POST['title'];
            $description = $_POST['description'];
            $is_finished = $_POST['status']; // 'status' dari form

            $todoModel = new TodoModel();
            
            // Implementasi Fitur 4 (Error Handling)
            if (!$todoModel->updateTodo($id, $title, $description, $is_finished)) {
                // Gagal (kemungkinan karena UNIQUE constraint)
                $_SESSION['error'] = 'Gagal mengubah data. Judul todo mungkin sudah ada atau input tidak valid.';
            }
        }
        header('Location: index.php');
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
            $id = $_GET['id'];
            $todoModel = new TodoModel();
            $todoModel->deleteTodo($id);
        }
        header('Location: index.php');
    }

    /**
     * Metode baru untuk menangani AJAX update sorting
     * (Fitur 6)
     */
    public function updateOrder()
    {
        // Hanya merespon POST request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Ambil data JSON dari body request
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (isset($data['order'])) {
                $todoModel = new TodoModel();
                if ($todoModel->updateOrder($data['order'])) {
                    // Kirim respon sukses
                    header('Content-Type: application/json');
                    echo json_encode(['status' => 'success']);
                    exit;
                }
            }
        }
        
        // Kirim respon error
        header('Content-Type: application/json', true, 400);
        echo json_encode(['status' => 'error']);
        exit;
    }
}