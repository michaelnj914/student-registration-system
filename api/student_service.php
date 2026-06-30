<?php
session_start();

if (isset($_SERVER['HTTP_APICOMMAND'])) {
    $api = $_SERVER['HTTP_APICOMMAND'];

    // Public route — anyone can submit the form
    if ($api == 'create-student') {
        create_student();
    }

    // add this route with the others at the top
    if ($api == 'get-stats') {
        get_stats();
    }

    // Protected routes — must be logged in
    if (!isset($_SESSION['admin'])) {
        exit(json_encode(["success" => false, "message" => "Unauthorized access"]));
    }

    if ($api == 'get-student-list') {
        get_student_list();
    }

    if ($api == 'delete-student') {
        if (isset($_POST['id'])) {
            delete_student($_POST['id']);
        }
    }

    if ($api == 'update-status') {
        if (isset($_POST['id']) && isset($_POST['status'])) {
            update_status($_POST['id'], $_POST['status']);
        }
    }


    if ($api == 'get-registrations-timeline') {
        get_registrations_timeline();
    }

    if ($api == 'get-course-breakdown') {
        get_course_breakdown();
    }
}

// ---- FUNCTIONS ----

function create_student() {
    require_once "db_config.php";
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

    if ($conn->connect_error) {
        exit(json_encode(["success" => false, "message" => "Connection failed"]));
    }

    // Same pattern as OJT — get all POST fields dynamically
    $formData = array_filter($_POST);
    $keys = array_keys($formData);
    $all_fieldnames = implode(",", $keys);
    $all_values = '';
    foreach ($keys as $key) {
        if (is_string($formData[$key])) {
            $all_values .= "'" . $conn->real_escape_string($formData[$key]) . "',";
        } else {
            $all_values .= $formData[$key] . ",";
        }
    }
    $all_values = substr($all_values, 0, -1);

    $result = $conn->query("INSERT INTO students ($all_fieldnames) VALUES ($all_values)");
    $conn->close();

    if ($result) {
        exit(json_encode(["success" => true, "message" => "Registered successfully"]));
    } else {
        exit(json_encode(["success" => false, "message" => "Registration failed"]));
    }
}


function get_student_list() {
    require_once "db_config.php";
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

    if ($conn->connect_error) {
        exit(json_encode(["success" => false, "message" => "Connection failed"]));
    }

    $search  = isset($_POST['search'])  ? $conn->real_escape_string($_POST['search'])  : '';
    $status  = isset($_POST['status'])  ? $conn->real_escape_string($_POST['status'])  : '';
    $course  = isset($_POST['course'])  ? $conn->real_escape_string($_POST['course'])  : '';

    // Pagination — get page number from frontend, default is page 1
    $page     = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $limit    = 10; // students per page
    $offset   = ($page - 1) * $limit;

    // Base query
    $where = "WHERE 1=1";
    if ($search) $where .= " AND (firstName LIKE '%$search%' OR lastName LIKE '%$search%' OR course LIKE '%$search%')";
    if ($status) $where .= " AND status = '$status'";
    if ($course) $where .= " AND course = '$course'";

    // Get total count first (for pagination buttons)
    $countResult = $conn->query("SELECT COUNT(*) AS total FROM students $where");
    $totalRows   = $countResult->fetch_assoc()['total'];
    $totalPages  = ceil($totalRows / $limit);

    // Get paginated rows
    $result = $conn->query("SELECT * FROM students $where ORDER BY dateRegistered DESC LIMIT $limit OFFSET $offset");
    $conn->close();

    if ($result->num_rows > 0) {
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        exit(json_encode([
            "success"     => true,
            "result"      => $rows,
            "totalPages"  => $totalPages,
            "currentPage" => $page,
            "totalRows"   => $totalRows
        ]));
    } else {
        exit(json_encode(["success" => false, "message" => "No students found"]));
    }
}

function delete_student($id) {
    require_once "db_config.php";
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

    if ($conn->connect_error) {
        exit(json_encode(["success" => false, "message" => "Connection failed"]));
    }

    $result = $conn->query("DELETE FROM students WHERE id = $id");
    $conn->close();

    if ($result) {
        exit(json_encode(["success" => true, "message" => "Student deleted"]));
    } else {
        exit(json_encode(["success" => false, "message" => "Delete failed"]));
    }
}

function update_status($id, $status) {
    require_once "db_config.php";
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

    if ($conn->connect_error) {
        exit(json_encode(["success" => false, "message" => "Connection failed"]));
    }

    $status = $conn->real_escape_string($status);
    $result = $conn->query("UPDATE students SET status = '$status' WHERE id = $id");
    $conn->close();

    if ($result) {
        exit(json_encode(["success" => true, "message" => "Status updated"]));
    } else {
        exit(json_encode(["success" => false, "message" => "Update failed"]));
    }
}


function get_stats() {
    require_once "db_config.php";
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

    if ($conn->connect_error) {
        exit(json_encode(["success" => false, "message" => "Connection failed"]));
    }

    // COUNT() queries grouped by status — all in one query
    $result = $conn->query("
        SELECT
            COUNT(*) AS total,
            SUM(status = 'Enrolled') AS enrolled,
            SUM(status = 'Pending')  AS pending,
            SUM(status = 'Rejected') AS rejected
        FROM students
    ");

    $stats = $result->fetch_assoc();
    $conn->close();

    exit(json_encode(["success" => true, "result" => $stats]));
}


function get_registrations_timeline() {
    require_once "db_config.php";
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

    if ($conn->connect_error) {
        exit(json_encode(["success" => false, "message" => "Connection failed"]));
    }

    // Group registrations by date — last 14 days
    $result = $conn->query("
        SELECT dateRegistered, COUNT(*) AS count
        FROM students
        WHERE dateRegistered >= DATE_SUB(CURDATE(), INTERVAL 14 DAY)
        GROUP BY dateRegistered
        ORDER BY dateRegistered ASC
    ");

    $rows = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();

    exit(json_encode(["success" => true, "result" => $rows]));
}

function get_course_breakdown() {
    require_once "db_config.php";
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

    if ($conn->connect_error) {
        exit(json_encode(["success" => false, "message" => "Connection failed"]));
    }

    // Group students by course
    $result = $conn->query("
        SELECT course, COUNT(*) AS count
        FROM students
        GROUP BY course
        ORDER BY count DESC
    ");

    $rows = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();

    exit(json_encode(["success" => true, "result" => $rows]));
}
?>