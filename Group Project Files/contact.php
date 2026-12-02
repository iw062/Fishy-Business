

<?php
session_start();

$contacts = [
    "Phone Number" => "1-800-GET-FISH",
    "Email" => "something@smellsfishy.tide",
    "Headquarters" => "123 Underwater Avenue, Bikini Bottom",
    "Business Hours" => "Whenever the fish are biting",
    "Customer Service" => "Drop us a line. Literally.",
    "Emergency Hotline" => "If your fish is drowning, we have bigger problems.",
    "Response Time" => "3-5 business tides",
    "Human Resources" => "Unfortunately, most of our employees are fish.",
    "Technical Support" => "Have you tried taking it out of the water and putting it back in?",
    "Refund Department" => "Something seems fishy about this request.",
    "Legal Department" => "Please contact our attorney at law-bster.",
    "CEO" => "The Codfather",
    "Preferred Communication" => "Message in a bottle",
    "International Shipping" => "Wherever the current takes us."
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Fishy Business</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .contact-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        }

        .contact-container h1 {
            text-align: center;
            color: #1E3A5F;
        }

        .contact-container p {
            font-size: 18px;
            line-height: 1.6;
        }

        .contact-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        .contact-table th {
            background-color: #1E3A5F;
            color: white;
            padding: 15px;
            text-align: left;
        }

        .contact-table td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        .contact-table tr:nth-child(even) {
            background-color: #E8F1F8;
        }

        .contact-table tr:hover {
            background-color: #A7C7E7;
        }

        .disclaimer {
            margin-top: 30px;
            font-style: italic;
            color: #666;
            text-align: center;
        }
    </style>
</head>

<body>

    <?php include 'header.php'; ?>

    <main class="contact-container">

        <h1>Welcome to the Contact Page!</h1>

        <p>
            Have a question, concern, or something that smells a little
            fishy? You've come to the right plaice! Here at Fishy Business,
            we pride ourselves on providing fin-tastic customer service.
            Our highly trained team of fish enthusiasts works around the
            clock, except when we're sleeping, eating, attending class,
            or fishing. If we don't respond immediately, please don't
            get salty. We may be underwater with other responsibilities.
            Feel free to drop us a line!
        </p>

        <table class="contact-table">
            <tr>
                <th>Contact Information</th>
                <th>Details</th>
            </tr>

            <?php foreach ($contacts as $department => $information): ?>
                <tr>
                    <td><?php echo htmlspecialchars($department); ?></td>
                    <td><?php echo htmlspecialchars($information); ?></td>
                </tr>
            <?php endforeach; ?>

        </table>

        <p class="disclaimer">
            Disclaimer: Fishy Business is not responsible for emotionally
            unavailable fish, fish that refuse to swim, or fish that
            suddenly develop a passion for land-based activities.
            All complaints will be reviewed by our board of fish,
            who have yet to respond to a single email.
        </p>

    </main>

</body>
</html>
