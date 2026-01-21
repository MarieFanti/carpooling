<h2>Agencies List</h2>

<a href="index.php?page=admin_save_agency" class="btn btn-success mb-3">Add Agency</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($agencies as $agency): ?>
        <tr>
            <td><?= (int)$agency['id'] ?></td>
            <td><?= htmlspecialchars($agency['name']) ?></td>
            <td>
                <a href="index.php?page=admin_save_agency&id=<?= (int)$agency['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="index.php?page=admin_delete_agency&id=<?= (int)$agency['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this agency?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
