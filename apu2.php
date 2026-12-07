<?php
function e($teksti) {
    return htmlspecialchars($teksti, ENT_QUOTES, 'UTF-8');
}
function euro($summa) 
{
    return number_format($summa, 2, ',', ' ') . ' €';

}