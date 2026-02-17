<?php 
include 'language.php'; 

// Retake Test နှိပ်ပြီး ပြန်လာရင် နာမည်ဟောင်းကို ဖျက်မယ်
if (isset($_GET['reset']) && $_GET['reset'] == 'true') {
    unset($_SESSION['username']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GlowLab Skin Test</title>
    <style>
        :root { --primary: #d4a373; --pink: #f8d7da; --bg: #fefae0; }
        body { font-family: sans-serif; background: var(--bg); display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        
        .lang-link { position: fixed; top: 25px; right: 30px; text-decoration: none; color: #721c24; background: var(--pink); padding: 10px 20px; border-radius: 25px; font-weight: bold; z-index: 1000; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: 0.3s; }
        .lang-link:hover { background: #f1b0b7; transform: scale(1.05); cursor: pointer; }

        .container { background: white; width: 90%; max-width: 500px; padding: 40px; border-radius: 30px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); position: relative; }
        .progress-container { width: 100%; height: 6px; background: #eee; border-radius: 10px; margin-bottom: 30px; }
        .progress-bar { height: 100%; background: var(--primary); width: 0%; transition: 0.3s; border-radius: 10px; }
        
        .step { display: none; }
        .step.active { display: block; animation: fadeIn 0.4s; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        .question-text { font-size: 1.2rem; font-weight: bold; margin-bottom: 25px; display: block; color: #444; }
        .option-item { background: #fafafa; border: 2px solid #eee; padding: 15px; border-radius: 12px; margin-bottom: 12px; cursor: pointer; display: flex; align-items: center; transition: 0.2s; }
        .option-item:hover { border-color: var(--primary); background: #fffbf0; }
        
        .nav-btns { display: flex; justify-content: space-between; margin-top: 30px; }
        .btn { padding: 12px 25px; border-radius: 12px; border: none; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn:hover { opacity: 0.9; transform: translateY(-2px); }
        .btn-next { background: var(--primary); color: white; flex-grow: 1; margin-left: 10px; }
        .btn-prev { background: #eee; color: #666; }
    </style>
</head>
<body>

<a href="#" class="lang-link" onclick="changeLanguage(event)">
    <?= $lang == 'en' ? 'Switch to MM' : 'Switch to ENG' ?>
</a>

<div class="container">
    <div class="progress-container"><div class="progress-bar" id="progressBar"></div></div>

    <form id="skinForm" action="analysis.php" method="POST" autocomplete="off" onsubmit="return validateFinalStep()">
        <div class="step active">
            <span class="question-text"><?= $text['name_label'] ?></span>
            <input type="text" name="username" id="username" value="<?= $_SESSION['username'] ?? '' ?>" placeholder="Your Name" required style="width: 100%; padding: 15px; border: 2px solid #eee; border-radius: 12px; font-size: 1.1rem; box-sizing: border-box;">
            <div class="nav-btns">
                <button type="button" class="btn btn-next" onclick="nextStep()">Next</button>
            </div>
        </div>

        <?php foreach ($text['questions'] as $num => $q): ?>
        <div class="step">
            <span class="question-text"><?= $num ?>. <?= $q[0] ?></span>
            <div class="options">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                <label class="option-item">
                    <input type="radio" name="q<?= $num ?>" value="<?= $i ?>" onclick="handleOptionClick()">
                    <span style="margin-left:10px;"><?= ($lang == 'en') ? $q[$i] : $q[$i+4] ?></span>
                </label>
                <?php endfor; ?>
            </div>
            <div class="nav-btns">
                <button type="button" class="btn btn-prev" onclick="prevStep()">Back</button>
                <?php if($num < 8): ?>
                    <button type="button" class="btn btn-next" onclick="nextStep()">Next</button>
                <?php else: ?>
                    <button type="submit" class="btn btn-next" style="background: #c38e5b;">Finish</button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </form>
</div>

<script>
    let currentStep = 0;
    const steps = document.querySelectorAll(".step");
    const progressBar = document.getElementById("progressBar");

    function showStep(n) {
        steps.forEach(s => s.classList.remove("active"));
        steps[n].classList.add("active");
        progressBar.style.width = (n / (steps.length - 1)) * 100 + "%";
    }

    function nextStep() {
        // Name validation for step 0
        if (currentStep === 0) {
            const nameInput = document.getElementById("username").value.trim();
            if (nameInput === "") {
                alert("Please enter your name first!");
                return;
            }
        } else {
            // Choice validation for question steps
            const currentOptions = steps[currentStep].querySelectorAll('input[type="radio"]');
            let checked = false;
            currentOptions.forEach(opt => { if(opt.checked) checked = true; });
            
            if (!checked) {
                alert("Please select an option before moving forward!");
                return;
            }
        }

        if (currentStep < steps.length - 1) {
            currentStep++;
            showStep(currentStep);
        }
    }

    function prevStep() {
        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
        }
    }

    function handleOptionClick() {
        // Option တစ်ခုနှိပ်လိုက်ရင် ခဏစောင့်ပြီး နောက်တစ်ဆင့်သွားမယ်
        setTimeout(nextStep, 300);
    }

    function validateFinalStep() {
        const lastOptions = steps[currentStep].querySelectorAll('input[type="radio"]');
        let checked = false;
        lastOptions.forEach(opt => { if(opt.checked) checked = true; });
        
        if (!checked) {
            alert("Please select an answer for the final question!");
            return false;
        }
        return true;
    }

    // Enter ခေါက်ရင် Next အလုပ်လုပ်စေဖို့
    document.getElementById("skinForm").onkeypress = function(e) {
    if ((e.charCode || e.keyCode || 0) == 13) {
        e.preventDefault(); // Default submit ကို အရင်တားမယ်

        if (currentStep < steps.length - 1) {
            // နောက်ဆုံးအဆင့် မဟုတ်ရင် Next သွားမယ်
            nextStep();
        } else {
            // နောက်ဆုံးအဆင့် (Step 8) ဆိုရင်
            const lastOptions = steps[currentStep].querySelectorAll('input[type="radio"]');
            let checked = false;
            lastOptions.forEach(opt => { if(opt.checked) checked = true; });
            
            if (checked) {
                // အဖြေရွေးထားရင် Form ကို Submit လုပ်မယ်
                document.getElementById("skinForm").submit();
            } else {
                alert("Please select an answer for the final question!");
            }
        }
        return false;
    }
};

    function changeLanguage(e) {
        e.preventDefault();
        let targetLang = "<?= $lang == 'en' ? 'mm' : 'en' ?>";
        window.location.href = `?lang=${targetLang}&step=${currentStep}`;
    }

    // URL ကနေ step ပြန်ဖတ်ဖို့
    window.onload = function() {
        const urlParams = new URLSearchParams(window.location.search);
        const stepFromUrl = urlParams.get('step');
        if (stepFromUrl) {
            currentStep = parseInt(stepFromUrl);
            showStep(currentStep);
        }
    };
</script>
</body>
</html>