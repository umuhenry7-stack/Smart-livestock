<?php
// API endpoint - Hano nta session validation, GUSA GET request
if(isset($_GET['api_get_animal'])){
    header('Content-Type: application/json');
    
    // Connect to database
    $conn = new mysqli("localhost","root","","livestock");
    if ($conn->connect_error) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit();
    }
    
    $tagId = trim($_GET['api_get_animal'] ?? '');
    
    if(empty($tagId)){
        echo json_encode([
            'success' => false, 
            'message' => 'Tag ID is required'
        ]);
        $conn->close();
        exit();
    }
    
    // Check if animal exists
    $stmt = $conn->prepare("SELECT * FROM Animals WHERE tagId = ?");
    $stmt->bind_param("s", $tagId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0){
        $animal = $result->fetch_assoc();
        
        // Get health records for this animal
        $healthStmt = $conn->prepare("SELECT * FROM health_records WHERE tagId = ? ORDER BY startDate DESC");
        $healthStmt->bind_param("s", $tagId);
        $healthStmt->execute();
        $healthResult = $healthStmt->get_result();
        
        $health_Records = [];
        while($record = $healthResult->fetch_assoc()){
            $health_Records[] = $record;
        }
        
        // Return success response with animal data
        echo json_encode([
            'success' => true,
            'exists' => true,
            'data' => [
                'animal' => [
                    'tagId' => $animal['tagId'],
                    'name' => $animal['name'],
                    'type' => $animal['animalType'],
                    'sex' => $animal['sex'],
                    'breed' => $animal['breed'],
                    'birthdate' => $animal['birthdate'],
                    'ownerContact' => $animal['ownerContact']
                ],
                'health_records' => $healthRecords,
                'total_health_records' => count($health_Records)
            ],
            'message' => 'Animal found successfully'
        ]);
        
        $healthStmt->close();
    } else {
        // Tag not found
        echo json_encode([
            'success' => false,
            'exists' => false,
            'data' => null,
            'message' => 'Tag ID "' . $tagId . '" not found in database'
        ]);
    }
    
    $stmt->close();
    $conn->close();
    exit();
}

// Rest of your original code continues here...
// (session_start, login check, etc.)
?>