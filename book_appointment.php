<?php
$confirmation = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["full-name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $doctor = $_POST["doctor"];

    $confirmation = "Your appointment has been booked.";
}
?>

<!-- Show confirmation message -->
<?php if (!empty($confirmation)) : ?>
    <p style="color: green; font-weight: bold; text-align: center;">
        <?php echo $confirmation; ?>
    </p>
<?php endif; ?>
