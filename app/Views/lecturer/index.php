<div class="d-flex justify-content-between align-items-center mb-3">
    <h1><?= $title; ?></h1>
    <a type="button" class="btn btn-primary" href="<?= BASE_URL; ?>/lecturer/create">Add New Lecturer</a>
</div>
<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>NAME</th>
            <th>NIDN</th>
            <th>PHONE</th>
            <th>JOIN DATE</th>
            <th>DEPARTMENT</th> <th>ACTIONS</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lecturers as $row): ?>
        <tr>
            <th><?= $row['id']; ?></th>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['nidn']); ?></td>
            <td><?= htmlspecialchars($row['phone']); ?></td>
            <td><?= $row['join_date']; ?></td>
            <td><?= htmlspecialchars($row['department_name'] ?? 'N/A'); ?></td> <td>
                <a class='btn btn-success btn-sm' href='<?= BASE_URL; ?>/lecturer/edit/<?= $row['id']; ?>'>Edit</a>
                <a class='btn btn-danger btn-sm' href='<?= BASE_URL; ?>/lecturer/delete/<?= $row['id']; ?>' onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>