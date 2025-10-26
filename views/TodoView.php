<!DOCTYPE html>
<html>
<head>
    <title>PHP - Aplikasi Todolist</title>
    <link href="/assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        .sortable-ghost {
            opacity: 0.4;
            background: #f0f0f0;
        }
        .todo-item {
            cursor: grab;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-5">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h1>Todo List</h1>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTodo">Tambah Data</button>
                </div>

                <hr />

                <form action="index.php" method="GET" class="row g-3 mb-3">
                    <input type="hidden" name="page" value="index">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Pencarian</label>
                        <input type="text" class="form-control" id="search" name="search" placeholder="Cari berdasarkan judul atau deskripsi..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="filter" class="form-label">Filter Status</label>
                        <select id="filter" name="filter" class="form-select">
                            <option value="all" <?= ($filter == 'all') ? 'selected' : '' ?>>Semua</option>
                            <option value="unfinished" <?= ($filter == 'unfinished') ? 'selected' : '' ?>>Belum Selesai</option>
                            <option value="finished" <?= ($filter == 'finished') ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-info w-100">Filter/Cari</button>
                    </div>
                </form>

                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($error_message) ?>
                    </div>
                <?php endif; ?>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Judul</th>
                            <th scope="col">Status</th>
                            <th scope="col">Tanggal Dibuat</th>
                            <th scope="col">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody id="todo-list-body">
                        <?php if (!empty($todos)): ?>
                            <?php foreach ($todos as $i => $todo): ?>
                                <tr class="todo-item" data-id="<?= $todo['id'] ?>">
                                    <td><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($todo['title']) ?></td>
                                    <td>
                                        <?php if ($todo['is_finished']): ?>
                                            <span class="badge bg-success">Selesai</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Belum Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d F Y - H:i', strtotime($todo['created_at'])) ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info" 
                                            onclick="showModalDetailTodo(
                                                '<?= htmlspecialchars(addslashes($todo['title'])) ?>',
                                                '<?= htmlspecialchars(addslashes($todo['description'] ?? '')) ?>'
                                            )">
                                            Detail
                                        </button>
                                        
                                        <button class="btn btn-sm btn-warning"
                                            onclick="showModalEditTodo(
                                                <?= $todo['id'] ?>,
                                                '<?= htmlspecialchars(addslashes($todo['title'])) ?>',
                                                '<?= htmlspecialchars(addslashes($todo['description'] ?? '')) ?>',
                                                <?= $todo['is_finished'] ?>
                                            )">
                                            Ubah
                                        </button>
                                        
                                        <button class="btn btn-sm btn-danger"
                                            onclick="showModalDeleteTodo(
                                                <?= $todo['id'] ?>,
                                                '<?= htmlspecialchars(addslashes($todo['title'])) ?>'
                                            )">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada data tersedia!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addTodo" tabindex="-1" aria-labelledby="addTodoLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTodoLabel">Tambah Data Todo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="?page=create" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="inputTitle" class="form-label">Judul</label>
                            <input type="text" name="title" class="form-control" id="inputTitle" placeholder="Contoh: Belajar PHP" required>
                        </div>
                        <div class="mb-3">
                            <label for="inputDescription" class="form-label">Deskripsi (Opsional)</label>
                            <textarea name="description" class="form-control" id="inputDescription" rows="3" placeholder="Contoh: Mempelajari dasar-dasar PHP dan koneksi database PostgreSQL..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editTodo" tabindex="-1" aria-labelledby="editTodoLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editTodoLabel">Ubah Data Todo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="?page=update" method="POST">
                    <input name="id" type="hidden" id="inputEditTodoId">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="inputEditTitle" class="form-label">Judul</label>
                            <input type="text" name="title" class="form-control" id="inputEditTitle" required>
                        </div>
                        <div class="mb-3">
                            <label for="inputEditDescription" class="form-label">Deskripsi (Opsional)</label>
                            <textarea name="description" class="form-control" id="inputEditDescription" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="selectEditStatus" class="form-label">Status</label>
                            <select class="form-select" name="status" id="selectEditStatus">
                                <option value="0">Belum Selesai</option>
                                <option value="1">Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteTodo" tabindex="-1" aria-labelledby="deleteTodoLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteTodoLabel">Hapus Data Todo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        Kamu akan menghapus todo <strong class="text-danger" id="deleteTodoActivity"></strong>.
                        Apakah kamu yakin?
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <a id="btnDeleteTodo" class="btn btn-danger">Ya, Tetap Hapus</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="detailTodo" tabindex="-1" aria-labelledby="detailTodoLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailTodoTitle">Detail Todo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="detailTodoDescription" style="white-space: pre-wrap;"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="/assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

    <script>
        // Modal 'Edit' diperbarui untuk Fitur 1
        function showModalEditTodo(todoId, title, description, status) {
            document.getElementById("inputEditTodoId").value = todoId;
            document.getElementById("inputEditTitle").value = title;
            document.getElementById("inputEditDescription").value = description;
            document.getElementById("selectEditStatus").value = status;
            var myModal = new bootstrap.Modal(document.getElementById("editTodo"));
            myModal.show();
        }

        // Modal 'Delete' (tidak berubah)
        function showModalDeleteTodo(todoId, activity) {
            document.getElementById("deleteTodoActivity").innerText = activity;
            document.getElementById("btnDeleteTodo").setAttribute("href", `?page=delete&id=${todoId}`);
            var myModal = new bootstrap.Modal(document.getElementById("deleteTodo"));
            myModal.show();
        }

        // Fungsi baru untuk Modal 'Detail' (Fitur 5)
        function showModalDetailTodo(title, description) {
            document.getElementById("detailTodoTitle").innerText = title;
            // Jika deskripsi kosong, tampilkan pesan default
            document.getElementById("detailTodoDescription").innerText = description || '(Tidak ada deskripsi)';
            var myModal = new bootstrap.Modal(document.getElementById("detailTodo"));
            myModal.show();
        }

        // Inisialisasi SortableJS (Fitur 6)
        var todoList = document.getElementById('todo-list-body');
        new Sortable(todoList, {
            animation: 150,
            ghostClass: 'sortable-ghost', // Kelas untuk item bayangan saat di-drag
            onEnd: function (evt) {
                // Dapatkan semua ID item dalam urutan baru
                var itemElements = todoList.querySelectorAll('tr.todo-item');
                var order = Array.from(itemElements).map(el => el.dataset.id);

                // Kirim urutan baru ke server via AJAX (fetch)
                fetch('?page=updateOrder', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ order: order })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status !== 'success') {
                        console.error('Gagal menyimpan urutan.');
                        // (Opsional) Tampilkan notifikasi error
                    }
                    // Tidak perlu reload, urutan sudah tersimpan
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            }
        });
    </script>
</body>
</html>