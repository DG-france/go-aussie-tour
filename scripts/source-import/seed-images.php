<?php
// Downloads the design photos from goaussietours.com into database/seed-images/{stem}.jpg (max 2400px wide) and writes credits.json.
// usage: php scripts/source-import/seed-images.php

$base = 'https://goaussietours.com/wp-content/uploads/';
$list = [
    'au-hero' => '2026/04/pexels-drone-photography-reality-1175062728-21714692-scaled.webp',
    'au-about' => '2026/07/WHY-GO-AUSSIE-TOURS-scaled.webp',
    'au-type-self-drive' => '2026/07/self-drive-6a58808b73d70.webp',
    'au-type-chauffeur' => '2026/07/chauffeur-driven-6a58808a3288d.webp',
    'au-type-coach' => '2026/07/coach-tours-6a58808a3231a.webp',
    'au-band-why' => '2025/09/pexels-fotorishav-36903975-scaled.webp',
    'au-panel-self-drive' => '2026/07/self-drive-6a5886ffbbda6-scaled.webp',
    'au-panel-chauffeur' => '2026/07/chauffeur-driven-6a5886fe5cc4a-scaled.webp',
    'au-panel-coach' => '2026/04/Gemini_Generated_Image_lmxm9ilmxm9ilmxm-scaled.png',
    'au-band-adventure' => '2025/12/Embark-on-Your-Next-Adventure%E2%80%A8Book-Your-Dream-Tour-Today-3-scaled.webp',
    'au-place-reef' => '2025/09/the-great-barrier-reef-6a5890077ffcf-scaled.webp',
    'au-place-whitsundays' => '2025/09/the-whitsunday-islands-6a5896be8f725-scaled.webp',
    'au-place-uluru' => '2025/09/uluru-the-red-centre-6a5896c0bec74-scaled.webp',
    'au-place-sydney' => '2025/09/sydney-harbour-6a5890064cb99-scaled.webp',
    'au-place-blue-mountains' => '2025/09/the-blue-mountains-6a5890064d112-scaled.webp',
    'au-place-ocean-road' => '2025/09/the-great-ocean-road-6a5896bed181d-scaled.webp',
    'au-head-self-drive' => '2026/07/hero-section-6a58998385f05-scaled.webp',
    'au-head-chauffeur' => '2026/07/hero-section-6a589e37008ef-scaled.webp',
    'au-head-coach' => '2026/07/hero-section-6a58a5371c578-scaled.webp',
    'au-head-about' => '2026/07/hero-image-59-scaled.webp',
    'au-head-why' => '2026/07/hero-image-60-scaled.webp',
    'au-head-testimonials' => '2026/07/hero-image-62-scaled.webp',
    'au-head-blog' => '2026/07/hero-image-63-scaled.webp',
    'au-head-contact' => '2026/07/hero-image-64-scaled.webp',
    'au-head-team' => '2026/08/aussie-team.webp',
    'au-dest-new-zealand' => '2026/08/featured-image-16.webp',
    'au-dest-western-australia' => '2026/08/Featured-images-karijini-national-park.webp',
    'au-dest-tasmania' => '2026/08/featured-images-Cradle-Mountain.webp',
    'au-dest-south-australia' => '2026/07/Featured-Images.-McLaren-Vale-webp.webp',
    'au-dest-victoria' => '2026/07/Featured-Images.-Apollo-Bay-webp.webp',
];

$dir = dirname(__DIR__, 2).'/database/seed-images';
$credits = [];
foreach ($list as $stem => $rel) {
    $url = $base.$rel;
    $data = null;
    for ($try = 0; $try < 3 && ! $data; $try++) {
        $data = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 90, 'header' => "User-Agent: Mozilla/5.0 (content import)\r\n"]]));
    }
    $img = $data ? @imagecreatefromstring($data) : false;
    if (! $img) {
        echo "FAILED $stem $url\n";

        continue;
    }
    if (imagesx($img) > 2400) {
        $img = imagescale($img, 2400);
    }
    imagejpeg($img, "$dir/$stem.jpg", 85);
    echo "$stem ".imagesx($img).'x'.imagesy($img)."\n";
    $credits[] = ['slug' => $stem, 'type' => 'owner', 'title' => basename(rawurldecode($rel)), 'page' => $url, 'artist' => 'Go Aussie Tours',
        'license' => "Owned by Go Aussie Tours (used with the owner's confirmation)", 'license_url' => ''];
}
file_put_contents("$dir/credits.json", json_encode($credits, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
