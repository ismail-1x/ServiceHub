<?php

function createUser($pdo, $name, $email, $passwordHash, $role) {

    $sql = "INSERT INTO users (name, email, password_hash, role)
            VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $name,
        $email,
        $passwordHash,
        $role
    ]);
}
function findUserByEmail($pdo, $email) {

    $sql = "SELECT * FROM users WHERE email = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    return $stmt->fetch();
}