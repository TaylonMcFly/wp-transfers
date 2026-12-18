<?php
require_once __DIR__ . '/../taylon-transfer-ultimate/includes/class-fares.php';
if (isset($_GET['offers'])) {
    header('Content-Type: application/json');
    $fleet = [
        ['name'=>'Mercedes Vito','passengers'=>6,'luggage'=>3,'short_price'=>'28','long_price'=>'50'],
        ['name'=>'Mercedes V-Class','passengers'=>7,'luggage'=>4,'short_price'=>'35','long_price'=>'65'],
        ['name'=>'Mercedes EQV','passengers'=>6,'luggage'=>3,'short_price'=>'40','long_price'=>'75']
    ];
    foreach ($fleet as $i=>$car) $fleet[$i] += ['active'=>true,'baby_seats'=>2];
    try {
        echo json_encode(TTU_Fares::options($fleet, $_GET));
    } catch (InvalidArgumentException $error) {
        http_response_code(422);
        echo json_encode(['message'=>$error->getMessage()]);
    }
    exit;
}
$offers = '?offers=1';
$submit = $nonce = '';
?>
<!doctype html><html lang="en"><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>WP Transfers · Berlin</title>
<link rel="stylesheet" href="../taylon-transfer-ultimate/assets/css/planner.css">
<style>body{margin:0;background:#eaece8;padding:clamp(10px,4vw,72px) 10px}</style>
<?php include __DIR__.'/../taylon-transfer-ultimate/templates/planner.php'; ?>
<script src="../taylon-transfer-ultimate/assets/js/planner.js"></script></html>
