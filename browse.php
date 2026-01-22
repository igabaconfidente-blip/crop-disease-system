<?php
/**
 * Browse Diseases Page
 * browse.php
 */

require_once 'config.php';
require_once 'database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Diseases - <?php echo SITE_NAME; ?></title>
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
                <li><a href="index.php">Home</a></li>
                <li><a href="diagnose.php">Diagnose Disease</a></li>
                <li><a href="browse.php" class="active">Browse Diseases</a></li>
                <li><a href="statistics.php">Statistics</a></li>
            </ul>
        </nav>

        <div class="card full-width">
            <h2>Browse Disease Database</h2>
            
            <div class="tabs">
                <button class="tab active" onclick="switchTab('by-crop')">By Crop</button>
                <button class="tab" onclick="switchTab('search')">Search</button>
            </div>

            <div id="byCropTab" class="tab-content active">
                <div class="form-group">
                    <label for="browseCrop">Select Crop to View Diseases</label>
                    <select id="browseCrop">
                        <option value="">-- Select a crop --</option>
                    </select>
                </div>
                <div id="browseResults"></div>
            </div>

            <div id="searchTab" class="tab-content">
                <div class="form-group">
                    <label for="searchKeyword">Search for diseases, symptoms, or crops</label>
                    <input type="text" id="searchKeyword" placeholder="Enter keywords (e.g., 'blight', 'spots', 'tomato')">
                </div>
                <button onclick="searchDiseases()">🔍 Search</button>
                <div id="searchResults" class="mt-20"></div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Load crops on page load
        window.addEventListener('DOMContentLoaded', function() {
            loadCrops();
        });

        function loadCrops() {
            fetch('api.php?action=get_crops')
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        const cropSelect = document.getElementById('browseCrop');
                        result.data.forEach(crop => {
                            const option = new Option(crop.name, crop.id);
                            cropSelect.add(option);
                        });
                    }
                });
        }

        // Browse diseases by crop
        document.getElementById('browseCrop').addEventListener('change', function() {
            const cropId = this.value;
            const resultsDiv = document.getElementById('browseResults');
            
            if (!cropId) {
                resultsDiv.innerHTML = '';
                return;
            }
            
            resultsDiv.innerHTML = '<div class="loading">Loading diseases...</div>';
            
            fetch(`api.php?action=get_diseases&crop_id=${cropId}`)
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        const diseases = result.data;
                        
                        if (diseases.length === 0) {
                            resultsDiv.innerHTML = '<div class="no-results">No diseases found for this crop in our database.</div>';
                            return;
                        }
                        
                        let html = `<h3 style="color: #667eea; margin: 20px 0;">Found ${diseases.length} disease(s)</h3>`;
                        
                        diseases.forEach(disease => {
                            html += `
                                <div class="disease-card">
                                    <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap;">
                                        <h3>${disease.name}</h3>
                                        <span class="severity ${disease.severity}">${disease.severity} Severity</span>
                                    </div>
                                    
                                    <div class="info-section">
                                        <h4>📋 Symptoms</h4>
                                        <p>${disease.symptoms}</p>
                                    </div>
                                    
                                    <div class="info-section">
                                        <h4>🔍 Causes</h4>
                                        <p>${disease.causes}</p>
                                    </div>
                                    
                                    <div class="info-section">
                                        <h4>💊 Treatment</h4>
                                        <p>${disease.treatment}</p>
                                    </div>
                                    
                                    <div class="info-section">
                                        <h4>🛡️ Prevention</h4>
                                        <p>${disease.prevention}</p>
                                    </div>
                                </div>
                            `;
                        });
                        
                        resultsDiv.innerHTML = html;
                    }
                });
        });

        // Search diseases
        function searchDiseases() {
            const keyword = document.getElementById('searchKeyword').value.trim();
            const resultsDiv = document.getElementById('searchResults');
            
            if (!keyword) {
                resultsDiv.innerHTML = '<div class="alert alert-info">Please enter a search keyword</div>';
                return;
            }
            
            resultsDiv.innerHTML = '<div class="loading">Searching...</div>';
            
            fetch(`api.php?action=search&keyword=${encodeURIComponent(keyword)}`)
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        const diseases = result.data;
                        
                        if (diseases.length === 0) {
                            resultsDiv.innerHTML = '<div class="no-results">No results found for "' + keyword + '"</div>';
                            return;
                        }
                        
                        let html = `<h3 style="color: #667eea; margin-bottom: 20px;">Found ${diseases.length} result(s) for "${keyword}"</h3>`;
                        
                        diseases.forEach(disease => {
                            html += `
                                <div class="disease-card">
                                    <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap;">
                                        <div>
                                            <h3>${disease.name}</h3>
                                            <p style="color: #888; font-size: 0.9em; margin-top: 5px;">Crop: ${disease.crop_name}</p>
                                        </div>
                                        <span class="severity ${disease.severity}">${disease.severity} Severity</span>
                                    </div>
                                    
                                    <div class="info-section">
                                        <h4>📋 Symptoms</h4>
                                        <p>${disease.symptoms}</p>
                                    </div>
                                    
                                    <div class="info-section">
                                        <h4>🔍 Causes</h4>
                                        <p>${disease.causes}</p>
                                    </div>
                                    
                                    <div class="info-section">
                                        <h4>💊 Treatment</h4>
                                        <p>${disease.treatment}</p>
                                    </div>
                                    
                                    <div class="info-section">
                                        <h4>🛡️ Prevention</h4>
                                        <p>${disease.prevention}</p>
                                    </div>
                                </div>
                            `;
                        });
                        
                        resultsDiv.innerHTML = html;
                    }
                });
        }

        // Allow search on Enter key
        document.getElementById('searchKeyword').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchDiseases();
            }
        });

        // Tab switching function
        function switchTab(tabName) {
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            
            event.target.classList.add('active');
            
            if (tabName === 'by-crop') {
                document.getElementById('byCropTab').classList.add('active');
            } else if (tabName === 'search') {
                document.getElementById('searchTab').classList.add('active');
            }
        }
    </script>
</body>
</html>