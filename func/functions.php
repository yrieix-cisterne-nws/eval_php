<?php

function couleurnote($note) {
    if ($note >= 4) {
        return "#00ee73";
    } elseif ($note >= 2.5 && $note < 4) {
        return "#FFA500";
    } else {
        return "#FF0000";
    }
}

function genererEtoiles($note) {
    $etoiles = "";
    for ($i = 0; $i < 5; $i++) {
        if ($note >= 1) {
            $etoiles .= "★";
        } elseif ($note >= 0.5) {
            $etoiles .= "⯪";
        
        } else {
            $etoiles .= "☆";
        }
        $note--;
    }
    return $etoiles;
}
?>