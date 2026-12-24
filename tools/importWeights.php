<?php
/*
 * 20206-12-05
 * Tool to import weight data from an Excel spreadsheet.
 */
include('../config/connect.php');
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

echo "Starting import from Excel to database..." . PHP_EOL;

// Get current weights records.
// The imported records will need to have dates compared with current records.
// If record does not exist in currect records then import into database.
$existingWeights = null;
try {
    $sql = 'SELECT * FROM weights';
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $existingWeights = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error retrieving view weights data.", 0);
    error_log($e->getMessage());
    error_log($e->getTraceAsString());
}

$spreadsheet = IOFactory::load('Book1.xls');
$worksheet = $spreadsheet->getActiveSheet();

 /* 
  * Need to compare the value of 1st cell with dates in weights.date table.
  * If no record exist in db then insert into table.
  */
foreach ($worksheet->getRowIterator() as $row) {
    $dateInput = null;
    $weightInput = null;
    $firstWeight = null;
    $secondWeight = null;
    $firstDate = null;
    $secondDate = null;

    $rowIndex = $row->getRowIndex();
    $dateInput = $worksheet->getCell('A' . $rowIndex)->getFormattedValue();
    $weightInput = preg_split("/\s+/", str_replace("?", "", $worksheet->getCell('B' . $rowIndex)->getValue()));
    // echo PHP_EOL . print_r($weightInput) . PHP_EOL;
        
    if (!empty($weightInput[0])) {
        $firstWeight = $weightInput[0];
    } else {
        // No weight for the date, exit this loop iteration.
        continue;
    }

    if (!empty($weightInput[1])) {
        $secondWeight = $weightInput[1];
        $firstDate = date("Y-m-d H:i:s", strtotime($dateInput . " 08:00:00"));
        $secondDate = date("Y-m-d H:i:s", strtotime($dateInput . " 23:00:00"));
    } else {
        $firstDate = date("Y-m-d H:i:s", strtotime($dateInput . " 23:00:00"));
    }

    echo "firstDate: $firstDate - firstWeight: $firstWeight";
    echo "secondDate: " . !empty($secondDate) ? "$secondDate" : "NA" . " - secondWeight: " . (!empty($secondWeight) ? "$secondWeight" : "NA");

    // Check if record for date does not already exist.
    $existingRecord = false;
    for($i = 0; $i < count($existingWeights) - 1; $i++) {
        if (substr($existingWeights[$i]['date'], 0, 10) === substr($firstDate, 0, 10)) {
            $existingRecord = true;
            break;
        }
    }
    
    if (!$existingRecord) {
        echo "Weight record does not exist. Needs to be inserted." . PHP_EOL;
        if (!empty($firstWeight)) {
            $sql1 = 'INSERT INTO `weights` (`weight`, `date`) VALUES (?, ?)';
            $stmt1 = $pdo->prepare($sql1);
            $result1 = $stmt1->execute([$firstWeight, $firstDate]);
        }
        if (!empty($secondWeight)) {
            $sql2 = 'INSERT INTO `weights` (`weight`, `date`) VALUES (?, ?)';
            $stmt2 = $pdo->prepare($sql2);
            $result2 = $stmt2->execute([$secondWeight, $secondDate]);
        }
    }
    echo PHP_EOL . "******************" . PHP_EOL;
}



?>