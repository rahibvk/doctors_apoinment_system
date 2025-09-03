<?php
include 'config.php';
$admin = new Admin();

if(!isset($_SESSION['u_id'])) {
    exit('Unauthorized');
}

if(!isset($_GET['appointment_id'])) {
    exit('Invalid request');
}

$appointment_id = $_GET['appointment_id'];
$prescription = $admin->ret("SELECT * FROM prescriptions WHERE appointment_id = '$appointment_id'");
$prescription_data = $prescription->fetch(PDO::FETCH_ASSOC);

if(!$prescription_data) {
    echo '<div class="alert alert-info">No prescription available yet.</div>';
    exit;
}
?>

<div class="prescription-details">
    <div class="prescription-header mb-4">
        <h6>Prescription Date: <?=date('d M Y', strtotime($prescription_data['prescribed_date']))?></h6>
    </div>
    
    <div class="prescription-content">
        <h6>Diagnosis</h6>
        <p class="mb-4"><?=$prescription_data['diagnosis']?></p>
        
        <h6>Medications</h6>
        <div class="medication-list">
            <?php
            $medications = json_decode($prescription_data['medications'], true);
            foreach($medications as $med):
            ?>
            <div class="medication-item">
                <div class="med-name"><?=$med['name']?></div>
                <div class="med-dosage"><?=$med['dosage']?></div>
                <div class="med-duration"><?=$med['duration']?></div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <h6 class="mt-4">Instructions</h6>
        <p><?=$prescription_data['instructions']?></p>
        
        <?php if($prescription_data['next_visit']): ?>
        <h6 class="mt-4">Next Visit</h6>
        <p><?=date('d M Y', strtotime($prescription_data['next_visit']))?></p>
        <?php endif; ?>
    </div>
</div>

<style>
.prescription-details {
    padding: 20px;
}
.medication-list {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
}
.medication-item {
    padding: 10px;
    border-bottom: 1px solid #dee2e6;
}
.medication-item:last-child {
    border-bottom: none;
}
.med-name {
    font-weight: 500;
    color: #333;
}
.med-dosage, .med-duration {
    color: #666;
    font-size: 14px;
    margin-top: 5px;
}
</style>