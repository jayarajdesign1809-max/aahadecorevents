<?php

/**
 * PHP iCalendar (.ics) Generator Script
 *
 * This script defines event data and then outputs a complete iCalendar file
 * containing the Engagement and Wedding events, including custom alerts.
 * This format is fully compatible with iPhone (Apple Calendar) and Android (Google/Samsung Calendar).
 */

// --- 1. DEFINED EVENT DATA (from previous context) ---

// Global event details provided by the user (shared between events)
$event_description = "Join us for our Engagement and wedding ceremony";
$event_location = "Muthu lakshmi mandapam";
$map_link = "https://maps.app.goo.gl/tQxzheMRUhebWrJG9";

// Define the two events in a structured array
$events = [
    // --- Event 1: Engagement (17th Oct) ---
    [
        "title" => "Yamuna & Kabali's Engagement",
        "description" => $event_description,
        "location" => $event_location,
        "map_link" => $map_link,
        
        // Event Date and Time
        "date" => "2025-10-17",
        "start_time" => "18:30:00", // 6:30 PM
        
        // Define specific absolute alert times
        "alerts_time" => [
            "2025-10-17 17:45:00", // 5:45 PM
            "2025-10-17 18:00:00", // 6:00 PM
            "2025-10-17 18:15:00"  // 6:15 PM
        ]
    ],

    // --- Event 2: Wedding (18th Oct) ---
    [
        "title" => "Yamuna & Kabali's Wedding Celebration",
        "description" => $event_description,
        "location" => $event_location,
        "map_link" => $map_link,
        
        // Event Date and Time
        "date" => "2025-10-18",
        "start_time" => "10:00:00", // 10:00 AM
        
        // Define specific absolute alert times
        "alerts_time" => [
            "2025-10-18 08:00:00", // 8:00 AM
            "2025-10-18 20:30:00"  // 8:30 PM
        ]
    ]
];

// --- Helper Function for iCalendar Formatting ---

/**
 * Converts a YYYY-MM-DD HH:MM:SS string to iCalendar format (YYYYMMDDTHHMMSS).
 * NOTE: This uses floating time (no Z or time zone specified), which is often
 * the simplest way for local events to be interpreted correctly by the client's
 * default calendar settings.
 *
 * @param string $datetime_str The datetime string.
 * @return string The formatted iCalendar datetime.
 */
function format_datetime_ics(string $datetime_str): string {
    try {
        $dt = new DateTime($datetime_str);
        return $dt->format('Ymd\THis');
    } catch (Exception $e) {
        // Fallback for error handling if the date format is invalid
        return '';
    }
}

// --- 2. SET HEADERS FOR .ICS DOWNLOAD ---
header('Content-type: text/calendar; charset=utf-8');
header('Content-Disposition: attachment; filename="wedding_event.ics"');
header('Expires: 0'); // Added for better compatibility and forcing download

// --- 3. GENERATE THE ICS CONTENT ---
$ics_content = "BEGIN:VCALENDAR\r\n";
$ics_content .= "VERSION:2.0\r\n";
$ics_content .= "PRODID:-//YamunaAndKabali//WeddingEvents//EN\r\n"; // Unique identifier
$ics_content .= "METHOD:PUBLISH\r\n"; // Added for better client parsing on mobile
$ics_content .= "X-WR-CALNAME:Yamuna & Kabali Wedding Events\r\n"; // Calendar name for client import

// Get the current time for DTSTAMP
$dtstamp = format_datetime_ics(date('Y-m-d H:i:s'));

foreach ($events as $index => $event) {
    // Generate a unique ID for each event
    $uid = uniqid(date('YmdHis') . $index . '-', true);
    
    // Combine date and start time for DTSTART
    $dt_start_str = $event['date'] . ' ' . $event['start_time'];
    $dt_start = format_datetime_ics($dt_start_str);
    
    // Calculate a 1-hour end time for DTEND
    $dt_end_obj = new DateTime($dt_start_str);
    $dt_end_obj->modify('+1 hour');
    $dt_end = format_datetime_ics($dt_end_obj->format('Y-m-d H:i:s'));

    // Start VEVENT block
    $ics_content .= "BEGIN:VEVENT\r\n";
    $ics_content .= "UID:{$uid}\r\n";
    $ics_content .= "DTSTAMP:{$dtstamp}\r\n";
    $ics_content .= "DTSTART:{$dt_start}\r\n";
    $ics_content .= "DTEND:{$dt_end}\r\n";
    $ics_content .= "SUMMARY:" . $event['title'] . "\r\n";
    $ics_content .= "LOCATION:" . $event['location'] . "\r\n";
    $ics_content .= "DESCRIPTION:" . $event['description'] . "\r\n";
    $ics_content .= "URL;VALUE=URI:" . $event['map_link'] . "\r\n";

    // Add ALARMS (VALARM) for each specified time
    foreach ($event['alerts_time'] as $alert_time_str) {
        $dt_alert = format_datetime_ics($alert_time_str);
        
        $ics_content .= "BEGIN:VALARM\r\n";
        $ics_content .= "ACTION:DISPLAY\r\n";
        // TRIGGER uses absolute time for the specific alert setup requested
        $ics_content .= "TRIGGER;VALUE=DATE-TIME:{$dt_alert}\r\n";
        $ics_content .= "DESCRIPTION:Reminder for " . $event['title'] . "\r\n";
        $ics_content .= "END:VALARM\r\n";
    }

    // End VEVENT block
    $ics_content .= "END:VEVENT\r\n";
}

// --- 4. CLOSE AND OUTPUT ---
$ics_content .= "END:VCALENDAR\r\n";

// Output the final ICS content
echo $ics_content;

?>
