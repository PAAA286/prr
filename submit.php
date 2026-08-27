<?php
$host = "localhost";
$user = "root";
$pass = "Albee2806@"; // Default XAMPP password is empty
$dbname = "nita_survey_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    function getPost($key) {
        return isset($_POST[$key]) ? trim($_POST[$key]) : null;
    }

    $mda = getPost('mda');
    $dept = getPost('dept');
    $role = getPost('role');
    $years = getPost('years');
    $uses_comp = getPost('usesComputer');
    
    $b1 = getPost('b1'); $b2 = getPost('b2'); $b3 = getPost('b3');
    $b4 = getPost('b4'); $b5 = getPost('b5'); $b6 = getPost('b6'); $b7 = getPost('b7');
    
    $c1 = getPost('c1'); $c2 = getPost('c2'); $c3 = getPost('c3');
    $c4 = getPost('c4'); $c5 = getPost('c5'); $c6 = getPost('c6'); $c7 = getPost('c7');
    
    $d1 = getPost('concerns');
    $d2 = getPost('supportNeeds');
    
    $d3_array = isset($_POST['trainingPrefs']) ? $_POST['trainingPrefs'] : [];
    $d3 = implode(", ", $d3_array);
    
    $d4 = getPost('trainWhen');
    $d5 = getPost('readinessScore');
    $e_comments = getPost('otherComments');

    $sql = "INSERT INTO survey_responses (
        mda, department, role_level, years_of_service, uses_computer,
        b1_device_use, b2_internet_search, b3_online_forms, b4_email_comm, b5_govt_systems, b6_learn_software, b7_help_others,
        c1_easier_access, c2_comfort_level, c3_service_improve, c4_job_worry, c5_informed_level, c6_leadership_commit, c7_training_need,
        d1_biggest_concern, d2_support_needed, d3_training_preferences, d4_training_timing, d5_readiness_score, e_other_comments
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssiiiiiiiiiiiiisssssis",
        $mda, $dept, $role, $years, $uses_comp,
        $b1, $b2, $b3, $b4, $b5, $b6, $b7,
        $c1, $c2, $c3, $c4, $c5, $c6, $c7,
        $d1, $d2, $d3, $d4, $d5, $e_comments
    );

    if ($stmt->execute()) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $stmt->error]);
    }

    $stmt->close();
    $conn->close();
}
?>