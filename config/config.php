<?php

return [
  'dsn' => 'mysql:host=127.0.0.1;port=3306;dbname=phonebook;charset=utf8mb4',
  'user' => 'root',
  'password' => 'secret',
  'app_key' => 'change_me_32chars',
  'upload_dir' => __DIR__ . '/../storage/uploads',
  'max_upload_mb' => 5,
];