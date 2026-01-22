<?php
/**
 * Database Setup and Management Functions
 * database.php
 */

require_once 'config.php';

/**
 * Initialize all database tables
 */
function initializeDatabase() {
    $conn = getConnection();
    
    // Create crops table
    $sql = "CREATE TABLE IF NOT EXISTS crops (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        scientific_name VARCHAR(150),
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql);

    // Create diseases table
    $sql = "CREATE TABLE IF NOT EXISTS diseases (
        id INT AUTO_INCREMENT PRIMARY KEY,
        crop_id INT,
        name VARCHAR(150) NOT NULL,
        symptoms TEXT,
        causes TEXT,
        treatment TEXT,
        prevention TEXT,
        severity ENUM('Low', 'Medium', 'High', 'Critical') DEFAULT 'Medium',
        image_url VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (crop_id) REFERENCES crops(id) ON DELETE CASCADE
    )";
    $conn->query($sql);

    // Create diagnoses table
    $sql = "CREATE TABLE IF NOT EXISTS diagnoses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        crop_id INT,
        disease_id INT,
        symptoms_reported TEXT,
        diagnosis_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        farmer_name VARCHAR(100),
        location VARCHAR(100),
        FOREIGN KEY (crop_id) REFERENCES crops(id) ON DELETE CASCADE,
        FOREIGN KEY (disease_id) REFERENCES diseases(id) ON DELETE SET NULL
    )";
    $conn->query($sql);

    // Insert sample data if tables are empty
    $result = $conn->query("SELECT COUNT(*) as count FROM crops");
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        insertSampleData();
    }
    
    $conn->close();
}

/**
 * Insert sample data for testing
 */
