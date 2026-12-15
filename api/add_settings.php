<?php 

include_once __DIR__ . '/../includes/phpsession.php';

// Hent den rå JSON-data fra request kroppen
$json = file_get_contents('php://input');

// Konverter JSON til et associativt array i PHP
$transferdata = json_decode($json, true);

// Hent værdierne ud fra det dekodede array
$table = $transferdata['table'] ?? '';
$name = $transferdata['name'] ?? '';
$desc = $transferdata['desc'] ?? '';
$color = $transferdata['color'] ?? '';

addSettings($table, $name, $desc, $color);



function addSettings($table, $name, $desc, $color)
{
    global $dbcon;
    require_once __DIR__ . '/../includes/phpheader.php';


    try {
        
        $data = [
            'name' => $name,
            'description' => $desc,
            'color' => $color,
            'location_id' => $_SESSION['location_id']
        ];

        $result = $dbcon->insertData($table, $data);
        
        // Send true eller resultatet tilbage som JSON til JavaScript
        echo json_encode($result);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => $e->getMessage(), 'error' => $e->getMessage()]);
                echo "PHP Fejl: " . $e->getMessage();
        exit;
    }

}
?>