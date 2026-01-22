<?php
/**
 * Statistics Dashboard Page
 * statistics.php
 */

require_once 'config.php';
require_once 'database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistics - <?php echo SITE_NAME; ?></title>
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
                <li><a href="browse.php">Browse Diseases</a></li>
                <li><a href="statistics.php" class="active">Statistics</a></li>
            </ul>
        </nav>

        <div class="card full-width">
            <h2>System Statistics & Analytics</h2>
            
            <div id="statsOverview" class="stats-grid">
                <div class="loading">Loading statistics...</div>
            </div>
        </div>

        <div class="main-content">
            <div class="card">
                <h2>Most Common Diseases</h2>
                <p style="color: #666; margin-bottom: 20px;">Diseases most frequently diagnosed by the system</p>
                <div id="commonDiseases" class="loading">Loading...</div>
            </div>

            <div class="card">
                <h2>Recent Diagnoses</h2>
                <p style="color: #666; margin-bottom: 20px;">Latest disease diagnoses submitted to the system</p>
                <div id="recentDiagnoses" class="loading">Loading...</div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Load statistics on page load
        window.addEventListener('DOMContentLoaded', function() {
            loadStatistics();
        });

        function loadStatistics() {
            fetch('api.php?action=get_statistics')
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        const stats = result.data;
                        
                        // Display overview statistics
                        document.getElementById('statsOverview').innerHTML = `
                            <div class="stat-card">
                                <h3>${stats.total_diagnoses}</h3>
                                <p>Total Diagnoses</p>
                            </div>
                            <div class="stat-card">
                                <h3>${stats.total_crops}</h3>
                                <p>Crops Tracked</p>
                            </div>
                            <div class="stat-card">
                                <h3>${stats.total_diseases}</h3>
                                <p>Diseases in Database</p>
                            </div>
                        `;
                        
                        // Display common diseases
                        const commonDiv = document.getElementById('commonDiseases');
                        if (stats.common_diseases.length > 0) {
                            let html = '';
                            stats.common_diseases.forEach((disease, index) => {
                                const percentage = stats.total_diagnoses > 0 
                                    ? ((disease.count / stats.total_diagnoses) * 100).toFixed(1)
                                    : 0;
                                
                                html += `
                                    <div class="disease-card">
                                        <div style="display: flex; justify-content: space-between; align-items: center;">
                                            <div>
                                                <h3>${index + 1}. ${disease.name}</h3>
                                                <p style="color: #666; margin-top: 5px;">Diagnosed ${disease.count} times (${percentage}%)</p>
                                            </div>
                                            <div style="font-size: 2em;">📊</div>
                                        </div>
                                        <div style="background: #e0e0e0; height: 10px; border-radius: 5px; margin-top: 10px; overflow: hidden;">
                                            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 100%; width: ${percentage}%;"></div>
                                        </div>
                                    </div>
                                `;
                            });
                            commonDiv.innerHTML = html;
                        } else {
                            commonDiv.innerHTML = '<div class="no-results">No diagnosis data available yet</div>';
                        }
                        
                        // Display recent diagnoses
                        const recentDiv = document.getElementById('recentDiagnoses');
                        if (stats.recent_diagnoses.length > 0) {
                            let html = '<div style="overflow-x: auto;"><table><thead><tr><th>Date</th><th>Disease</th><th>Crop</th><th>Farmer</th><th>Location</th></tr></thead><tbody>';
                            stats.recent_diagnoses.forEach(diagnosis => {
                                const date = new Date(diagnosis.diagnosis_date);
                                const formattedDate = date.toLocaleDateString('en-US', { 
                                    month: 'short', 
                                    day: 'numeric', 
                                    year: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit'
                                });
                                
                                html += `
                                    <tr>
                                        <td>${formattedDate}</td>
                                        <td><strong>${diagnosis.disease_name}</strong></td>
                                        <td>${diagnosis.crop_name}</td>
                                        <td>${diagnosis.farmer_name}</td>
                                        <td>${diagnosis.location}</td>
                                    </tr>
                                `;
                            });
                            html += '</tbody></table></div>';
                            recentDiv.innerHTML = html;
                        } else {
                            recentDiv.innerHTML = '<div class="no-results">No recent diagnoses available</div>';
                        }
                    } else {
                        document.getElementById('statsOverview').innerHTML = '<div class="alert alert-error">Failed to load statistics</div>';
                    }
                })
                .catch(error => {
                    document.getElementById('statsOverview').innerHTML = '<div class="alert alert-error">Error loading statistics</div>';
                });
        }
    </script>
</body>
</html>