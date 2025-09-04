<?php

return [
    "brand" => "Nofa Resorts",
    "resort_address" => "Resort Address",
    "date_and_time" => "Date and Time",

    "email_verify" => [
        "subject" => "Email Verification",
        "confirm_your_email" => "Confirm Your Email Address",
        "body" => "Tap the button below to confirm your email address. If you didn't create an account with <a href=" . env('APP_URL') . ">ChawR</a>, you can safely delete this email.",
        "verify_your_email" => "Verify your email",
        "paste_the_link" => "If that doesn't work, copy and paste the following link in your browser:",
        "cheers" => "Cheers,",
        "email_received_reason" => "You received this email because we received a request for verification of your account. If you didn't request this, you can safely delete this email.",
    ],

    "payment_success" => [
        "subject" => "Payment was successful! Payment reference #:payment_reference",
        "thanks_for_order" => "Thanks for your order!",
        "here_purchased" => "Here’s what you purchased",
        "description" => "This email serves as an invoice. Please present this to ushers for further assistance. This email also includes the location of the resort and your booked date and time.",
        "payment_reference_number" => "Payment Reference #",
        "standard_check_in_out" => "Standard check-in and check-out time"
    ],
    "booking_cancelled" => [
        "subject" => "Booking has been successfully cancelled! Payment Reference#:payment_reference",
        "sorry_to_see" => "We're sorry to see you go : (",
        "description" => "Your booking has been successfully canceled. The refund amount will be credited back to the same account used for the purchase. Please note that the processing time may vary depending on your payment provider.",
        "payment_reference_number" => "Payment Reference #",
    ]
];
