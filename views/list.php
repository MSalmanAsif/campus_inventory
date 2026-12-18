<h2 class="h4">Inventory</h2>
<form class="row g-2 mb-3" method="get" action="index.php">
  <div class="col-sm-6 col-md-4">
    <input type="text" name="category" class="form-control" placeholder="Filter by category (e.g. Laptop)" value="<?= h($filter) ?>">
  </div>
  <div class="col-auto">
    <button class="btn btn-primary">Search</button>
    <a href="index.php" class="btn btn-outline-secondary">Reset</a>
  </div>
</form>
<div class="table-responsive">
<table class="table table-bordered table-striped bg-white align-middle">
  <thead class="table-dark">
    <tr><th>ID</th><th>Item</th><th>Category</th><th>Qty</th><th>Condition</th><th>Date Added</th><th>Actions</th></tr>
  </thead>
  <tbody>
  <?php if (!$items): ?>
    <tr><td colspan="7" class="text-center">No equipment found.</td></tr>
  <?php endif; ?>
  <?php foreach ($items as $row): ?>
    <tr>
      <td><?= h($row['id']) ?></td>
      <td><?= h($row['item_name']) ?></td>
      <td><?= h($row['category']) ?></td>
      <td><?= h($row['quantity']) ?></td>
      <td><?= h($row['condition_status']) ?></td>
      <td><?= h($row['date_added']) ?></td>
      <td class="text-nowrap">
        <a class="btn btn-sm btn-warning" href="index.php?action=edit&id=<?= (int)$row['id'] ?>">Edit</a>
        <form class="d-inline" method="post" action="index.php?action=destroy"
              onsubmit="return confirm('Delete this equipment record?');">
          <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
