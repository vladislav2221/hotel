<?php
function getRooms($conn) {
    $query = "SELECT * FROM rooms WHERE available = 1 ORDER BY price ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRoomById($conn, $id) {
    $query = "SELECT * FROM rooms WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function checkRoomAvailability($conn, $room_id, $check_in, $check_out) {
    $query = "SELECT COUNT(*) as count FROM bookings 
              WHERE room_id = ? 
              AND status IN ('pending', 'confirmed')
              AND ((check_in <= ? AND check_out >= ?) 
              OR (check_in <= ? AND check_out >= ?)
              OR (check_in >= ? AND check_out <= ?))";

    $stmt = $conn->prepare($query);
    $stmt->execute([$room_id, $check_out, $check_in, $check_in, $check_out, $check_in, $check_out]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['count'] == 0;
}

function createBooking($conn, $data) {
    $query = "INSERT INTO bookings 
              (room_id, guest_name, guest_email, guest_phone, check_in, check_out, adults, children, special_requests, total_amount) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($query);
    return $stmt->execute([
        $data['room_id'],
        $data['guest_name'],
        $data['guest_email'],
        $data['guest_phone'],
        $data['check_in'],
        $data['check_out'],
        $data['adults'],
        $data['children'],
        $data['special_requests'],
        $data['total_amount']
    ]);
}

function getAllBookings($conn) {
    $query = "SELECT b.*, r.name as room_name, r.type as room_type 
              FROM bookings b 
              LEFT JOIN rooms r ON b.room_id = r.id 
              ORDER BY b.created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function updateBookingStatus($conn, $booking_id, $status) {
    $query = "UPDATE bookings SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    return $stmt->execute([$status, $booking_id]);
}

function calculateTotalAmount($room_price, $check_in, $check_out) {
    $start = new DateTime($check_in);
    $end = new DateTime($check_out);
    $nights = $end->diff($start)->days;
    return $nights * $room_price;
}
?>