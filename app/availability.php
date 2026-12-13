<?php

function getAvailability($pdo, $providerId) {

    $stmt = $pdo->prepare(
        "SELECT * FROM availability
         WHERE provider_id = ?
         ORDER BY start_time"
    );

    $stmt->execute([$providerId]);

    return $stmt->fetchAll();
}

function addAvailability($pdo, $providerId, $start, $end) {

    $pdo->beginTransaction();

    // Prevent simultaneous overlapping slot creation.
    $stmt = $pdo->prepare(
        "SELECT id FROM users WHERE id = ? FOR UPDATE"
    );
    $stmt->execute([$providerId]);
    $stmt->fetchColumn();

    // Check for overlapping times.
    $stmt = $pdo->prepare(
        "SELECT id FROM availability
         WHERE provider_id = ?
         AND start_time < ?
         AND end_time > ?"
    );

    $stmt->execute([$providerId, $end, $start]);

    if ($stmt->fetch()) {
        $pdo->rollBack();
        return false;
    }

    $stmt = $pdo->prepare(
        "INSERT INTO availability
         (provider_id, start_time, end_time)
         VALUES (?, ?, ?)"
    );

    $stmt->execute([$providerId, $start, $end]);

    $pdo->commit();

    return true;
}

function toggleAvailability($pdo, $id, $providerId) {

    $stmt = $pdo->prepare(
        "UPDATE availability
         SET is_available = NOT is_available
         WHERE id = ? AND provider_id = ?"
    );

    $stmt->execute([$id, $providerId]);

    return $stmt->rowCount();
}

function deleteAvailability($pdo, $id, $providerId) {

    $stmt = $pdo->prepare(
        "DELETE FROM availability
         WHERE id = ? AND provider_id = ?"
    );

    $stmt->execute([$id, $providerId]);

    return $stmt->rowCount();
}