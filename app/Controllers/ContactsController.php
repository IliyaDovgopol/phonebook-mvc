<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Contact;

final class ContactsController extends Controller
{
    private function requireAuth(): int {
        if (empty($_SESSION['user_id'])) { header('Location: /', true, 303); exit; }
        return (int)$_SESSION['user_id'];
    }

    public function index(): string {
        $uid = $this->requireAuth();
        $contacts = Contact::allByUser($uid);
        return $this->view('contacts/index', compact('contacts'));
    }

    public function store(): string {
        $uid   = $this->requireAuth();
        $first = trim($_POST['first_name'] ?? '');
        $last  = trim($_POST['last_name']  ?? '');
        $phone = trim($_POST['phone']      ?? '');
        $email = trim($_POST['email']      ?? '');

        if ($first === '' || $last === '') {
            return $this->json(['ok'=>false,'error'=>'First and last name are required'], 422);
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->json(['ok'=>false,'error'=>'Invalid email'], 422);
        }

        // image upload
        $imagePath = null;
        if (!empty($_FILES['image']['name']) && (int)($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if ((int)$_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                return $this->json(['ok'=>false,'error'=>'Upload error'], 400);
            }
            $tmp  = $_FILES['image']['tmp_name'];
            $size = (int)($_FILES['image']['size'] ?? 0);
            if ($size > 5 * 1024 * 1024) {
                return $this->json(['ok'=>false,'error'=>'Max 5MB'], 422);
            }

            // Detect extension
            $ext = null;
            if (class_exists(\finfo::class)) {
                $fi   = new \finfo(FILEINFO_MIME_TYPE);
                $mime = (string)$fi->file($tmp);
                $map  = ['image/jpeg'=>'jpg','image/png'=>'png'];
                $ext  = $map[$mime] ?? null;
            } else {
                $info = @getimagesize($tmp);
                $map  = [IMAGETYPE_JPEG=>'jpg', IMAGETYPE_PNG=>'png'];
                $ext  = $info ? ($map[$info[2]] ?? null) : null;
            }
            if (!$ext) {
                return $this->json(['ok'=>false,'error'=>'Only JPG/PNG allowed'], 422);
            }

            // Save public/uploads
            $uploadsDir = \dirname(__DIR__, 2) . '/public/uploads';
            if (!is_dir($uploadsDir)) { @mkdir($uploadsDir, 0777, true); }
            $fileName = 'img_'.bin2hex(random_bytes(6)).'.'.$ext;
            $dest     = $uploadsDir . DIRECTORY_SEPARATOR . $fileName;
            if (!@move_uploaded_file($tmp, $dest)) {
                return $this->json(['ok'=>false,'error'=>'Failed to save file'], 500);
            }
            $imagePath = '/uploads/' . $fileName; // web path
        }

        $id = Contact::create([
            'user_id'    => $uid,
            'first_name' => $first,
            'last_name'  => $last,
            'phone'      => $phone,
            'email'      => $email,
            'image_path' => $imagePath,
        ]);

        $contact = Contact::find($id, $uid) ?? [
            'id'         => $id,
            'first_name' => $first,
            'last_name'  => $last,
            'phone'      => $phone,
            'email'      => $email,
            'image_path' => $imagePath,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        // JSON for AJAX, PRG otherwise
        if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            return $this->json(['ok'=>true,'contact'=>$contact], 201);
        }
        header('Location: /contacts', true, 303); exit;
    }


    private function json(array $data, int $code = 200): string {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }
}
