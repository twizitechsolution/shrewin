<?php
include("conn.php");  // Database connection 

// Telegram Bot Credentials 
$botToken = "7449484957:AAHVg7-6CqTT6Em0ZUiFtDh-UcMexJDSgsU";  
$chatId = "@ninetechnical";  

// Fetch the latest Period ID 
$query = "SELECT atadaaidi FROM gelluonduhogu_drei ORDER BY kramasankhye DESC LIMIT 1";
$result = $conn->query($query);
$periodData = mysqli_fetch_assoc($result);
$periodId = $periodData['atadaaidi'] ?? "Not Found";

// Investment multipliers (1x to 10x) 
$investmentMultipliers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
$investment = $investmentMultipliers[array_rand($investmentMultipliers)] * 100; // Convert to amount

// Randomly select Red or Green as prediction 
$prediction = (rand(0, 1) == 0) ? "🟥 *Red*" : "🟩 *Green*";

// Construct message with ONLY prediction & investment 
$message = "🎯 *WinGo 3 Minute Game Prediction* \n"
         . "📅 *Period:* $periodId  \n"
         . "🔮 *Prediction:* $prediction  \n"
         . "💰 *Investment:* ${investment}₹  \n"
         . "⏳ *Next Prediction in 3 Minutes!*\n"
         . "📢 *Powered by* @malik99s 🚀";

// Send to Telegram (@messi_developer)
$message = urlencode($message);
$url = "https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=$message&parse_mode=Markdown";
$response = file_get_contents($url);

// Status message (@messi_developer)
if ($response) {
    echo "Message sent successfully! (@malik99s)";
} else {
    echo "Failed to send message! (@malik99s)";
}
?>
