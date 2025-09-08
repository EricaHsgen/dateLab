<?php

    showNow();

    function showNow(){
        $now = time();
        echo("Raw timestamp: $now\n");
        echo("Formatted date: " . date("jS \of F Y h:i:s A", $now) . "\n");
    }
?>