<?php
// Simulate POST data
$_POST = [
    'trans_type' => 'New',
    'empid' => 'CS0001',
    'usertype' => 'Regular',
    'diagnostics' => 'Full',
    'clinicstaff' => 'View',
    'patientregistry' => 'Restricted',
    'laboratoryassays' => 'Full',
    'reports' => 'View',
    'accessprivilege' => 'Full',
];

require_once 'ajax/accessprivilege_save_record.ajax.php';
