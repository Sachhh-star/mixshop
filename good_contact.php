<?php
if(isset($_POST['submit'])){
    $get_name= $_PSOT['name'];
    $get_email= $_PSOT['email'];
    $get_number= $_PSOT['number'];
    $get_message= $_PSOT['message'];
    if (empty($get_game  &&  $get_email && $get_number  && $get_message)){
        echo 'your message is send!';
    }
}
?>