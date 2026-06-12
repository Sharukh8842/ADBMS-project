<?php
require 'config.php';

$sqlFile = 'bluebirdhostel.sql';
if (!file_exists($sqlFile)) {
    die("Error: SQL file '$sqlFile' not found.\n");
}

$sql = file_get_contents($sqlFile);

// Remove SQL comments and empty lines
$sql = preg_replace('/--.*/', '', $sql);
$sql = preg_replace('/\/\*.*?\*\//s', '', $sql);

// Match INSERT INTO `table` (cols) VALUES (vals);
// Matching multi-line inserts
preg_match_all('/INSERT\s+INTO\s+`(\w+)`\s*\((.*?)\)\s*VALUES\s*(.*?);/is', $sql, $matches, PREG_SET_ORDER);

if (empty($matches)) {
    die("Error: No INSERT statements found in SQL file.\n");
}

foreach ($matches as $match) {
    $table = $match[1];
    $cols_str = $match[2];
    $vals_str = $match[3];
    
    // Parse columns
    $cols = array_map(function($c) {
        return trim($c, " `\t\n\r");
    }, explode(',', $cols_str));
    
    // Parse value groups: (val1, val2, ...), (val3, val4, ...)
    preg_match_all('/\((.*?)\)/s', $vals_str, $val_groups);
    
    $documents = [];
    foreach ($val_groups[1] as $group) {
        // str_getcsv can parse comma-separated lists, respecting single quotes
        $vals = str_getcsv($group, ',', "'");
        
        $doc = [];
        for ($i = 0; $i < count($cols); $i++) {
            $col = $cols[$i];
            $val = trim($vals[$i]);
            
            // Clean string quotes
            if (str_starts_with($val, "'") && str_ends_with($val, "'")) {
                $val = substr($val, 1, -1);
            }
            
            // Type conversion based on SQL data types
            $numeric_cols = ['id', 'empid', 'UserID', 'NoofRoom', 'noofdays', 'roomtotal', 'bedtotal', 'mealtotal', 'finaltotal', 'nodays'];
            if (in_array($col, $numeric_cols)) {
                if (is_numeric($val)) {
                    if (strpos($val, '.') !== false) {
                        $val = (float)$val;
                    } else {
                        $val = (int)$val;
                    }
                }
            }
            
            // Map primary key to _id
            if ($col === 'id' || $col === 'empid' || $col === 'UserID') {
                $doc['_id'] = $val;
            } else {
                $doc[$col] = $val;
            }
        }
        
        // Seeding default prices for rooms
        if ($table === 'room') {
            $type = $doc['type'];
            $price = 1000;
            if ($type === 'Superior Room') {
                $price = 3000;
            } elseif ($type === 'Deluxe Room') {
                $price = 2000;
            } elseif ($type === 'Guest House') {
                $price = 1500;
            } elseif ($type === 'Single Room') {
                $price = 1000;
            }
            $doc['price'] = (double)$price;
        }
        
        $documents[] = $doc;
    }
    
    if (!empty($documents)) {
        // Clear collection first
        $conn->$table->deleteMany([]);
        $conn->$table->insertMany($documents);
        echo "Migrated " . count($documents) . " records to collection '$table'\n";
    }
}

echo "Migration completed successfully!\n";
?>