function insertSampleData() {
    $conn = getConnection();
    
    // Sample crops
    $crops = [
        ['Tomato', 'Solanum lycopersicum', 'A popular vegetable crop grown worldwide for fresh consumption and processing'],
        ['Potato', 'Solanum tuberosum', 'A starchy root vegetable that is a staple food in many countries'],
        ['Maize/Corn', 'Zea mays', 'A cereal grain widely cultivated for food, feed, and industrial products'],
        ['Rice', 'Oryza sativa', 'A staple food crop in many countries, especially in Asia'],
        ['Wheat', 'Triticum aestivum', 'A cereal grain used primarily for bread, flour, and pasta production'],
        ['Beans', 'Phaseolus vulgaris', 'A legume crop providing protein and nitrogen fixation,Includes varieties like kidney beans and green beans.']
    ];

    foreach ($crops as $crop) {
        $stmt = $conn->prepare("INSERT INTO crops (name, scientific_name, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $crop[0], $crop[1], $crop[2]);
        $stmt->execute();
    }

    // Sample diseases
    $diseases = [
        // Tomato diseases
        [1, 'Early Blight', 
         'Dark brown spots with concentric rings on older leaves, yellowing and leaf drop, can affect stems and fruits', 
         'Caused by fungus Alternaria solani, favored by warm humid conditions, spreads through water splash', 
         'Apply fungicides containing chlorothalonil or copper-based products. Remove infected leaves immediately. Ensure proper plant spacing for air circulation. Water at base of plants.',
         'Practice crop rotation (3-4 years), use disease-resistant varieties, avoid overhead watering, apply mulch to prevent soil splash, remove plant debris',
         'Medium'],
        
        [1, 'Late Blight', 
         'Water-soaked spots on leaves turning brown, white mold on undersides, rapid plant death, fruit rot with greasy appearance',
         'Caused by oomycete Phytophthora infestans, spreads rapidly in cool wet conditions, same pathogen affects potatoes',
         'Apply fungicides immediately (mancozeb, chlorothalonil, copper). Remove and destroy infected plants. Improve field drainage. Avoid working with wet plants.',
         'Use certified disease-free seeds, avoid planting near potatoes, plant resistant varieties, ensure proper spacing, harvest before disease appears',
         'Critical'],
        
        [1, 'Bacterial Spot',
         'Small dark spots on leaves with yellow halos, leaf drop, fruit spots that are raised and corky',
         'Caused by Xanthomonas bacteria, spread by rain splash and contaminated tools, thrives in warm wet weather',
         'Apply copper-based bactericides. Remove infected plants. Disinfect tools. Use drip irrigation instead of overhead watering.',
         'Use pathogen-free seeds, practice crop rotation, avoid working in wet fields, sanitize equipment, use resistant varieties',
         'High'],
        
        // Potato diseases
        [2, 'Potato Late Blight', 
         'Dark lesions on leaves and stems, white fungal growth underneath, rapid browning, tuber rot with reddish-brown discoloration',
         'Caused by Phytophthora infestans, same pathogen as tomato late blight, spreads quickly in cool moist conditions',
         'Apply systemic fungicides (metalaxyl, mancozeb), remove infected plants immediately, avoid planting infected tubers, hill soil properly',
         'Use certified seed potatoes, hill soil around plants to protect tubers, harvest in dry weather, cure tubers before storage',
         'High'],
        
        [2, 'Common Scab',
         'Rough corky lesions on tuber surface, shallow or deep pits, reduced marketability but edible',
         'Caused by Streptomyces bacteria in soil, favored by dry conditions and high pH, remains in soil for years',
         'No cure after infection. Focus on prevention. Maintain soil moisture during tuber formation. Lower soil pH if possible.',
         'Use resistant varieties, maintain soil pH 5.0-5.2, ensure adequate irrigation during tuber formation, avoid fresh manure',
         'Low'],
        
        // Maize diseases
        [3, 'Corn Leaf Blight', 
         'Long grayish-green to tan cigar-shaped lesions on leaves, reduced photosynthesis, premature death of leaves',
         'Caused by fungus Exserohilum turcicum, favored by moderate temperatures (65-80°F) and high humidity',
         'Apply foliar fungicides (azoxystrobin, propiconazole), plant resistant hybrids, remove and destroy crop residue',
         'Practice crop rotation, use resistant hybrids, till under residue, balanced fertilization, avoid dense planting',
         'Medium'],
        
        [3, 'Gray Leaf Spot',
         'Rectangular gray to tan lesions between leaf veins, premature leaf death, reduced grain fill',
         'Caused by fungus Cercospora zeae-maydis, thrives in warm humid conditions, spreads through wind and water',
         'Apply fungicides at early disease stages, use resistant hybrids, improve air circulation through proper spacing',
         'Plant resistant hybrids, rotate with non-host crops, till crop residue, avoid continuous corn planting',
         'High'],
        
        // Rice diseases
        [4, 'Rice Blast', 
         'Diamond-shaped lesions with gray centers and brown margins on leaves, neck rot causing lodging, panicle infection',
         'Caused by fungus Magnaporthe oryzae, spreads by wind and water splash, favored by high nitrogen and moisture',
         'Apply tricyclazole or azoxystrobin fungicides, drain fields temporarily to reduce humidity, remove infected plants',
         'Use resistant varieties, avoid excessive nitrogen fertilizer, proper water management (alternate wetting and drying), silicon application',
         'High'],
        
        [4, 'Bacterial Leaf Blight',
         'Water-soaked to yellowish stripes on leaf blades, may turn white then brown, systemic wilting in severe cases',
         'Caused by Xanthomonas oryzae bacteria, enters through wounds or natural openings, spreads in flooded fields',
         'Apply copper-based bactericides, remove infected plants, drain and dry fields temporarily, use clean seed',
         'Plant resistant varieties, use pathogen-free seeds, avoid mechanical damage, manage water depth, balanced fertilization',
         'Medium'],
        
        // Wheat diseases
        [5, 'Wheat Rust (Stem Rust)',
         'Reddish-brown pustules on stems and leaves, black spores in later stages, weakened stems prone to lodging',
         'Caused by fungus Puccinia graminis, spreads by wind-borne spores, can devastate crops quickly',
         'Apply triazole fungicides early, plant resistant varieties, destroy volunteer wheat and alternate hosts',
         'Use rust-resistant varieties, monitor fields regularly, plant early-maturing varieties, destroy crop residue',
         'Critical'],
        
        [5, 'Powdery Mildew',
         'White powdery growth on leaves and stems, yellowing and premature death of leaves, reduced grain quality',
         'Caused by fungus Blumeria graminis, favored by cool humid conditions, can occur in dry climates',
         'Apply sulfur or triazole fungicides, improve air circulation, remove infected plant parts',
         'Plant resistant varieties, avoid excessive nitrogen, ensure proper plant spacing, crop rotation',
         'Medium']
    ];

    foreach ($diseases as $disease) {
        $stmt = $conn->prepare("INSERT INTO diseases (crop_id, name, symptoms, causes, treatment, prevention, severity) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $disease[0], $disease[1], $disease[2], $disease[3], $disease[4], $disease[5], $disease[6]);
        $stmt->execute();
    }
    
    $conn->close();
}

// Run initialization
initializeDatabase();
?>