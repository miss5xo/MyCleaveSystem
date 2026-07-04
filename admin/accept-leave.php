<?php
require_once "../connection.php";

if (isset($_GET["id"])) {
    $leave_id = $_GET["id"];

    // Update leave status to 'Accepted'
    $update_sql = "UPDATE emp_leave SET status = 'Accepted' WHERE id = '$leave_id'";
    $update_result = mysqli_query($conn, $update_sql);

    if ($update_result) {
        // Fetch details of the specific leave request
        $select_sql = "SELECT * FROM emp_leave WHERE id = '$leave_id'";
        $select_result = mysqli_query($conn, $select_sql);

        if (!$select_result) {
            die("Query failed: " . mysqli_error($conn));
        }

        $leave_data = mysqli_fetch_assoc($select_result);

        if ($leave_data) {
            $email = $leave_data['email'];
            $start_date = $leave_data['start_date'];
            $last_date = $leave_data['last_date'];
            $reason = $leave_data['reason'];
            $status = $leave_data['status'];

            // Fetch employee details using email
            $employee_sql = "SELECT * FROM employee WHERE email = '$email'";
            $employee_result = mysqli_query($conn, $employee_sql);

            if (!$employee_result) {
                die("Query failed: " . mysqli_error($conn));
            }

            $employee_data = mysqli_fetch_assoc($employee_result);

            if ($employee_data) {
                $employee_id = $employee_data['id'];
                $employee_name = $employee_data['name'];

                // Insert into leave_history
                $history_sql = "INSERT INTO leave_history (leave_id, employee_id, employee_name, leave_type, leave_start, leave_end, leave_status) 
                                VALUES ('$leave_id', '$employee_id', '$employee_name', '$reason', '$start_date', '$last_date', '$status')";
                $history_result = mysqli_query($conn, $history_sql);

                if ($history_result) {
                    header("Location: leave-history.php?accept-successfully");
                    exit();
                } else {
                    die("Error inserting into leave history: " . mysqli_error($conn));
                }
            } else {
                echo "Employee not found.";
            }
        } else {
            echo "Leave request not found.";
        }
    } else {
        die("Error updating leave status: " . mysqli_error($conn));
    }
} else {
    echo "Invalid request.";
}
?>