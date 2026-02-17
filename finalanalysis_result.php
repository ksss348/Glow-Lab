<?php
include 'db_connect.php';
session_start();

if (isset($_GET['lang'])) { $_SESSION['lang'] = $_GET['lang']; }
$lang = $_SESSION['lang'] ?? 'en';

$user_id = $_SESSION['user_id'] ?? 1;

$sql = "SELECT users.username, users.skin_type, 
               skincare_tips.tip_text_en, skincare_tips.tip_text_mm 
        FROM users 
        INNER JOIN skincare_tips ON users.skin_type = skincare_tips.skin_type 
        WHERE users.id = '$user_id'";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $skin = $row['skin_type'] ?? "Normal Skin";
} else {
    $skin = "Normal Skin"; // ဒေတာ မရှိရင် default တစ်ခု ထားပေးတာပါ
}

// Motivation Content
$motivation_gift = [
    'Dry Skin' => [
        'mm' => "ခြောက်သွေ့တဲ့အသားအရေဟာ နုနယ်တဲ့ပန်းပွင့်လေးလိုပါပဲ။ ရေဓာတ်လေး နည်းနည်းပိုဖြည့်ပေးလိုက်ရင် ဘယ်သူ့ထက်မဆို ပိုမိုကြည်လင်ဝင်းပလာမှာပါ။ သင်ဟာ ပင်ကိုယ်ကတည်းက လှပပြီးသားသူတစ်ယောက်ဖြစ်လို့ ကိုယ့်ကိုယ်ကို ယုံကြည်မှုအပြည့်ထားလိုက်ပါ!",
        'en' => "Dry skin is like a delicate flower. With a little extra hydration, you'll glow brighter than anyone. You are inherently beautiful, stay confident!"
    ],
    'Oily Skin' => [
        'mm' => "အဆီပြန်တာဟာ သင့်အသားအရေက သဘာဝအတိုင်း ငယ်ရွယ်နုပျိုမှုကို ထိန်းသိမ်းဖို့ ကြိုးစားနေတာပါ။ ဝက်ခြံဆိုတာ ခေတ္တခဏပဲဖြစ်ပြီး သင့်ရဲ့အတွင်းစိတ်ကလာတဲ့ ယုံကြည်မှုကသာ အစစ်အမှန် အလှတရား ဖြစ်ပါတယ်။",
        'en' => "Oily skin is your body's natural way of staying youthful. Breakouts are temporary, but your inner confidence is your true beauty."
    ],
    'Combination Skin' => [
        'mm' => "ကွဲပြားတဲ့ အလှတရားနှစ်ခုကို ပိုင်ဆိုင်ထားတာဟာ ထူးခြားမှုတစ်ခုပါပဲ။ သင့်ရဲ့ အားနည်းချက်လို့ ထင်ရတဲ့အရာတွေကို ချစ်မြတ်နိုးတတ်လာတဲ့အခါ သင်ဟာ အရှိဆုံးထက် ပိုပြီး လှပလာပါလိမ့်မယ်။",
        'en' => "Owning two unique skin textures is a gift. When you embrace your uniqueness, you become more radiant than you ever imagined."
    ],
    'Normal Skin' => [
        'mm' => "မျှတတဲ့အလှတရားကို ပိုင်ဆိုင်ထားတာဟာ ကံကောင်းခြင်းတစ်ခုပါ။ ဒီအလှတရားကို တန်ဖိုးထားပြီး ဆက်လက်ထိန်းသိမ်းပါ။ သင့်ရဲ့ ကြည်လင်တဲ့ အပြုံးတွေက ကမ္ဘာကြီးကို ပိုမိုတောက်ပစေပါတယ်။",
        'en' => "Being perfectly balanced is a blessing. Treasure this harmony. Your clear smile is enough to light up the world."
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GlowLab | Your Personal Gift</title>
    <style>
        :root { --beige: #fdf5e6; --pink: #fce4ec; --gold: #d4a373; --dark-rose: #880e4f; }
        body { background: linear-gradient(135deg, var(--beige), var(--pink)); font-family: 'Pyidaungsu', sans-serif; margin: 0; padding: 40px 20px; display: flex; justify-content: center; }
        
        /* Language Switcher */
        .lang-link { position: fixed; top: 25px; right: 30px; text-decoration: none; color: #721c24; background: #f8d7da; padding: 10px 20px; border-radius: 25px; font-weight: bold; font-size: 0.85rem; box-shadow: 0 4px 10px rgba(0,0,0,0.1); z-index: 1000; }

        .card { background: white; max-width: 550px; width: 100%; border-radius: 35px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.05); text-align: center; border: 1px solid white; }
        .skin-img { width: 100%; height: 280px; object-fit: cover; background: #eee; }
        .content { padding: 40px; }
        .badge { background: var(--gold); color: white; padding: 10px 30px; border-radius: 50px; display: inline-block; font-weight: bold; margin-bottom: 10px; }
        
        .tips-box { text-align: left; background: #fafafa; padding: 25px; border-radius: 20px; border-left: 6px solid var(--gold); margin: 25px 0; }
        .tips-box h3 { margin-top: 0; color: var(--gold); font-size: 1.1rem; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        
        .gift-section { background: #fff9fa; border: 2px dashed #f1b0b7; border-radius: 20px; padding: 25px; margin-top: 30px; margin-bottom: 30px; }
        .gift-title { color: var(--dark-rose); font-weight: bold; font-size: 1rem; margin-bottom: 12px; display: block; }
        .gift-text { font-style: italic; color: #6d4c41; line-height: 1.6; }

        .dashboard-btn { display: block; background: var(--gold); color: white; text-decoration: none; padding: 18px; border-radius: 15px; font-weight: bold; transition: 0.3s; box-shadow: 0 10px 20px rgba(212, 163, 115, 0.2); }
        .dashboard-btn:hover { background: #c38e5b; transform: translateY(-3px); }
        .retake-link { display: inline-block; margin-top: 20px; color: #999; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>

<a href="?lang=<?= $lang == 'en' ? 'mm' : 'en' ?>" class="lang-link">
    <?= $lang == 'en' ? 'Switch to MM' : 'Switch to ENG' ?>
</a>

<div class="card">
    <img src="images/<?= $skin == 'Dry Skin' ? 'dry.jpg' : ($skin == 'Oily Skin' ? 'oily.jpg' : ($skin == 'Combination Skin' ? 'combination.jpg' : 'normal.jpg')) ?>" class="skin-img">
    
    <div class="content">
        <p style="text-transform:uppercase; letter-spacing:2px; font-size:0.75rem; color:#bbb; margin-bottom:5px;">Personal Analysis for</p>
        <h1 style="margin: 0 0 25px; font-style: italic; color: #444;"><?= $_SESSION['username'] ?? 'Beautiful Guest' ?></h1>
        
        <div class="badge"><?= $skin ?></div>

        <div class="tips-box">
            <h3>✨ Recommended Beauty Strategy</h3>
                <p style="line-height: 1.8; color: #6d4c41; margin: 0; white-space: pre-line;">
                  <?= $lang == 'mm' ? nl2br($row['tip_text_mm']) : nl2br($row['tip_text_en']) ?>
                </p>
</div>

        <div class="gift-section">
            <span class="gift-title">🎁 <?= $lang == 'mm' ? 'ဒါလေးကတော့ ငါတို့ website လေးရဲ့ လက်ဆောင်လေးပါ' : 'A special gift from our team to you' ?></span>
            <p class="gift-text">" <?= $motivation_gift[$skin][$lang] ?> "</p>
        </div>

        <a href="dashboard.php" class="dashboard-btn">GO TO MY DASHBOARD</a>
        <a href="questionnaire.php" class="retake-link">← Retake Test</a>
    </div>
</div>

</body>
</html>