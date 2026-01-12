<?php
$text = 'Holy angel university';
$name = 'Alexa magtoto sanchez';
$rmv = ' Hello wassup yow ';
$nine = 'Heart to heart';
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Built-in Functions</title>
        <link href = "css/styles.css" rel = "stylesheet"> 
    </head>
    <body>
        <h1>Changing the Case of Characters</h1>
        <table>
            <tr>
                <td><b>Lowercase</b></td>
                <td><?= strtolower($text) ?></td>
            </tr>
            <tr>
                <td><b>Uppercase</b></td>
                <td><?= strtoupper($text) ?></td>
            </tr>
            <tr>
                <td><b>Capitalize</b></td>
                <td><?= ucwords($text) ?></td>
            </tr>
        </table>
        <h1>Counting Characters and Words</h1>
        <table>
            <tr>
                <td><b>Number of Characters</b></td>
                <td><?= strlen($name) ?></td>
            </tr>
            <tr>
                <td><b>Number of Words</b></td>
                <td><?= str_word_count($name) ?></td>
            </tr>
        </table>
        <h1>Removing and Replacing Characters</h1>
        <table>
            <tr>
                <td><b>Remove whitespaces from left</b></td>
                <td><?= ltrim($rmv, '') ?></td>
            </tr>
            <tr>
                <td><b>Remove whitespaces from right</b></td>
                <td><?= rtrim($rmv, '') ?></td>
            </tr>
            <tr>
                <td><b>Remove whitespaces from left and right</b></td>
                <td><?= trim($rmv, '') ?></td>
            </tr>
            <tr>
                <td><b>String replace</b></td>
                <td><?= str_replace('wassup', 'hey', $rmv) ?></td>
            </tr>
            <tr>
                <td><b>String ireplace</b></td>
                <td><?= str_ireplace('HELLO', 'hi', $rmv)?></td>
            </tr>
            <tr>
                <td><b>String Repeat</b></td>
                <td><?= str_repeat($rmv, 2) ?></td>
            </tr>
        </table>
        <h1>Other Built-in Functions</h1>
        <table>
            <tr>
                <td><b>First match (case-sensitive):</b></td>
                <td><?= strpos($nine, 'he') ?></td>
            </tr>
            <tr>
                <td><b>First match (not case-sensitive):</b></td>
                <td><?= stripos($nine, 'rt', 5)?></td>
            </tr>
            <tr>
                <td><b>Last match (case-sensitive):</b></td>
                <td><?= strrpos($nine, 'He')?></td>
            </tr>
            <tr>
                <td><b>Last match (not case-sensitive):</b></td>
                <td><?= strripos($nine, 'He')?></td>
            </tr>
            <tr>
                <td><b>Text after first match (case-sensitive):</b></td>
                <td><?= strstr($nine, 'he')?></td>
            </tr>
            <tr>
                <td><b>Text after first match (not case-sensitive):</b></td>
                <td><?= stristr($nine, 'he')?></td>
            </tr>
            <tr>
                <td><b>Text between two positions:</b></td>
                <td><?= substr($nine, 6, 2)?></td>
            </tr>
                <td><b>Round:</b></td>
                <td><?= round(7156.81246) ?></td>
            </tr>
            <tr>
                <td><b>Round to 2 decimal places:</b></td>
                <td><?= round(7156.81246, 2) ?></td>
            </tr>
        </table>
    </body>
</html>