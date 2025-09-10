<?php

    showNow();
    echo("\n");
    showStringDate("May 29 2003");
    echo("\n");
    showStringDate("1/21/1823");
    echo("\n");
    showFouthOfJuly();
    echo("\n");
    addThirtyDaysBySeconds();
    echo("\n");
    addOneYearRelative();
    echo("\n");
    showCentralTime();

    function showNow(){
        $now = time();
        echo("Raw timestamp: $now\n");
        echo("Formatted date: " . date('m-d-Y h:i') . "\n");
    }

    function showStringDate($str){
        $stringTimeStamp = strtotime($str);
        echo("Raw timestamp: $stringTimeStamp\n");
        echo("Formatted date: " . date('m-d-Y h:i', $stringTimeStamp) . "\n");
    }

    function showFouthOfJuly(){
        $fourth = mktime(9, 0, 0, 7, 4, 2026);
        echo("Formatted date: " . date('M d Y h:i A', $fourth) . "\n");
    }

    function addThirtyDaysBySeconds(){
        $totalSeconds = 30*24*60*60;
        $futureTimeStamp = time() + $totalSeconds;
        echo("Formatted date: " . date('m-d-Y h:i:s', $futureTimeStamp) . "\n");
    }

    function addOneYearRelative(){
        $futureTimeStamp = strtotime("+1 year");
        echo("Formatted date: " . date('m-d-Y h:i', $futureTimeStamp) . "\n");
    }

    function showCentralTime(){
        echo(date('m-d-Y h:i:s') . "\n");
        date_default_timezone_set("America/Chicago");
        echo(date('m-d-Y h:i:s') . "\n");
    }
?>