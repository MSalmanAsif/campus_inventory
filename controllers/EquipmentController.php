<?php
// Controller: reads request, calls model, picks view.
class EquipmentController
{
    public function __construct(private Equipment $model) {}

    public function index(): void
    {
        $filter = trim($_GET['category'] ?? '');
        $items  = $filter !== '' ? $this->model->byCategory($filter) : $this->model->all();
        $this->render('list', ['items' => $items, 'filter' => $filter]);
    }

    public function create(): void
    {
        $this->render('form', ['mode' => 'add', 'errors' => [],
            'item' => ['id' => '', 'item_name' => '', 'category' => '', 'quantity' => 1, 'condition_status' => 'Good']]);
    }

    public function store(): void
    {
        $this->requirePost();
        [$errors, $clean] = Equipment::validate($_POST);
        if ($errors) { $this->render('form', ['mode' => 'add', 'errors' => $errors, 'item' => $clean + ['id' => '']]); return; }
        $this->model->create($clean);
        $this->redirect('success', 'Equipment added successfully.');
    }

    public function edit(): void
    {
        $id = $this->validId($_GET['id'] ?? null);
        $item = $id ? $this->model->find($id) : null;
        if (!$item) $this->redirect('danger', 'Record not found.');
        $this->render('form', ['mode' => 'edit', 'errors' => [], 'item' => $item]);
    }

    public function update(): void
    {
        $this->requirePost();
        $id = $this->validId($_POST['id'] ?? null);
        if (!$id || !$this->model->find($id)) $this->redirect('danger', 'Record not found.');
        [$errors, $clean] = Equipment::validate($_POST);
        if ($errors) { $this->render('form', ['mode' => 'edit', 'errors' => $errors, 'item' => $clean + ['id' => $id]]); return; }
        $this->model->update($id, $clean);
        $this->redirect('success', 'Equipment updated successfully.');
    }

    public function destroy(): void
    {
        $this->requirePost();
        $id = $this->validId($_POST['id'] ?? null);
        if ($id && $this->model->delete($id)) $this->redirect('success', 'Equipment deleted successfully.');
        $this->redirect('danger', 'Could not delete: record not found or invalid ID.');
    }

    // ---- helpers ----
    private function validId($v): int|false
    {
        return filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed.'); }
    }

    private function redirect(string $type, string $text): never
    {
        $_SESSION['flash'] = ['type' => $type, 'text' => $text];
        header('Location: index.php');
        exit;
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        require __DIR__ . '/../views/layout_header.php';
        require __DIR__ . "/../views/$view.php";
        require __DIR__ . '/../views/layout_footer.php';
    }
}
