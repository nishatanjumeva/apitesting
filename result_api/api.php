
<?php
header("Content-Type: application/json");

include 'db.php';

// Get HTTP request method
$method = $_SERVER['REQUEST_METHOD'];

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Function to send JSON response
function response($status, $message, $data = null) {
    http_response_code($status);

    echo json_encode([
        "status" => $status,
        "message" => $message,
        "data" => $data
    ]);

    exit;
}

// GET: Get All or Single Result
if ($method == "GET") {

    if (isset($_GET['id'])) {

        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            response(400, "Invalid student ID");
        }

        $stmt = mysqli_prepare($conn,
            "SELECT * FROM results WHERE id = ?");

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        if (!$row) {
            response(404, "Student result not found");
        }

        response(200, "Single result retrieved successfully", $row);

    } else {

        $result = mysqli_query($conn, "SELECT * FROM results");

        $rows = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }

        response(200, "All results retrieved successfully", $rows);
    }
}

// POST: Store New Result
elseif ($method == "POST") {

    $required = ['student_name', 'student_reg', 'subject', 'marks', 'grade'];

    foreach ($required as $field) {
        if (!isset($data[$field]) || !is_scalar($data[$field]) ||
            trim((string)$data[$field]) === '') {
            response(400, "Missing or invalid field: $field");
        }
    }

    $name = trim($data['student_name']);
    $reg = trim($data['student_reg']);
    $subject = trim($data['subject']);
    $marks = filter_var($data['marks'], FILTER_VALIDATE_INT);
    $grade = trim($data['grade']);

    if (!$marks && $marks !== 0) {
        response(400, "Marks must be an integer");
    }

    if ($marks < 0 || $marks > 100) {
        response(400, "Marks must be between 0 and 100");
    }

    $stmt = mysqli_prepare($conn,
        "INSERT INTO results
        (student_name, student_reg, subject, marks, grade)
        VALUES (?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "sssis",
        $name, $reg, $subject, $marks, $grade);

    if (mysqli_stmt_execute($stmt)) {
        response(201, "Result stored successfully",
            ["id" => mysqli_insert_id($conn)]);
    }

    response(500, "Failed to store result");
}

// PUT: Update Single or Multiple Results
elseif ($method == "PUT") {

    // Update multiple students
    if (isset($data['updates'])) {

        if (!is_array($data['updates']) ||
            count($data['updates']) == 0) {
            response(400, "Invalid updates array");
        }

        $required = ['id', 'student_name', 'student_reg',
                     'subject', 'marks', 'grade'];

        mysqli_begin_transaction($conn);

        foreach ($data['updates'] as $item) {

            foreach ($required as $field) {
                if (!isset($item[$field]) ||
                    !is_scalar($item[$field]) ||
                    trim((string)$item[$field]) === '') {
                    mysqli_rollback($conn);
                    response(400, "Missing or invalid field: $field");
                }
            }

            $id = filter_var($item['id'], FILTER_VALIDATE_INT);
            $marks = filter_var($item['marks'], FILTER_VALIDATE_INT);

            if (!$id || $id < 1 || $marks === false ||
                $marks < 0 || $marks > 100) {
                mysqli_rollback($conn);
                response(400, "Invalid ID or marks");
            }

            $name = trim($item['student_name']);
            $reg = trim($item['student_reg']);
            $subject = trim($item['subject']);
            $grade = trim($item['grade']);

            $stmt = mysqli_prepare($conn,
                "UPDATE results SET
                student_name=?, student_reg=?,
                subject=?, marks=?, grade=?
                WHERE id=?");

            mysqli_stmt_bind_param($stmt, "sssisi",
                $name, $reg, $subject, $marks, $grade, $id);

            if (!mysqli_stmt_execute($stmt)) {
                mysqli_rollback($conn);
                response(500, "Multiple update failed");
            }

            if (mysqli_stmt_affected_rows($stmt) == 0) {
                $check = mysqli_prepare($conn,
                    "SELECT id FROM results WHERE id=?");
                mysqli_stmt_bind_param($check, "i", $id);
                mysqli_stmt_execute($check);
                mysqli_stmt_store_result($check);

                if (mysqli_stmt_num_rows($check) == 0) {
                    mysqli_rollback($conn);
                    response(404, "Student ID not found: $id");
                }
            }
        }

        mysqli_commit($conn);
        response(200, "Multiple results updated successfully");
    }

    // Update single student
    else {

        $required = ['id', 'student_name', 'student_reg',
                     'subject', 'marks', 'grade'];

        foreach ($required as $field) {
            if (!isset($data[$field]) ||
                !is_scalar($data[$field]) ||
                trim((string)$data[$field]) === '') {
                response(400, "Missing or invalid field: $field");
            }
        }

        $id = filter_var($data['id'], FILTER_VALIDATE_INT);
        $marks = filter_var($data['marks'], FILTER_VALIDATE_INT);

        if (!$id || $id < 1 || $marks === false ||
            $marks < 0 || $marks > 100) {
            response(400, "Invalid ID or marks");
        }

        $name = trim($data['student_name']);
        $reg = trim($data['student_reg']);
        $subject = trim($data['subject']);
        $grade = trim($data['grade']);

        $stmt = mysqli_prepare($conn,
            "UPDATE results SET
            student_name=?, student_reg=?,
            subject=?, marks=?, grade=?
            WHERE id=?");

        mysqli_stmt_bind_param($stmt, "sssisi",
            $name, $reg, $subject, $marks, $grade, $id);

        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) == 0) {
            $check = mysqli_prepare($conn,
                "SELECT id FROM results WHERE id=?");
            mysqli_stmt_bind_param($check, "i", $id);
            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);

            if (mysqli_stmt_num_rows($check) == 0) {
                response(404, "Student result not found");
            }
        }

        response(200, "Single result updated successfully");
    }
}

// DELETE: Delete Single Result
elseif ($method == "DELETE") {

    if (!isset($_GET['id'])) {
        response(400, "Student ID is required");
    }

    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        response(400, "Invalid student ID");
    }

    $stmt = mysqli_prepare($conn,
        "DELETE FROM results WHERE id=?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) == 0) {
        response(404, "Student result not found");
    }

    response(200, "Student result deleted successfully");
}

// Invalid HTTP Method
else {
    response(405, "Method not allowed");
}

?>
