<?php

session_start();

if(!isset($_SESSION['kayttaja']))
    {
        header('Location: kirjaudu.php');
        exit;
    }