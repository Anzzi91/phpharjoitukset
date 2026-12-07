<?php

require 'varasto.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
        $tuotteet = lueTuotteet();
        $nro = (int)($_POST['nro'] ?? -1);

        if(isset($tuotteet[$nro])) 
            {unset($tuotteet[$nro]);
            tallennaTuotteet($tuotteet);
            }
    }

    header('Location: tuotteet.php');
    exit;