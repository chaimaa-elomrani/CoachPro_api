<?php
require_once  'C:\laragon\www\CoachPro_api\backend\api\config\db.php';


function showAll(PDO $pdo)
{
    try {
         $sql = $pdo->prepare('
            SELECT DISTINCT 
                u.id, 
                u.name,
                u.email, 
                p.phone, 
                p.photo, 
                p.bio, 
                p.experience
            FROM users u
            JOIN coachProfile p ON u.id = p.user_id
            WHERE u.role = "coach"
            ORDER BY u.name ASC
        ');

        $sql->execute();

        $coaches = $sql->fetchAll(PDO::FETCH_ASSOC);

        foreach ($coaches as &$coach) {

            $stmt = $pdo->prepare('SELECT s.sname from  sports s 
            join coach_sports cs on s.id = cs.sport_id 
            WHERE cs.coach_id= :coach_id');

            $stmt->execute([
                ':coach_id' => $coach['id']
            ]);
            $coach['sports'] = $stmt->fetchAll(PDO::FETCH_ASSOC);


            $stmt = $pdo->prepare("SELECT c.name FROM certifications c 
            join coach_certifications cc on c.id = cc.certification_id
          WHERE cc.coach_id = :coachId");
            $stmt->execute([
                ':coachId' => $coach['id']
            ]);

            $coach['certifications'] = $stmt->fetchAll(PDO::FETCH_ASSOC);


            $stmt = $pdo->prepare("
                SELECT AVG(r.rating) as avg_rating, COUNT(r.id) as total_reviews 
                FROM reviews r 
                JOIN bookings b ON r.booking_id = b.id  
                WHERE b.coach_id = :coach_id
            ");        

            $stmt->execute([':coach_id' => $coach['id']]);
            $rating = $stmt->fetch(PDO::FETCH_ASSOC);
            $coach['avg_rating'] = $rating['avg_rating'] ? round($rating['avg_rating'], 1) : null;
            $coach['total_reviews'] = $rating['total_reviews'];

        }
        unset($coach);
        return [
            'success' => true,
            'coaches' => $coaches
        ];
       
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Error: ' . $e->getMessage(),
            'coaches' => []
        ];  
    }
    
    
}

$result = showAll($pdo);