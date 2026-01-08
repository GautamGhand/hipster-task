<?php

$filename = "products_sample_import.csv";
$handle = fopen($filename, 'w');

// Add Header
fputcsv($handle, ['name', 'description', 'price', 'category', 'stock', 'image']);

// Add 100,000 Rows
for ($i = 1; $i <= 100000; $i++) {
    fputcsv($handle, [
        "Product {$i}",
        "Description for product {$i}",
        rand(10, 1000),
        "Electronics",
        rand(1, 100),
        $i % 10 == 0 ? null : "image_{$i}.jpg" // Mix of real and null for image testing
    ]);
}

fclose($handle);
echo "File generated: {$filename}";

?>
