<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Contact</title>
    <link rel="stylesheet" type="text/css" href="main.css">
    <script type="text/javascript" src="main.js"></script>
</head>
<body>
    <h1>Contact</h1>
    <form name="contact" action="contact.php" onsubmit="return check();" method="post">
        <div>
            <label><input type="text" id="name" name="name" size="20" maxlength="40">Name (minimum 5 characters): </label>
            <br/>
            <label><input type="text" id="email" name="email" size="30" maxlength="40">E-mail (required): </label>
            <br/>
            <label> <textarea id="textarea" name="textarea" cols="40" rows="10"></textarea> Message (required): </label>
            <br/>
            <input id="send" type="submit" value="Send">
            <button onclick="check();" type="button">Check</button>
        </div>
    </form>
<?php
	try {
		// Connecting
		$pdo = new PDO('mysql:host=localhost;dbname=databaselesson', 'root', '',array(PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION));
		$pdo->query('SET NAMES utf8 COLLATE utf8_general_ci');
		$statement = "Select id, first_name From users Where id<10";
		$result = $pdo->query($statement);
	}
	catch (PDOException $e) {
		echo "Error: ".$e->getMessage();
	}      
?>
</body>
</html>
