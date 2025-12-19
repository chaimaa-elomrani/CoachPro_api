<?php
require_once __DIR__ . './../config/db.php';

session_start();

function createProfile(PDO $pdo)
{
    try {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_SESSION['user_id'])) {
                header('Location: C:\laragon\www\CoachPro_api\backend\api\views\auth\login.php');
            }

            $userId = $_SESSION['user_id'];

            $phone = $_POST['phone'];
            $bio = $_POST['bio'];
            $experience = $_POST['experience'];
            $sports = $_POST['sport'] ?? [];
            $certifications = array_filter($_POST['certifications'] ?? [], 'strlen');
            $days = $_POST['days'] ?? [];
            $start = $_POST['start'];
            $end = $_POST['end'];


            if (
                empty($phone) || empty($bio) || empty($experience) ||
                empty($sports) || empty($availableDays) || empty($startTime) || empty($endTime)
            ) {
                return ['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis'];
            }

            // $validatePhone = 

            if ($start > $end) {
                return ['success' => false, 'message' => 'L\'heure de fin doit être après l\'heure de début'];
            }

                
        }

    }
}