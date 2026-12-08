<?php
include("conn.php");  // Database connection (@messi_developer)

// Telegram Bot Credentials (@messi_developer)
$botToken = "7404957627:AAE4YMTuzHSzdDR_JIsUsHprN7KEZJujlG0";  
$chatId = "@autoprediction";  

// Fetch the latest Period ID (@messi_developer)
$query = "SELECT atadaaidi FROM gelluonduhogu_drei ORDER BY kramasankhye DESC LIMIT 1";
$result = $conn->query($query);
$periodData = mysqli_fetch_assoc($result);
$periodId = $periodData['atadaaidi'] ?? "Not Found";

// Investment multipliers (1x to 10x) (@messi_developer)
$investmentMultipliers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
$investment = $investmentMultipliers[array_rand($investmentMultipliers)] * 100; // Convert to amount

// Randomly select Red or Green as prediction (@messi_developer)
$prediction = (rand(0, 1) == 0) ? "🟥 *Red*" : "🟩 *Green*";

// Construct message with ONLY prediction & investment (@messi_developer)
$message = "🎯 *WinGo 3 Minute Game Prediction* (@messi_developer)\n"
         . "📅 *Period:* $periodId  (@messi_developer)\n"
         . "🔮 *Prediction:* $prediction  (@messi_developer)\n"
         . "💰 *Investment:* ${investment}₹  (@messi_developer)\n"
         . "⏳ *Next Prediction in 3 Minutes!*\n"
         . "📢 *Powered by* @messi_developer 🚀";

// Send to Telegram (@messi_developer)
$message = urlencode($message);
$url = "https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=$message&parse_mode=Markdown";
$response = file_get_contents($url);

// Status message (@messi_developer)
if ($response) {
    echo "Message sent successfully! (@messi_developer)";
} else {
    echo "Failed to send message! (@messi_developer)";
}
?>
