<?php
session_start();
// This is a legacy file - redirect to the proper booking page
if (!isset($_SESSION['user_id'])) {
    header('Location: login_form.php');
} else {
    header('Location: booking.php');
}
exit;
?>