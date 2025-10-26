<?php
require_once(__DIR__ . '/../config.php');

class TodoModel
{
    private $conn;

    public function __construct()
    {
        $this->conn = pg_connect('host=' . DB_HOST . ' port=' . DB_PORT . ' dbname=' . DB_NAME . ' user=' . DB_USER . ' password=' . DB_PASSWORD);
        if (!$this->conn) {
            die('Koneksi database gagal');
        }
    }

    /**
     * Mengambil semua data todo dengan filter dan pencarian
     * (Fitur 2 & 3)
     */
    public function getAllTodos($filter = 'all', $search = '')
    {
        $query = 'SELECT * FROM todo WHERE 1=1';
        $params = [];
        $paramIndex = 1;

        // Implementasi Fitur 2: Filter
        if ($filter === 'finished') {
            $query .= ' AND is_finished = $' . $paramIndex++;
            $params[] = 1;
        } elseif ($filter === 'unfinished') {
            $query .= ' AND is_finished = $' . $paramIndex++;
            $params[] = 0;
        }

        // Implementasi Fitur 3: Pencarian (yang menghormati filter)
        if (!empty($search)) {
            $query .= ' AND (title ILIKE $' . $paramIndex . ' OR description ILIKE $' . $paramIndex . ')';
            $params[] = '%' . $search . '%';
        }

        // Implementasi Fitur 6: Urutkan berdasarkan sort_order
        $query .= ' ORDER BY sort_order ASC, created_at DESC';

        $result = pg_query_params($this->conn, $query, $params);
        $todos = [];
        if ($result && pg_num_rows($result) > 0) {
            while ($row = pg_fetch_assoc($result)) {
                $todos[] = $row;
            }
        }
        return $todos;
    }

    /**
     * Membuat todo baru
     * (Fitur 1 & 6)
     */
    public function createTodo($title, $description)
    {
        // Fitur 6: Dapatkan sort_order berikutnya
        $order_query = 'SELECT COALESCE(MAX(sort_order), 0) + 1 AS next_order FROM todo';
        $order_result = pg_query($this->conn, $order_query);
        $next_order = pg_fetch_assoc($order_result)['next_order'];

        // Fitur 1: Menggunakan title dan description
        $query = 'INSERT INTO todo (title, description, sort_order) VALUES ($1, $2, $3)';
        
        // Fitur 4: Validasi ditangani oleh constraint UNIQUE di DB.
        // pg_query_params akan return false jika gagal (misal: duplikat title)
        $result = pg_query_params($this->conn, $query, [$title, $description, $next_order]);

        return $result !== false;
    }

    /**
     * Mengubah data todo
     * (Fitur 1)
     */
    public function updateTodo($id, $title, $description, $is_finished)
    {
        // Fitur 1: Menggunakan title, description, dan is_finished
        // 'is_finished' didapat dari form 'status'
        $query = 'UPDATE todo SET title = $1, description = $2, is_finished = $3 WHERE id = $4';
        
        // Fitur 4: Validasi ditangani oleh constraint UNIQUE di DB.
        $result = pg_query_params($this->conn, $query, [$title, $description, $is_finished, $id]);
        return $result !== false;
    }

    public function deleteTodo($id)
    {
        $query = 'DELETE FROM todo WHERE id = $1';
        $result = pg_query_params($this->conn, $query, [$id]);
        return $result !== false;
    }

    /**
     * Fungsi baru untuk mengupdate urutan via drag-and-drop
     * (Fitur 6)
     */
    public function updateOrder($orderData)
    {
        // orderData adalah array dari ID todo, sesuai urutan baru
        pg_query($this->conn, 'BEGIN'); // Mulai transaksi
        $query = 'UPDATE todo SET sort_order = $1 WHERE id = $2';
        $stmt_name = "update_order_stmt";
        
        // Siapkan statement sekali saja
        $prepare = pg_prepare($this->conn, $stmt_name, $query);

        if ($prepare) {
            foreach ($orderData as $index => $id) {
                $order = $index + 1; // Urutan baru (mulai dari 1)
                $result = pg_execute($this->conn, $stmt_name, [$order, $id]);
                if (!$result) {
                    pg_query($this->conn, 'ROLLBACK'); // Batalkan jika ada error
                    return false;
                }
            }
            pg_query($this->conn, 'COMMIT'); // Selesaikan transaksi
            return true;
        }
        
        pg_query($this->conn, 'ROLLBACK'); // Gagal prepare
        return false;
    }
}