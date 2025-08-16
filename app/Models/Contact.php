<?php

namespace App\Models;

use App\Core\DB;

class Contact {
    public static function allByUser(int $userId): array {
        $st = DB::pdo()->prepare("SELECT * FROM contacts WHERE user_id = ? ORDER BY id DESC");
        $st->execute([$userId]);
        return $st->fetchAll();
    }
    public static function find(int $id, int $userId){
        $st = DB::pdo()->prepare("SELECT * FROM contacts WHERE id = ? AND user_id = ?");
        $st->execute([$id,$userId]);
        return $st->fetch();
    }
    public static function create(array $c): int {
        $st = DB::pdo()->prepare("
          INSERT INTO contacts(user_id,first_name,last_name,phone,email,image_path,created_at)
          VALUES(?,?,?,?,?,?,NOW())
        ");
        $st->execute([$c['user_id'],$c['first_name'],$c['last_name'],$c['phone'],$c['email'],$c['image_path']]);
        return (int)DB::pdo()->lastInsertId();
    }
    public static function update(int $id, int $userId, array $c): void {
        $st = DB::pdo()->prepare("
          UPDATE contacts SET first_name=?, last_name=?, phone=?, email=?, image_path=? 
          WHERE id=? AND user_id=?
        ");
        $st->execute([$c['first_name'],$c['last_name'],$c['phone'],$c['email'],$c['image_path'],$id,$userId]);
    }
    public static function delete(int $id, int $userId): void {
        $st = DB::pdo()->prepare("DELETE FROM contacts WHERE id=? AND user_id=?");
        $st->execute([$id,$userId]);
    }
}