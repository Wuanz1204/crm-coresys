<?php
// Kiểm tra database có khách hàng với số 0336632069 không

require __DIR__ . '/bootstrap/app.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    // Lấy tất cả persons
    $persons = DB::table('persons')->get();
    
    echo "\n🔍 Kiểm tra Persons trong Database\n";
    echo "=====================================\n";
    echo "Tổng số persons: " . count($persons) . "\n\n";
    
    if (count($persons) > 0) {
        foreach ($persons as $person) {
            echo "ID: {$person->id}\n";
            echo "Name: {$person->name}\n";
            echo "Contact Numbers JSON: {$person->contact_numbers}\n";
            
            // Parse JSON để xem chi tiết
            if ($person->contact_numbers) {
                $numbers = json_decode($person->contact_numbers, true);
                if (is_array($numbers)) {
                    echo "Parsed Numbers:\n";
                    foreach ($numbers as $num) {
                        $value = $num['value'] ?? $num;
                        echo "  - {$value}\n";
                        
                        // Kiểm tra xem có khớp với 0336632069 không
                        if (strpos($value, '0336632069') !== false || strpos($value, '84336632069') !== false) {
                            echo "  ✅ MATCH FOUND!\n";
                        }
                    }
                }
            }
            echo "---\n\n";
        }
    } else {
        echo "❌ Không có persons trong database!\n";
    }
    
    // Kiểm tra leads
    echo "\n🔍 Kiểm tra Leads trong Database\n";
    echo "===================================\n";
    
    $leads = DB::table('leads')->get();
    echo "Tổng số leads: " . count($leads) . "\n";
    
    if (count($leads) > 0) {
        foreach ($leads as $lead) {
            echo "ID: {$lead->id}, Person ID: {$lead->person_id}, Title: {$lead->title}\n";
        }
    }
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Note: Database connection may not be working\n";
}
?>
