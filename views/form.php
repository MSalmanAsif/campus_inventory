<?php $isEdit = ($mode === 'edit'); ?>
<h2 class="h4"><?= $isEdit ? 'Edit Equipment' : 'Add Equipment' ?></h2>
<?php if ($errors): ?>
  <div class="alert alert-danger">Please fix the errors below.</div>
<?php endif; ?>
<form method="post" action="index.php?action=<?= $isEdit ? 'update' : 'store' ?>" class="bg-white p-4 border rounded" style="max-width:600px">
  <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><?php endif; ?>

  <div class="mb-3">
    <label class="form-label" for="item_name">Item name</label>
    <input class="form-control <?= isset($errors['item_name']) ? 'is-invalid' : '' ?>" id="item_name" name="item_name" value="<?= h($item['item_name']) ?>">
    <div class="invalid-feedback"><?= h($errors['item_name'] ?? '') ?></div>
  </div>
  <div class="mb-3">
    <label class="form-label" for="category">Category</label>
    <input class="form-control <?= isset($errors['category']) ? 'is-invalid' : '' ?>" id="category" name="category" list="cats" value="<?= h($item['category']) ?>">
    <datalist id="cats"><option>Laptop</option><option>Projector</option><option>Camera</option><option>Accessory</option><option>Networking</option></datalist>
    <div class="invalid-feedback"><?= h($errors['category'] ?? '') ?></div>
  </div>
  <div class="mb-3">
    <label class="form-label" for="quantity">Quantity</label>
    <input type="number" min="0" class="form-control <?= isset($errors['quantity']) ? 'is-invalid' : '' ?>" id="quantity" name="quantity" value="<?= h($item['quantity']) ?>">
    <div class="invalid-feedback"><?= h($errors['quantity'] ?? '') ?></div>
  </div>
  <div class="mb-3">
    <label class="form-label" for="condition_status">Condition</label>
    <select class="form-select <?= isset($errors['condition_status']) ? 'is-invalid' : '' ?>" id="condition_status" name="condition_status">
      <?php foreach (Equipment::CONDITIONS as $c): ?>
        <option value="<?= h($c) ?>" <?= $c === $item['condition_status'] ? 'selected' : '' ?>><?= h($c) ?></option>
      <?php endforeach; ?>
    </select>
    <div class="invalid-feedback"><?= h($errors['condition_status'] ?? '') ?></div>
  </div>
  <button class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Add Equipment' ?></button>
  <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
</form>
