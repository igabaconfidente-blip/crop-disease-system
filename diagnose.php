<?php
/**
 * Disease Diagnosis Page
 * diagnose.php
 */

require_once 'config.php';
require_once 'database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnose Disease - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🌾 Crop Disease Diagnosis & Advisory System</h1>
            <p>Smart Agricultural Solution for Disease Detection and Management</p>
        </header>

        <nav>
            <ul>
                <li><a href="diagnose.php" class="active">Diagnose Disease</a></li>
                <li><a href="browse.php">Browse Diseases</a></li>
                <li><a href="statistics.php">Statistics</a></li>
            </ul>
        </nav>

        <div class="main-content">
            <div class="card">
                <h2>Disease Diagnosis Tool</h2>
                <p style="color: #666; margin-bottom: 20px;">
                    Describe the symptoms you're observing in your crops, or upload an image for a more accurate diagnosis.
                </p>

                <form id="diagnosisForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="farmerName">Farmer Name (Optional)</label>
                        <input type="text" id="farmerName" name="farmer_name" placeholder="Enter your name">
                    </div>

                    <div class="form-group">
                        <label for="location">Location (Optional)</label>
                        <input type="text" id="location" name="location" placeholder="Enter your location (e.g., District, Village)">
                    </div>

                    <div class="form-group">
                        <label for="crop">Select Crop *</label>
                        <select id="crop" name="crop_id" required>
                            <option value="">-- Select a crop --</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="symptoms">Describe Symptoms *</label>
                        <textarea id="symptoms" name="symptoms" required placeholder="Describe what you observe in detail..."></textarea>
                    </div>

                    <!-- ⭐ New Image Upload Field ⭐ -->
                    <div class="form-group">
                        <label for="symptomImage">Upload Image (Optional)</label>
                        <input type="file" id="symptomImage" name="symptom_image[]" accept="image/*" multiple>
                        <p style="color: #666; font-size: 0.85em; margin-top: 6px;">
                            You can upload up to 3 images (JPG, PNG).  
                            Example: Leaf spots, fruit rot, stem damage, etc.
                        </p>
                    </div>

                    <button type="submit">🔍 Diagnose Disease</button>
                </form>

                <div id="diagnosisResults" class="results"></div>
            </div>

            <div class="card">
                <h2>💡 Tips for Better Diagnosis</h2>
                <div style="color: #666; line-height: 2;">
                    <p><strong>Be Specific:</strong> Provide detailed descriptions.</p>
                    <p><strong>Upload Images:</strong> Helps the system match symptoms better.</p>
                    <p><strong>Multiple Symptoms:</strong> Mention all symptoms.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>

    <script>
        window.addEventListener('DOMContentLoaded', function() {
            loadCrops();
        });

        // Load crops from API
        function loadCrops() {
            fetch('api.php?action=get_crops')
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        const cropSelect = document.getElementById('crop');
                        result.data.forEach(crop => {
                            cropSelect.add(new Option(crop.name, crop.id));
                        });
                    }
                });
        }

        // Diagnosis form submission
        document.getElementById('diagnosisForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const resultsDiv = document.getElementById('diagnosisResults');
            resultsDiv.innerHTML = '<div class="loading">🔍 Analyzing symptoms and images...</div>';

            const formData = new FormData(this);

            fetch('api.php?action=diagnose', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    let diseases = result.data;

                    if (diseases.length === 0) {
                        resultsDiv.innerHTML = `
                            <div class="alert alert-info mt-20">
                                <h3>No Exact Match Found</h3>
                                <p>Try uploading clear images or adding more symptoms.</p>
                            </div>
                        `;
                        return;
                    }

                    let html = `<div class="alert alert-success mt-20">
                        <h3>Diagnosis Results</h3>
                        <p>We found ${diseases.length} possible diseases.</p>
                    </div>`;

                    diseases.forEach((disease, index) => {
                        const confidence = disease.match_score > 5 ? 'High' 
                                        : disease.match_score > 3 ? 'Medium' : 'Low';

                        html += `
                            <div class="disease-card">
                                <h3>${index + 1}. ${disease.name}</h3>
                                <p><strong>Confidence:</strong> ${confidence}</p>

                                <h4>Symptoms</h4>
                                <p>${disease.symptoms}</p>

                                <h4>Causes</h4>
                                <p>${disease.causes}</p>

                                <h4>Treatment</h4>
                                <p>${disease.treatment}</p>
                            </div>
                        `;
                    });

                    resultsDiv.innerHTML = html;
                } else {
                    resultsDiv.innerHTML = `<div class="alert alert-error">${result.message}</div>`;
                }
            })
            .catch(() => {
                resultsDiv.innerHTML = `
                    <div class="alert alert-error mt-20">
                        <h3>Error</h3>
                        <p>Unable to diagnose now. Please try again.</p>
                    </div>
                `;
            });
        });
    </script>
</body>
</html>
