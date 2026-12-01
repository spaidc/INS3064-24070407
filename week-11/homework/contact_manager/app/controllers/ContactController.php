<?php
/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 11 — Homework 11: ContactController
 * Date:         2026-12-01
 */

namespace App\Controllers;

use App\Models\ContactModel;

class ContactController
{
    private ContactModel $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    /**
     * List all contacts with optional search and sorting.
     */
    public function index(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $sort   = (string) ($_GET['sort'] ?? 'created_at');
        $dir    = strtolower((string) ($_GET['dir'] ?? 'desc'));

        if (!in_array($sort, ['name', 'email', 'group_name', 'created_at'], true)) {
            $sort = 'created_at';
        }
        if (!in_array($dir, ['asc', 'desc'], true)) {
            $dir = 'desc';
        }

        $contacts = $this->contactModel->getAll($search, $sort, $dir);
        $totalContacts = $this->contactModel->countAll();

        $this->render('contacts/index', [
            'pageTitle'     => 'All Contacts',
            'contacts'      => $contacts,
            'totalContacts' => $totalContacts,
            'search'        => $search,
            'sort'          => $sort,
            'dir'           => $dir,
        ]);
    }

    /**
     * Display the create contact form.
     */
    public function create(): void
    {
        $this->render('contacts/create', [
            'pageTitle' => 'Add Contact',
            'errors'    => [],
            'formData'  => [
                'name'       => '',
                'email'      => '',
                'phone'      => '',
                'group_name' => 'General',
                'notes'      => '',
            ],
            'groups'    => ContactModel::GROUPS,
        ]);
    }

    /**
     * Validate and persist a new contact via POST.
     */
    public function store(): void
    {
        $validation = $this->contactModel->validate($_POST);
        $errors     = $validation['errors'];
        $formData   = $validation['data'];

        if (!empty($errors)) {
            $this->render('contacts/create', [
                'pageTitle' => 'Add Contact',
                'errors'    => $errors,
                'formData'  => $formData,
                'groups'    => ContactModel::GROUPS,
            ]);
            return;
        }

        $this->contactModel->create($formData);
        $this->setFlash('success', "Contact '{$formData['name']}' added successfully!");
        $this->redirect('index.php');
    }

    /**
     * Display the edit contact form for a given ID.
     */
    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $contact = ($id !== false && $id !== null && $id > 0)
            ? $this->contactModel->findById($id)
            : null;

        $this->render('contacts/edit', [
            'pageTitle' => 'Edit Contact',
            'contact'   => $contact,
            'errors'    => [],
            'formData'  => [
                'name'       => (string) ($contact['name'] ?? ''),
                'email'      => (string) ($contact['email'] ?? ''),
                'phone'      => (string) ($contact['phone'] ?? ''),
                'group_name' => (string) ($contact['group_name'] ?? 'General'),
                'notes'      => (string) ($contact['notes'] ?? ''),
            ],
            'groups'    => ContactModel::GROUPS,
        ]);
    }

    /**
     * Validate and update an existing contact via POST.
     */
    public function update(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id === false || $id === null || $id <= 0) {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        }

        $contact = ($id !== false && $id !== null && $id > 0)
            ? $this->contactModel->findById($id)
            : null;

        if ($contact === null) {
            $this->setFlash('error', 'Contact not found.');
            $this->redirect('index.php');
        }

        $validation = $this->contactModel->validate($_POST, (int) $contact['id']);
        $errors     = $validation['errors'];
        $formData   = $validation['data'];

        if (!empty($errors)) {
            $this->render('contacts/edit', [
                'pageTitle' => 'Edit Contact',
                'contact'   => $contact,
                'errors'    => $errors,
                'formData'  => $formData,
                'groups'    => ContactModel::GROUPS,
            ]);
            return;
        }

        $this->contactModel->update((int) $contact['id'], $formData);
        $this->setFlash('success', "Contact '{$formData['name']}' updated successfully!");
        $this->redirect('index.php');
    }

    /**
     * Show confirmation page on GET and delete the contact on POST.
     */
    public function delete(): void
    {
        if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $deleteId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if ($deleteId === false || $deleteId === null || $deleteId <= 0) {
                $this->setFlash('error', 'Invalid contact ID.');
                $this->redirect('index.php');
            }

            if ($this->contactModel->delete($deleteId)) {
                $this->setFlash('success', 'Contact deleted successfully!');
            } else {
                $this->setFlash('error', 'Contact was not found or already deleted.');
            }
            $this->redirect('index.php');
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $contact = ($id !== false && $id !== null && $id > 0)
            ? $this->contactModel->findById($id)
            : null;

        $this->render('contacts/delete', [
            'pageTitle' => 'Delete Contact',
            'contact'   => $contact,
        ]);
    }

    /**
     * Render a view template inside the shared layout.
     *
     * @param array<string, mixed> $data
     */
    protected function render(string $view, array $data = []): void
    {
        $e = static fn (mixed $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
        $flash = $this->popFlash();

        extract($data, EXTR_SKIP);

        ob_start();
        require dirname(__DIR__) . "/views/{$view}.php";
        $content = ob_get_clean();

        require dirname(__DIR__) . '/views/layout.php';
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /**
     * @return array{type: string, message: string}|null
     */
    protected function popFlash(): ?array
    {
        if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

    protected function redirect(string $url): never
    {
        header("Location: {$url}");
        exit;
    }
}
