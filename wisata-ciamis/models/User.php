<?php
class User {
    public function login(string $u, string $p): bool {
        $st = Database::conn()->prepare("SELECT * FROM users WHERE username = ?");
        $st->execute([$u]);
        $row = $st->fetch();
        return $row && password_verify($p, $row['password']);
    }
}
