<div class="col-lg-6 m-auto">
    <div class="card">
        <div class="card-header bg-warning">
            <h1 class="text-white text-center"><?= $title; ?></h1>
        </div>
        <div class="card-body">
            <form method="post" action="<?= BASE_URL; ?>/department/update">
                <input type="hidden" name="id" value="<?= $department['id']; ?>">
                
                <div class="mb-3">
                    <label class="form-label">DEPARTMENT NAME:</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($department['name']); ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">HEAD OF DEPARTMENT:</label>
                    <input type="text" name="head_of_department" value="<?= htmlspecialchars($department['head_of_department']); ?>" class="form-control" required>
                </div>
                <button class="btn btn-success" type="submit" name="submit">Update</button>
                <a class="btn btn-info" href="<?= BASE_URL; ?>/department">Cancel</a>
            </form>
        </div>
    </div>
</div>