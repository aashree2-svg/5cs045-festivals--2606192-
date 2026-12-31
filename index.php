<!DOCTYPE html>
<html>
<link rel="stylesheet" href="style.css">
<body>
<?php require 'connect.php';
?>
<h1>Festivals</h1>
<form>
  <label for="fname">Festival name:</label><br><br>
  <input type="text" id="fname" name="fname"><br><br>
  <label for="dname">Days:</label><br><br>
  <input type="number" id="dname" name="dname"><br><br>
  <label for="cid">City ID:</label><br><br>
  <input type="number" id="cid" name="cid"><br><br>
<button type="button">Submit!</button>
</form>
<table>
  <tr>
    <th>Festival</th>
    <th>Days</th>
    <th>Cities</th>
  </tr><br>
  <tr>
    <td>Dashain</td>
    <td>3 Days</td>
    <td>Kathmandu</td>
  </tr><br>
  <tr>
    <td>Yomari Punhi</td>
    <td>1 Day</td>
    <td>Bhaktapur</td>
  </tr>
</table>
</body>
</html>