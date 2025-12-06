<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nano Banana Promo Wizard</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f9; color: #333; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 600px; }
        h1 { text-align: center; color: #4a4a4a; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1.25rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        input[type="text"], input[type="color"] { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        input[type="color"] { height: 50px; cursor: pointer; }
        .steps-group { background: #f9f9f9; padding: 1rem; border-radius: 4px; border: 1px solid #eee; }
        button { width: 100%; background-color: #007bff; color: white; border: none; padding: 1rem; font-size: 1rem; border-radius: 4px; cursor: pointer; transition: background 0.3s; font-weight: bold; }
        button:hover { background-color: #0056b3; }
        .note { font-size: 0.85rem; color: #666; margin-top: 0.5rem; }
        .color-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h1>🍌 Promo Generator Wizard</h1>
    <form action="process.php" method="POST">
        
        <!-- 1. Color Palette (3 Colors) -->
        <div class="form-group">
            <label>Brand Color Palette</label>
            <div class="color-grid">
                <div>
                    <label style="font-size: 0.8rem;">Dominant (Sweater)</label>
                    <input type="color" name="color_1" value="#FFE100" title="Main Color">
                </div>
                <div>
                    <label style="font-size: 0.8rem;">Secondary (Background)</label>
                    <input type="color" name="color_2" value="#005EB8" title="Secondary Color">
                </div>
                <div>
                    <label style="font-size: 0.8rem;">Accent (Text/Details)</label>
                    <input type="color" name="color_3" value="#FFFFFF" title="Accent Color">
                </div>
            </div>
            <div class="note">Select 3 colors to define the campaign style.</div>
        </div>

        <!-- 2. Company / Brand Info -->
        <div class="form-group">
            <label for="brand_name">Brand Name</label>
            <input type="text" id="brand_name" name="brand_name" placeholder="e.g., Chiquita" required>
        </div>
        <div class="form-group">
            <label for="social_handle">Social Handle</label>
            <input type="text" id="social_handle" name="social_handle" placeholder="e.g., @chiquitabanana" required>
        </div>

        <!-- 3. Main Headline -->
        <div class="form-group">
            <label for="headline">Main Headline (Slogan)</label>
            <input type="text" id="headline" name="headline" placeholder="e.g., Yellow holidays are back!" required>
        </div>

        <!-- 4. CTA & Instructions -->
        <div class="form-group">
            <label for="cta_text">Call to Action (CTA) Text</label>
            <input type="text" id="cta_text" name="cta_text" placeholder="e.g., Grab your discount!" required>
        </div>

        <div class="form-group steps-group">
            <label>Instructions Steps</label>
            <div style="margin-bottom: 0.5rem;">
                <input type="text" name="step_1" placeholder="Step 1 (e.g., Follow us)" required>
            </div>
            <div style="margin-bottom: 0.5rem;">
                <input type="text" name="step_2" placeholder="Step 2 (e.g., Visit website)" required>
            </div>
            <div>
                <input type="text" name="step_3" placeholder="Step 3 (e.g., Join the giveaway)" required>
            </div>
        </div>

        <button type="submit">Generate Image</button>
    </form>
</div>

</body>
</html>
