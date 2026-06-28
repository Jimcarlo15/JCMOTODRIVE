<?php
$brands = [
    'Nissan' => 'https://upload.wikimedia.org/wikipedia/commons/8/8c/Nissan_logo.png',
    'Honda' => 'https://upload.wikimedia.org/wikipedia/commons/7/7b/Honda_Logo.svg',
    'Yamaha' => 'https://upload.wikimedia.org/wikipedia/commons/8/8b/Yamaha_Motor_Logo.svg',
    'Ferrari' => 'https://upload.wikimedia.org/wikipedia/en/d/d1/Ferrari-Logo.svg',
    'Ducati' => 'https://upload.wikimedia.org/wikipedia/commons/9/91/Ducati_corse_logo.svg',
    'Toyota' => 'https://upload.wikimedia.org/wikipedia/commons/9/9d/Toyota_carlogo.svg',
    'Kawasaki' => 'https://upload.wikimedia.org/wikipedia/commons/e/eb/Kawasaki_logo.svg',
    'BMW' => 'https://upload.wikimedia.org/wikipedia/commons/4/44/BMW.svg'
];

$conn = mysqli_connect('localhost', 'root', '', 'jcmotodrive');

$opts = [
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36\r\n"
    ]
];
$context = stream_context_create($opts);

foreach ($brands as $name => $url) {
    $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
    $filename = strtolower($name) . '_logo.' . $ext;
    $filepath = __DIR__ . '/assets/images/' . $filename;
    
    $img_data = @file_get_contents($url, false, $context);
    if ($img_data) {
        file_put_contents($filepath, $img_data);
        $db_path = 'assets/images/' . $filename;
        mysqli_query($conn, "UPDATE brands SET logo_path='$db_path' WHERE brand_name='$name'");
        echo "Downloaded: $name \n";
    } else {
        echo "Failed to download: $name \n";
    }
}
echo "Done.";
?>
