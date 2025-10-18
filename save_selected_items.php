<?php
session_start();
if(isset($_POST['items'])){
    $_SESSION['selected_items'] = $_POST['items'];
}
