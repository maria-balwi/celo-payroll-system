<?php
    header("Content-Type: application/json");
    include '../../init.php';
    session_start();

    if (!isset($_SESSION['id'])) {
        http_response_code(401);
        echo json_encode(['error' => 2, 'em' => 'Unauthorized']);
        exit;
    }

    $conn = $database->dbConnect();
    $uploadDir = __DIR__ . '/../../assets/images/notifications/';
    $webPath   = '../assets/images/notifications/';
    $error = ['error' => 2, 'em' => 'Invalid action'];

    // DELETE A STORED PHOTO SAFELY (basename() blocks ../ tricks)
    function removeStoredPhoto($uploadDir, $storedPath) {
        $name = basename((string)$storedPath);
        if ($name === '' || $name === '.' || $name === '..') return;
        $full = $uploadDir . $name;
        if (is_file($full)) unlink($full);
    }

    try {
        $action = $_POST['action'] ?? '';

        if ($action == "add") {
            $title = trim($_POST['notificationName'] ?? '');
            $empID = $_SESSION['id'];

            if ($title === '' || mb_strlen($title) > 150) {
                throw new Exception("Invalid title.");
            }
            if (!isset($_FILES['notificationPhoto'])) {
                throw new Exception("No file uploaded.");
            }

            $newFileName = $employees->saveNotificationImage($_FILES['notificationPhoto'], $uploadDir);
            $photoPath = $webPath . $newFileName;

            try {
                $lastID = $employees->addNotification($conn, $title, $photoPath, $empID);
            } catch (Exception $e) {
                removeStoredPhoto($uploadDir, $newFileName); // NO ORPHAN FILE IF DB FAILS
                throw $e;
            }

            $error = ['error' => 0, 'id' => $lastID, 'em' => "Memo Added Successfully"];
            $employees->auditTrailMemo($conn, $empID, "Admin - Memo Module", "Added New Notification", $lastID);
        }
        else if ($action == "update") {
            $updateTitle    = trim($_POST['updateTitle'] ?? '');
            $notificationID = (int)($_POST['updateNotificationID'] ?? 0);
            $isUploadPhoto  = (int)($_POST['isUploadPhoto'] ?? 0);

            if ($updateTitle === '' || mb_strlen($updateTitle) > 150 || $notificationID <= 0) {
                throw new Exception("Invalid input.");
            }

            $old = mysqli_fetch_array(mysqli_query($conn, $employees->getNotificationInfo($notificationID)));
            if (!$old) throw new Exception("Notification not found.");
            $oldPhotoPath = $old['photo_path']; // adjust to your column name

            if ($isUploadPhoto == 0) {
                // TITLE ONLY, KEEP THE EXISTING PHOTO
                $photoPath = $oldPhotoPath;
            } else {
                if (!isset($_FILES['uploadPhoto'])) throw new Exception("No file uploaded.");
                $newFileName = $employees->saveNotificationImage($_FILES['uploadPhoto'], $uploadDir);
                $photoPath = $webPath . $newFileName;
            }

            mysqli_query($conn, $employees->updateNotification($notificationID, $updateTitle, $photoPath));

            // REMOVE OLD PHOTO ONLY AFTER THE DB UPDATE SUCCEEDED
            if ($isUploadPhoto == 1) {
                removeStoredPhoto($uploadDir, $oldPhotoPath);
            }

            $error = ['error' => 0, 'id' => $notificationID, 'em' => "Memo Updated Successfully"];
            $employees->auditTrailMemo($conn, $_SESSION['id'], "Admin - Memo Module", "Updated Notification", $notificationID);
        }
        else if ($action == "delete") {
            $notificationID = (int)($_POST['id_notification'] ?? 0);
            if ($notificationID <= 0) throw new Exception("Invalid ID.");

            $row = mysqli_fetch_array(mysqli_query($conn, $employees->getNotificationInfo($notificationID)));
            if (!$row) throw new Exception("Notification not found.");

            mysqli_query($conn, $employees->deleteNotification($notificationID));
            removeStoredPhoto($uploadDir, $row['photo_path']);

            $employees->auditTrailMemo($conn, $_SESSION['id'], "Admin - Memo Module", "Deleted Notification", $notificationID);
            $error = ['error' => 0, 'id' => $notificationID, 'em' => "Memo Deleted Successfully"];
        }
    } catch (Exception $e) {
        error_log("notificationAction: " . $e->getMessage());
        $error = ['error' => 2, 'em' => $e->getMessage()];
    }

    echo json_encode($error);
    exit();
?>