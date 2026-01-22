<?php
/**
 * Core Application Functions
 * functions.php
 */

require_once 'config.php';

/**
 * Get all crops from database
 */
function getAllCrops() {
    $conn = getConnection();
    $result = $conn->query("SELECT * FROM crops ORDER BY name");
    
    $crops = [];
    while ($row = $result->fetch_assoc()) {
        $crops[] = $row;
    }
    
    $conn->close();
    return $crops;
}

/**
 * Get diseases for a specific crop
 */
function getDiseasesByCrop($crop_id) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT * FROM diseases WHERE crop_id = ? ORDER BY name");
    $stmt->bind_param("i", $crop_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $diseases = [];
    while ($row = $result->fetch_assoc()) {
        $diseases[] = $row;
    }
    
    $conn->close();
    return $diseases;
}

/**
 * Diagnose disease based on symptoms
 */
function diagnoseDiseases($crop_id, $symptoms, $farmer_name = 'Anonymous', $location = 'Not specified') {
    $conn = getConnection();
    $symptoms_lower = strtolower($symptoms);
    
    // Get all diseases for the crop
    $stmt = $conn->prepare("SELECT * FROM diseases WHERE crop_id = ?");
    $stmt->bind_param("i", $crop_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $matches = [];
    
    while ($row = $result->fetch_assoc()) {
        $symptom_keywords = strtolower($row['symptoms']);
        $name_keywords = strtolower($row['name']);
        $score = 0;
        
        // Split symptoms into words
        $keywords = preg_split('/[\s,]+/', $symptoms_lower);
        
        foreach ($keywords as $keyword) {
            // Skip short words
            if (strlen($keyword) > 3) {
                // Check in symptoms
                if (strpos($symptom_keywords, $keyword) !== false) {
                    $score += 2;
                }
                // Check in disease name
                if (strpos($name_keywords, $keyword) !== false) {
                    $score += 3;
                }
            }
        }
        
        if ($score > 0) {
            $row['match_score'] = $score;
            $matches[] = $row;
        }
    }
    
    // Sort by match score (highest first)
    usort($matches, function($a, $b) {
        return $b['match_score'] - $a['match_score'];
    });
    
    // Save diagnosis if we have matches
    if (!empty($matches)) {
        $disease_id = $matches[0]['id'];
        $stmt = $conn->prepare("INSERT INTO diagnoses (crop_id, disease_id, symptoms_reported, farmer_name, location) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $crop_id, $disease_id, $symptoms, $farmer_name, $location);
        $stmt->execute();
    }
    
    $conn->close();
    return $matches;
}

/**
 * Get system statistics
 */
function getStatistics() {
    $conn = getConnection();
    $stats = [];
    
    // Total diagnoses
    $result = $conn->query("SELECT COUNT(*) as count FROM diagnoses");
    $stats['total_diagnoses'] = $result->fetch_assoc()['count'];
    
    // Total crops
    $result = $conn->query("SELECT COUNT(*) as count FROM crops");
    $stats['total_crops'] = $result->fetch_assoc()['count'];
    
    // Total diseases
    $result = $conn->query("SELECT COUNT(*) as count FROM diseases");
    $stats['total_diseases'] = $result->fetch_assoc()['count'];
    
    // Most common diseases
    $result = $conn->query("SELECT d.name, COUNT(*) as count 
                           FROM diagnoses diag 
                           JOIN diseases d ON diag.disease_id = d.id 
                           GROUP BY d.id 
                           ORDER BY count DESC 
                           LIMIT 5");
    $stats['common_diseases'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['common_diseases'][] = $row;
    }
    
    // Recent diagnoses
    $result = $conn->query("SELECT d.diagnosis_date, dis.name as disease_name, c.name as crop_name, d.farmer_name, d.location
                           FROM diagnoses d
                           JOIN diseases dis ON d.disease_id = dis.id
                           JOIN crops c ON d.crop_id = c.id
                           ORDER BY d.diagnosis_date DESC
                           LIMIT 10");
    $stats['recent_diagnoses'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['recent_diagnoses'][] = $row;
    }
    
    $conn->close();
    return $stats;
}

/**
 * Add new crop
 */
function addCrop($name, $scientific_name, $description) {
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO crops (name, scientific_name, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $scientific_name, $description);
    $success = $stmt->execute();
    $conn->close();
    return $success;
}

/**
 * Add new disease
 */
function addDisease($crop_id, $name, $symptoms, $causes, $treatment, $prevention, $severity) {
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO diseases (crop_id, name, symptoms, causes, treatment, prevention, severity) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $crop_id, $name, $symptoms, $causes, $treatment, $prevention, $severity);
    $success = $stmt->execute();
    $conn->close();
    return $success;
}

/**
 * Get disease by ID
 */
function getDiseaseById($disease_id) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT d.*, c.name as crop_name FROM diseases d JOIN crops c ON d.crop_id = c.id WHERE d.id = ?");
    $stmt->bind_param("i", $disease_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $disease = $result->fetch_assoc();
    $conn->close();
    return $disease;
}

/**
 * Search diseases by keyword
 */
function searchDiseases($keyword) {
    $conn = getConnection();
    $search = "%$keyword%";
    $stmt = $conn->prepare("SELECT d.*, c.name as crop_name 
                           FROM diseases d 
                           JOIN crops c ON d.crop_id = c.id 
                           WHERE d.name LIKE ? OR d.symptoms LIKE ? OR c.name LIKE ?
                           ORDER BY d.name");
    $stmt->bind_param("sss", $search, $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $diseases = [];
    while ($row = $result->fetch_assoc()) {
        $diseases[] = $row;
    }
    
    $conn->close();
    return $diseases;
}

/**
 * Format date for display
 */
function formatDate($datetime) {
    return date('M d, Y h:i A', strtotime($datetime));
}

/**
 * Sanitize input
 */
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>