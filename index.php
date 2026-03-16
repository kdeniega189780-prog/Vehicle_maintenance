<?php require_once 'header.php'; ?>

<style>
    body {
        background: #619967;
        margin: 0;
        padding: 20px;
    }
</style>


<div class="card p-4 shadow-sm">
    <h2 class="mb-4">Maintenance Records</h2>

    <?php
    require_once 'db.php';

    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['role'];

    // Pagination
    $limit = 5;
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $offset = ($page - 1) * $limit;

    // Search
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $search_sql = '';
    $search_params = [];

    if ($search !== '') {
        $search_sql = " AND (vehicle_name LIKE ? OR description LIKE ?)";
        $search_params[] = "%$search%";
        $search_params[] = "%$search%";
    }

    // Count total records
    if ($role === 'admin') {
        $count_sql = "SELECT COUNT(*) FROM maintenance_records WHERE 1=1 $search_sql";
        $count_params = $search_params;
    } else {
        $count_sql = "SELECT COUNT(*) FROM maintenance_records WHERE user_id = ? $search_sql";
        $count_params = array_merge([$user_id], $search_params);
    }

    $stmt = $pdo->prepare($count_sql);
    $stmt->execute($count_params);
    $total_records = $stmt->fetchColumn();
    $total_pages = ceil($total_records / $limit);

    // Fetch records
    if ($role === 'admin') {
        $sql = "SELECT * FROM maintenance_records 
                WHERE 1=1 $search_sql 
                ORDER BY service_date DESC 
                LIMIT $limit OFFSET $offset";
        $query_params = $search_params;
    } else {
        $sql = "SELECT * FROM maintenance_records 
                WHERE user_id = ? $search_sql 
                ORDER BY service_date DESC 
                LIMIT $limit OFFSET $offset";
        $query_params = array_merge([$user_id], $search_params);
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($query_params);
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <!-- Search Form -->
    <form method="GET" class="row g-3 mb-3">
        <div class="col-auto">
            <input 
                type="text" 
                name="search" 
                class="form-control" 
                placeholder="Search vehicle or description"
                value="<?= htmlspecialchars($search) ?>"
            >
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="index.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <!-- Add New Button -->
    <a href="create.php" class="btn btn-success mb-3">➕ Add New Record</a>

    <!-- Records Table -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Vehicle</th>
                <th>Service Date</th>
                <th>Description</th>
                <th>Cost ($)</th>
                <?php if ($role === 'admin'): ?>
                    <th>User ID</th>
                <?php endif; ?>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($records) > 0): ?>
                <?php foreach ($records as $r): ?>
                    <tr>
                        <td><?= $r['id'] ?></td>
                        <td><?= htmlspecialchars($r['vehicle_name']) ?></td>
                        <td><?= htmlspecialchars($r['service_date']) ?></td>
                        <td><?= htmlspecialchars($r['description']) ?></td>
                        <td><?= number_format($r['cost'], 2) ?></td>
                        <?php if ($role === 'admin'): ?>
                            <td><?= $r['user_id'] ?></td>
                        <?php endif; ?>
                        <td>
                            <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete.php?id=<?= $r['id'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this record?')">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= ($role === 'admin') ? 7 : 6 ?>" class="text-center">
                        No maintenance records found.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>
<?php require_once 'footer.php'; ?>