<?php
require __DIR__ . '/vendor/autoload.php';
$row = App\Models\AvailabilityCalendar::where('date', '2026-06-15')->first();
if ($row) {
    echo json_encode(['date' => $row->date, 'status' => $row->status, 'notes' => $row->notes]);
} else {
    echo 'MISSING';
}
