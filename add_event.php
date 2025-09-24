<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = $_POST['title'] ?? '';
    $date        = $_POST['date'] ?? '';
    $time        = $_POST['time'] ?? '';
    $location    = $_POST['location'] ?? '';
    $description = $_POST['description'] ?? '';
    $image       = $_POST['image'] ?? '';
    $category    = $_POST['category'] ?? '';

    if (!$title || !$date || !$time || !$location || !$description) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO events (title, event_date, event_time, location, description, image, category) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $title, $date, $time, $location, $description, $image, $category);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'id' => $stmt->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

// Fetch events from DB
async function getEventsFromDB() {
    const res = await fetch('get_events.php');
    return await res.json();
}

// Add new event
async function addEvent(eventData) {
    const formData = new FormData();
    for (const key in eventData) formData.append(key, eventData[key]);

    const res = await fetch('add_event.php', { method: 'POST', body: formData });
    const result = await res.json();
    if (!result.success) throw new Error(result.message);
}

/

?>
