<?php

date_default_timezone_set('Europe/Vilnius');

function getAvailableSlots($pdo, $service) {

    $sql = "SELECT * FROM availability
            WHERE provider_id = ?
            AND is_available = 1
            AND start_time > ?
            AND TIMESTAMPDIFF(MINUTE, start_time, end_time) >= ?
            AND NOT EXISTS (
                SELECT 1 FROM appointments
                WHERE availability_id = availability.id
                AND status <> 'cancelled'
            )
            ORDER BY start_time";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $service['provider_id'],
        date('Y-m-d H:i:s'),
        $service['duration_minutes']
    ]);

    return $stmt->fetchAll();
}

function bookAppointment($pdo, $customerId, $serviceId, $slotId) {

    $pdo->beginTransaction();

    $sql = "SELECT services.price
            FROM services
            JOIN availability
                ON services.provider_id = availability.provider_id
            WHERE services.id = ?
            AND availability.id = ?
            AND services.is_active = 1
            AND availability.is_available = 1
            AND availability.start_time > ?
            AND TIMESTAMPDIFF(
                MINUTE, availability.start_time, availability.end_time
            ) >= services.duration_minutes
            FOR UPDATE";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $serviceId,
        $slotId,
        date('Y-m-d H:i:s')
    ]);

    $price = $stmt->fetchColumn();

    if ($price === false) {
        $pdo->rollBack();
        return false;
    }

    $stmt = $pdo->prepare(
        "INSERT INTO appointments
        (customer_id, service_id, availability_id, total_price)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([
        $customerId,
        $serviceId,
        $slotId,
        $price
    ]);

    $pdo->commit();

    return true;
}

function getCustomerAppointments($pdo, $customerId) {

    $sql = "SELECT appointments.*,
                   services.title,
                   availability.start_time,
                   availability.end_time
            FROM appointments
            JOIN services
                ON appointments.service_id = services.id
            JOIN availability
                ON appointments.availability_id = availability.id
            WHERE appointments.customer_id = ?
            ORDER BY availability.start_time";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$customerId]);

    return $stmt->fetchAll();
}
function getProviderAppointments($pdo, $providerId) {

    $sql = "SELECT appointments.*, services.title,
                   users.name AS customer,
                   availability.start_time,
                   availability.end_time
            FROM appointments
            JOIN services ON appointments.service_id = services.id
            JOIN users ON appointments.customer_id = users.id
            JOIN availability ON appointments.availability_id = availability.id
            WHERE services.provider_id = ?
            ORDER BY availability.start_time";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$providerId]);

    return $stmt->fetchAll();
}
function updateAppointment($pdo, $id, $userId, $role, $status) {

    $sql = "UPDATE appointments AS a
            JOIN services AS s ON a.service_id = s.id
            JOIN availability AS v ON a.availability_id = v.id
            SET a.status = ?
            WHERE a.id = ?";

    $params = [$status, $id, $userId];
    $now = date('Y-m-d H:i:s');

    if ($role === 'customer' && $status === 'cancelled') {

        $sql .= " AND a.customer_id = ?
                  AND a.status IN ('pending', 'confirmed')
                  AND v.start_time > ?";

        $params[] = $now;

    } elseif ($role === 'provider') {

        $sql .= " AND s.provider_id = ?";

        if ($status === 'confirmed') {

            $sql .= " AND a.status = 'pending'
                      AND v.start_time > ?";

            $params[] = $now;

        } elseif ($status === 'completed') {

            $sql .= " AND a.status = 'confirmed'
                      AND v.end_time <= ?";

            $params[] = $now;

        } elseif ($status === 'cancelled') {

            $sql .= " AND a.status IN ('pending', 'confirmed')";

        } else {
            return false;
        }

    } else {
        return false;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->rowCount() > 0;
}
function getProviderStats($pdo, $providerId) {

    $sql = "SELECT
                COUNT(*) AS total,
                COUNT(CASE WHEN appointments.status = 'completed'
                      THEN 1 END) AS completed,
                COALESCE(SUM(CASE
                    WHEN appointments.status = 'completed'
                    THEN appointments.total_price
                    ELSE 0
                END), 0) AS revenue
            FROM appointments
            JOIN services ON appointments.service_id = services.id
            WHERE services.provider_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$providerId]);

    return $stmt->fetch();
}