<?php
require 'connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pets Catagory</title>
    <link rel="stylesheet" href="style.css">
</head>
<form>
    <label for = "petName">Pet Name:</label><br>
        <input type = "text" id = "petName" name = "Pet Name"><br>
        <label for = "species">Species:</label><br>
            <input type = "text" id = "species" name = "Species"><br>
            <select name = "Species" id ="species">
                <option value ="dog">Dog</option>
                <option value ="cat">Cat</option>
                <button type="button">Click Me!</button>
</form>
<table>
  <tr>
    <th>Pet Name</th>
    <th>Species</th>
  </tr>
  <tr>
    <td>Bruno</td>
    <td>Dog</td>
  </tr>
  <tr>
    <td>Kitty</td>
    <td>Cat</td>
  </tr>
</table>
<html>


    