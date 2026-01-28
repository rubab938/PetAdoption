<?php
// backend/chatbot_process.php

if (isset($_POST['message'])) {
    $msg = strtolower(trim($_POST['message']));
    
    // Simple logic for the chatbot
    if (strpos($msg, 'adopt') !== false) {
        echo "We have many pets waiting for homes! You can see them in our Featured Pets section above.";
    } elseif (strpos($msg, 'dog') !== false || strpos($msg, 'hulfy') !== false) {
        echo "Hulfy is a very friendly Pug Dog available for adoption right now!";
    } elseif (strpos($msg, 'cat') !== false) {
        echo "We have Loafy (Siamese) and Simba (Persian) looking for forever homes!";
    } elseif (strpos($msg, 'food') !== false || strpos($msg, 'product') !== false) {
        echo "Check out our Pet Care Products section for premium food and toys!";
    } else {
        echo "I'm not sure I understand, but I'd love to help you find a furry friend!";
    }
}
?>