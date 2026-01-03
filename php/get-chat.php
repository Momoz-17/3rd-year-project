<?php
session_start();
if(isset($_SESSION['unique_id'])){
    include_once "config.php";

    $outgoing_id = $_SESSION['unique_id'];
    $incoming_id = mysqli_real_escape_string($conn, $_POST['incoming_id']);
    $output = "";

    // AES decryption setup
    $secret_key = "your_secret_key_123"; // same as in insert-chat.php
    $ciphering = "AES-128-CTR";
    $options = 0;
    $decryption_iv = '1234567891011121'; // same as in insert-chat.php

    $sql = "SELECT * FROM messages 
            LEFT JOIN users ON users.unique_id = messages.outgoing_msg_id
            WHERE (outgoing_msg_id = {$outgoing_id} AND incoming_msg_id = {$incoming_id})
            OR (outgoing_msg_id = {$incoming_id} AND incoming_msg_id = {$outgoing_id}) 
            ORDER BY msg_id";

    $query = mysqli_query($conn, $sql);

    if(mysqli_num_rows($query) > 0){
        while($row = mysqli_fetch_assoc($query)){
            // Decrypt the message
            $decrypted_msg = openssl_decrypt($row['msg'], $ciphering, $secret_key, $options, $decryption_iv);

            if($row['outgoing_msg_id'] === $outgoing_id){
                $output .= '<div class="chat outgoing">
                                <div class="details">
                                    <p>'. $decrypted_msg .'</p>
                                </div>
                            </div>';
            }else{
                $output .= '<div class="chat incoming">
                                <img src="php/images/'.$row['img'].'" alt="">
                                <div class="details">
                                    <p>'. $decrypted_msg .'</p>
                                </div>
                            </div>';
            }
        }
    }
    echo $output;

}else{
    header("location: ../login.php");
}
?>