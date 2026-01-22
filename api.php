<?php
/**
 * API Endpoint Handler
 * api.php
 * Handles all AJAX requests from frontend
 */

require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');

// Get action from request
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Handle different actions
switch ($action) {
    case 'get_crops':
        $crops = getAllCrops();
        echo json_encode([
            'success' => true,
            'data' => $crops
        ]);
        break;
        
    case 'get_diseases':
        if (isset($_GET['crop_id'])) {
            $crop_id = intval($_GET['crop_id']);
            $diseases = getDiseasesByCrop($crop_id);
            echo json_encode([
                'success' => true,
                'data' => $diseases
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Crop ID is required'
            ]);
        }
        break;
        
    case 'diagnose':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $crop_id = isset($_POST['crop_id']) ? intval($_POST['crop_id']) : 0;
            $symptoms = isset($_POST['symptoms']) ? cleanInput($_POST['symptoms']) : '';
            $farmer_name = isset($_POST['farmer_name']) ? cleanInput($_POST['farmer_name']) : 'Anonymous';
            $location = isset($_POST['location']) ? cleanInput($_POST['location']) : 'Not specified';
            
            if ($crop_id && $symptoms) {
                $results = diagnoseDiseases($crop_id, $symptoms, $farmer_name, $location);
                echo json_encode([
                    'success' => true,
                    'data' => $results
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Crop ID and symptoms are required'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'POST method required'
            ]);
        }
        break;
        
    case 'get_statistics':
        $stats = getStatistics();
        echo json_encode([
            'success' => true,
            'data' => $stats
        ]);
        break;
        
    case 'search':
        if (isset($_GET['keyword'])) {
            $keyword = cleanInput($_GET['keyword']);
            $results = searchDiseases($keyword);
            echo json_encode([
                'success' => true,
                'data' => $results
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Search keyword is required'
            ]);
        }
        break;
        
    case 'get_disease':
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $disease = getDiseaseById($id);
            if ($disease) {
                echo json_encode([
                    'success' => true,
                    'data' => $disease
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Disease not found'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Disease ID is required'
            ]);
        }
        break;
        
    case 'add_crop':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = cleanInput($_POST['name']);
            $scientific_name = cleanInput($_POST['scientific_name']);
            $description = cleanInput($_POST['description']);
            
            if ($name) {
                $success = addCrop($name, $scientific_name, $description);
                echo json_encode([
                    'success' => $success,
                    'message' => $success ? 'Crop added successfully' : 'Failed to add crop'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Crop name is required'
                ]);
            }
        }
        break;
        
    case 'add_disease':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $crop_id = intval($_POST['crop_id']);
            $name = cleanInput($_POST['name']);
            $symptoms = cleanInput($_POST['symptoms']);
            $causes = cleanInput($_POST['causes']);
            $treatment = cleanInput($_POST['treatment']);
            $prevention = cleanInput($_POST['prevention']);
            $severity = cleanInput($_POST['severity']);
            
            if ($crop_id && $name && $symptoms) {
                $success = addDisease($crop_id, $name, $symptoms, $causes, $treatment, $prevention, $severity);
                echo json_encode([
                    'success' => $success,
                    'message' => $success ? 'Disease added successfully' : 'Failed to add disease'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Required fields are missing'
                ]);
            }
        }
        break;
        
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Invalid action'
        ]);
        break;
}
?>