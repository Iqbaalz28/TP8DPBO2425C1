<div class="d-flex justify-content-between align-items-center mb-3">
    <h1><?= $title; ?></h1>
    <a type="button" class="btn btn-primary" href="<?= BASE_URL; ?>/department/create">Add New Department</a>
</div>
<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>DEPARTMENT NAME</th>
            <th>HEAD OF DEPARTMENT</th>
            <th>ACTIONS</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($departments as $row): ?>
        <tr>
            <th><?= $row['id']; ?></th>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['head_of_department']); ?></td>
            <td>
                <a class'btn btn-success btn-sm' href='<?= BASE_URL; ?>/department/edit/<?= $row['id']; ?>'>Edit</a>
                <a class='btn btn-danger btn-sm' href='<?= BASE_URL; ?>/department/delete/<?= $row['id']; ?>' onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>