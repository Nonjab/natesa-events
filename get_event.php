<?php
header('Content-Type: application/json');
require_once 'db.php';

$result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

echo json_encode($events);

// Fetch events from DB
async function getEventsFromDB() {
    const res = await fetch('get_event.php');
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

// Delete event
async function deleteEventFromDB(id) {
    const formData = new FormData();
    formData.append('id', id);

    const res = await fetch('delete_event.php', { method: 'POST', body: formData });
    const result = await res.json();
    if (!result.success) throw new Error(result.message);
}

?>
