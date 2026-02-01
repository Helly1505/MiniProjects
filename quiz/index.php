<!DOCTYPE html>
<html>
<head>
<title>Simple Quiz</title>
<style>
body {font-family: Arial; background:#f8f9fa; margin:30px;}
h2 {text-align:center;}
form {
  width: 60%;
  margin: auto;
  background: #fff;
  padding: 20px;
  border-radius: 6px;
  box-shadow: 0 0 5px rgba(0,0,0,0.1);
}
.question {margin-bottom: 15px;}
button {
  background: #007bff;
  color: white;
  border: none;
  padding: 8px 14px;
  border-radius: 4px;
  cursor: pointer;
}
button:hover {background: #0056b3;}
</style>
</head>
<body>

<h2>PHP Quiz Application</h2>

<form action="result.php" method="POST">

  <div class="question">
    <p><b>1. What does HTML stand for?</b></p>
    <input type="radio" name="q1" value="a"> Hyper Text Markup Language<br>
    <input type="radio" name="q1" value="b"> Home Tool Markup Language<br>
    <input type="radio" name="q1" value="c"> Hyperlinks and Text Markup Language<br>
  </div>

  <div class="question">
    <p><b>2. Which language runs in a web browser?</b></p>
    <input type="radio" name="q2" value="a"> Python<br>
    <input type="radio" name="q2" value="b"> Java<br>
    <input type="radio" name="q2" value="c"> JavaScript<br>
  </div>

  <div class="question">
    <p><b>3. What does CSS stand for?</b></p>
    <input type="radio" name="q3" value="a"> Computer Style Sheets<br>
    <input type="radio" name="q3" value="b"> Cascading Style Sheets<br>
    <input type="radio" name="q3" value="c"> Creative Style System<br>
  </div>

  <div class="question">
    <p><b>4. Which tag is used to define a hyperlink in HTML?</b></p>
    <input type="radio" name="q4" value="a"> &lt;link&gt;<br>
    <input type="radio" name="q4" value="b"> &lt;a&gt;<br>
    <input type="radio" name="q4" value="c"> &lt;href&gt;<br>
  </div>

  <div class="question">
    <p><b>5. PHP is a ___ language.</b></p>
    <input type="radio" name="q5" value="a"> Client-side<br>
    <input type="radio" name="q5" value="b"> Server-side<br>
    <input type="radio" name="q5" value="c"> Markup<br>
  </div>

  <div style="text-align:center;">
    <button type="submit">Submit Quiz</button>
  </div>
</form>

</body>
</html>
