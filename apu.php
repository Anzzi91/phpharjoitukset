<?php

function tarkista($teksti){
    return htmlspecialchars($teksti);
}


function euro($summa)
{
    return number_format($summa, 2, ',', ' ') . ' €';
}
?>