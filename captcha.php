<?php
session_start();

// 1. Generate random 5-character code
$random_alpha = md5(rand());
$captcha_code = substr($random_alpha, 0, 5);
$_SESSION['captcha_code'] = $captcha_code;

// 2. Create the image canvas
$width = 200; 
$height = 50;
$image = imagecreatetruecolor($width, $height);

// 3. Define Colors (UPDATED FOR DARK THEME)
// Dark background (Matches the input field roughly)
$background_color = imagecolorallocate($image, 40, 40, 60); 
// Light text for contrast
$text_color = imagecolorallocate($image, 255, 255, 255); 
// Neon Blue/Purple lines for noise
$line_color = imagecolorallocate($image, 116, 148, 236); 

// 4. Draw Background
imagefilledrectangle($image, 0, 0, $width, $height, $background_color);

// 5. Add random lines (Security noise)
for($i=0; $i<5; $i++) {
    imageline($image, 0, rand()%$height, 200, rand()%$height, $line_color);
}

// 6. Add the code text
imagestring($image, 5, 75, 15, $captcha_code, $text_color);

// 7. Output the final image
header("Content-type: image/png");
imagepng($image);
imagedestroy($image);
?>