<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $card = $_POST['card_number'];
    $amount = $_POST['amount'];

    // Here you'd normally add payment processing logic (like Stripe API)
    echo "Thank you, $name. Your subscription of $$amount has been processed.";
}
?>