<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $id = (int)$id;

    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => $stmt->error]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    }
}


// Fetch events from DB
async function getEventsFromDB() {
    const res = await fetch('get_events.php');
    return await res.json();
}

// Add new event

// Delete event
async function deleteEventFromDB(id) {
    const formData = new FormData();
    formData.append('id', id);

    const res = await fetch('delete_event.php', { method: 'POST', body: formData });
    const result = await res.json();
    if (!result.success) throw new Error(result.message);
}

?>
