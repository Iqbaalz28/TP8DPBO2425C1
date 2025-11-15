<div class="col-lg-6 m-auto">
    <div class="card">
        <div class="card-header bg-primary">
            <h1 class="text-white text-center"><?= $title; ?></h1>
        </div>
        <div class="card-body">
            <form method="post" action="<?= BASE_URL; ?>/lecturer/store">
                <div class="mb-3">
                    <label class="form-label">NAME:</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">NIDN:</label>
                    <input type="text" name="nidn" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">PHONE:</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">JOIN DATE:</label>
                    <input type="date" name="join_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">DEPARTMENT:</label>
                    <select name="department_id" class="form-control" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= $dept['id']; ?>"><?= htmlspecialchars($dept['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="btn btn-success" type="submit" name="submit">Submit</button>
                <a class="btn btn-info" href="<?= BASE_URL; ?>/lecturer">Cancel</a>
            </form>
        </div>
    </div>
</div>