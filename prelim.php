<?php


$json_data = file_get_contents('dataset.json');
$data = json_decode($json_data, true);

$results = [];

 
foreach ($data as $person) {

if (!empty($person['children']) && !empty($person['spouse'])) {
        $parent_first_name = $person['first_name'];
        $spouse_name = $person['spouse']['name'];
        
       
        $spouse_parts = explode(' ', $spouse_name);
        $father_first_name = $spouse_parts[0];
        
        
        foreach ($person['children'] as $child) {
            $child_first_name = $child['name'];
            $child_parts = explode(' ', $child_first_name);
            $child_first = $child_parts[0];
            
            
            if (strtolower($child_first[0]) === strtolower($father_first_name[0])) {
                $results[] = [
                    'child' => $child_first_name,
                    'father' => $father_first_name,
                    'parent' => $parent_first_name . ' ' . $person['last_name']
                ];
            }
        }
    }
}


foreach ($data as $person) {
    if (!empty($person['children']) && !empty($person['spouse'])) {
        $spouse_name = $person['spouse']['name'];
        $spouse_parts = explode(' ', $spouse_name);
        $spouse_first_name = $spouse_parts[0];
        
        
        foreach ($person['children'] as $child) {
            $child_first_name = $child['name'];
            $child_parts = explode(' ', $child_first_name);
            $child_first = $child_parts[0];
            
           
            if (strtolower($child_first[0]) === strtolower($spouse_first_name[0])) {
                $results[] = [
                    'child' => $child_first_name,
                    'father' => $spouse_first_name,
                    'parent' => $person['first_name'] . ' ' . $person['last_name']
                ];
            }
        }
    }
}


$results = array_unique($results, SORT_REGULAR);

if (empty($results)) {
    echo "No matches found.\n";
} else {
    echo "People whose first name starts with the same letter as their father's name:\n";
    foreach ($results as $result) {
        echo "- " . $result['child'] . " (father: " . $result['father'] . ")\n";
    }
}

?>
