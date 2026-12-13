<?php

function getCategories($pdo) {
    return $pdo->query("SELECT * FROM categories ORDER BY name")
               ->fetchAll();
}

function categoryExists($pdo, $id) {
    $stmt = $pdo->prepare("SELECT id FROM categories WHERE id = ?");
    $stmt->execute([$id]);

    return (bool) $stmt->fetchColumn();
}

function getProviderServices($pdo, $providerId) {
    $sql = "SELECT services.*, categories.name AS category
            FROM services
            JOIN categories ON services.category_id = categories.id
            WHERE provider_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$providerId]);

    return $stmt->fetchAll();
}

function createService($pdo, $providerId, $data) {
    $sql = "INSERT INTO services
            (provider_id, category_id, title, description,
             price, duration_minutes, location)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $providerId,
        $data['category_id'],
        $data['title'],
        $data['description'],
        $data['price'],
        $data['duration_minutes'],
        $data['location']
    ]);
}

function serviceEscape($value) {
    return htmlspecialchars((string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function getService($pdo, $id, $providerId) {

    $stmt = $pdo->prepare(
        "SELECT * FROM services
         WHERE id = ? AND provider_id = ?"
    );

    $stmt->execute([$id, $providerId]);

    return $stmt->fetch();
}

function updateService($pdo, $id, $providerId, $data) {

    $sql = "UPDATE services
            SET category_id = ?, title = ?,
                description = ?, price = ?,
                duration_minutes = ?, location = ?
            WHERE id = ? AND provider_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $data['category_id'],
        $data['title'],
        $data['description'],
        $data['price'],
        $data['duration_minutes'],
        $data['location'],
        $id,
        $providerId
    ]);
}

function deleteService($pdo, $id, $providerId) {

    $stmt = $pdo->prepare(
        "DELETE FROM services
         WHERE id = ? AND provider_id = ?"
    );

    $stmt->execute([$id, $providerId]);

    return $stmt->rowCount();
}
function searchServices($pdo, $search, $category) {

    $sql = "SELECT services.*,
                   categories.name AS category,
                   users.name AS provider
            FROM services
            JOIN categories ON services.category_id = categories.id
            JOIN users ON services.provider_id = users.id
            WHERE services.is_active = 1";

    $params = [];

    if ($search !== '') {
        $sql .= " AND (services.title LIKE ? OR users.name LIKE ?)";

        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
    }

    if ($category !== '') {
        $sql .= " AND services.category_id = ?";
        $params[] = $category;
    }

    $sql .= " ORDER BY services.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}
function getPublicService($pdo, $id) {

    $sql = "SELECT services.*,
                   categories.name AS category,
                   users.name AS provider
            FROM services
            JOIN categories ON services.category_id = categories.id
            JOIN users ON services.provider_id = users.id
            WHERE services.id = ?
            AND services.is_active = 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetch();
}