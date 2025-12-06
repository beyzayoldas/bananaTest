<?php

// Configuration
$apiKey = getenv('NANO_BANANA_API_KEY');

// Updated Endpoint to use Imagen 4.0 ULTRA (Best Available)
$apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/imagen-4.0-ultra-generate-001:predict';

// Load Template
$templatePath = 'reklam.json';
if (!file_exists($templatePath)) {
    die("Error: Template file 'reklam.json' not found.");
}
$jsonContent = file_get_contents($templatePath);
$data = json_decode($jsonContent, true);

if (!$data) {
    die("Error: Invalid JSON in template file.");
}

// Process Wizard Inputs
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Collect Colors
    $c1 = $_POST['color_1'] ?? '#FFE100'; // Dominant
    $c2 = $_POST['color_2'] ?? '#005EB8'; // Secondary
    $c3 = $_POST['color_3'] ?? '#FFFFFF'; // Accent

    // Update JSON Data
    if (isset($data['image_metadata']['dominant_colors'])) {
        // Update existing slots or add if needed
        if (isset($data['image_metadata']['dominant_colors'][0])) {
            $data['image_metadata']['dominant_colors'][0]['hex_estimate'] = $c1;
            $data['image_metadata']['dominant_colors'][0]['name'] = "Primary Brand Color";
        }
        if (isset($data['image_metadata']['dominant_colors'][1])) {
            $data['image_metadata']['dominant_colors'][1]['hex_estimate'] = $c2;
            $data['image_metadata']['dominant_colors'][1]['name'] = "Secondary Color";
        }
        if (isset($data['image_metadata']['dominant_colors'][2])) {
            $data['image_metadata']['dominant_colors'][2]['hex_estimate'] = $c3;
            $data['image_metadata']['dominant_colors'][2]['name'] = "Accent Color";
        }
    }

    // Update Text & Brand
    if (!empty($_POST['brand_name'])) $data['campaign_details']['brand'] = $_POST['brand_name'];
    if (!empty($_POST['social_handle'])) $data['campaign_details']['social_handle'] = $_POST['social_handle'];
    if (!empty($_POST['headline'])) $data['text_content']['headline']['text'] = $_POST['headline'];
    if (!empty($_POST['cta_text'])) $data['text_content']['body_copy']['text'] = $_POST['cta_text'];
    if (!empty($_POST['step_1'])) $data['text_content']['instructions_list']['step_1'] = $_POST['step_1'];
    if (!empty($_POST['step_2'])) $data['text_content']['instructions_list']['step_2'] = $_POST['step_2'];
    if (!empty($_POST['step_3'])) $data['text_content']['instructions_list']['step_3'] = $_POST['step_3'];

    $payloadJson = json_encode($data, JSON_PRETTY_PRINT);
    $imageUrl = '';
    $error = '';

    if (empty($apiKey)) {
        // Simulation
        $colorClean = ltrim($c1, '#');
        $imageUrl = "https://placehold.co/600x800/{$colorClean}/333333?text=Simulated+Image";
    } else {
        // --- REAL API ATTEMPT ---
        
        $brand = $data['campaign_details']['brand'];
        $headline = $data['text_content']['headline']['text'];
        $cta = $data['text_content']['body_copy']['text'];
        $step1 = $data['text_content']['instructions_list']['step_1'];
        $step2 = $data['text_content']['instructions_list']['step_2'];
        $step3 = $data['text_content']['instructions_list']['step_3'];
        
        // REVISED PROMPT: CLEANER VERSION
        $desc = "A flat vector-style advertising poster layout for brand '$brand'. ";
        $desc .= "COMPOSITION: Vertical split layout. ";
        
        // Top Section
        $desc .= "UPPER PART (White Background): Features a HUGE circle frame (Color: $c2) dominating the center. ";
        $desc .= "Inside the circle, place a LARGE, ZOOMED-IN realistic holiday sweater. The sweater should fill most of the circle. ";
        $desc .= "The sweater color is the deep hex shade $c1. Patterns on sweater can be $c3. ";
        $desc .= "Above the circle, write the curved headline '$headline' in bold bubbly text (Color: $c2). ";
        
        // Bottom Section
        $desc .= "LOWER PART (Solid Background Color: $c1): Contains instructions. ";
        $desc .= "Write bold CTA: '$cta' (Color: White or Contrast). ";
        $desc .= "Below CTA, write list in White: 1. $step1  2. $step2  3. $step3. ";
        
        $desc .= "Style: Professional marketing flyer, clean vector graphics mixed with photo-realism. ";
        $desc .= "Do NOT write technical color codes, hex strings, or percentages on the image.";
        
        // Prepare Payload
        $googlePayload = [
            "instances" => [ [ "prompt" => $desc ] ],
            "parameters" => [ "sampleCount" => 1, "aspectRatio" => "3:4" ]
        ];
        $encodedPayload = json_encode($googlePayload);

        // Execute Curl
        $ch = curl_init($apiUrl . '?key=' . $apiKey);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedPayload);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            $error = "Connection Error: $curlError";
        } elseif ($httpCode >= 400) {
            $colorClean = ltrim($c1, '#');
            $imageUrl = "https://placehold.co/600x800/{$colorClean}/000000?text=API+Error";
            $debugError = "API Returned $httpCode. JSON: $response";
        } else {
            $responseData = json_decode($response, true);
            if (isset($responseData['predictions'][0]['bytesBase64Encoded'])) {
                $imageUrl = "data:image/png;base64," . $responseData['predictions'][0]['bytesBase64Encoded'];
            } else {
                $error = "Invalid API Response Structure.";
            }
        }
    }

} else {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generated Promo</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f4f9; color: #333; padding: 2rem; text-align: center; }
        .result-container { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); display: inline-block; max-width: 800px; width: 100%; }
        img { max-width: 100%; height: auto; border-radius: 4px; margin-bottom: 1.5rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .actions { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
        .btn { padding: 0.75rem 1.5rem; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; text-decoration: none; color: white; font-size: 1rem; }
        .btn-primary { background-color: #007bff; }
        .btn-secondary { background-color: #6c757d; }
        pre { text-align: left; background: #f8f9fa; padding: 1rem; overflow-x: auto; font-size: 0.85rem; border: 1px solid #ddd; border-radius: 4px; }
        details { text-align: left; margin-top: 1rem; }
        .warning { color: #856404; background-color: #fff3cd; padding: 1rem; margin-bottom: 1rem; border-radius: 4px; }
    </style>
</head>
<body>

<div class="result-container">
    <h1>Your Generated Promo</h1>

    <?php if ($error): ?>
        <div class="warning"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if (isset($debugError)): ?>
        <div style="display:none;"><?php echo htmlspecialchars($debugError); ?></div>
    <?php endif; ?>

    <?php if ($imageUrl): ?>
        <img src="<?php echo htmlspecialchars($imageUrl); ?>" id="generatedImage" alt="Promo">
        <div class="actions">
            <button onclick="copyImage()" class="btn btn-primary">Copy Image</button>
            <a href="index.php" class="btn btn-secondary">New Promo</a>
        </div>
    <?php endif; ?>

    <details>
        <summary>Debug: View JSON Payload</summary>
        <pre><?php echo htmlspecialchars($payloadJson); ?></pre>
    </details>
</div>

<script>
    async function copyImage() {
        const img = document.getElementById('generatedImage');
        try {
            const response = await fetch(img.src);
            const blob = await response.blob();
            await navigator.clipboard.write([ new ClipboardItem({ [blob.type]: blob }) ]);
            alert('Copied!');
        } catch (e) { alert('Right-click to copy.'); }
    }
</script>

</body>
</html>
