<?php
// ၁။ Error အားလုံးကို အတင်းပြခိုင်းမယ်
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connect.php';
session_start();

// Connection ရှိမရှိ အရင်ဆုံး သေချာအောင် စစ်မယ်
if ($conn->connect_error) {
    die("Connection failed deeply: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ၂။ Data လက်ခံခြင်း
    $username = isset($_POST['username']) ? mysqli_real_escape_string($conn, $_POST['username']) : 'Guest';
    $q4_value = isset($_POST["q4"]) ? (int)$_POST["q4"] : 0;
    
    $total_score = 0;
    for ($i = 1; $i <= 8; $i++) {
        if (isset($_POST["q$i"])) {
            $total_score += (int)$_POST["q$i"];
        }
    }

    // ၃။ Skin Type ခွဲခြားခြင်း
    if ($q4_value == 4) { $skin_type = "Sensitive Skin"; }
    elseif ($total_score <= 13) { $skin_type = "Dry Skin"; }
    elseif ($total_score <= 20) { $skin_type = "Normal Skin"; }
    elseif ($total_score <= 27) { $skin_type = "Combination Skin"; }
    else { $skin_type = "Oily Skin"; }

    // ၄။ Insert Query (Table name နဲ့ Column name တွေကို backticks `` နဲ့ အုပ်ထားမယ်)
    $sql = "INSERT INTO `users` (`username`, `skin_type`, `total_score`) 
            VALUES ('$username', '$skin_type', '$total_score')";
    
    if ($conn->query($sql) === TRUE) {
        $last_id = $conn->insert_id; // အသစ်ဝင်သွားတဲ့ ID ကို ယူမယ်
        $_SESSION['user_id'] = $last_id;
        $_SESSION['username'] = $username;
        
        // Record ဝင်သွားတာ သေချာရင် result page ကို သွားမယ်
        header("Location: analysis_result.php");
        exit();
    } else {
        // ဒီနေရာမှာ Error တက်ရင် အတိအကျ ပြပေးလိမ့်မယ်
        echo "Insert failed: " . $conn->error;
        die();
    }
} else {
    echo "No POST data received. Check your form method.";
    die();
}
?>