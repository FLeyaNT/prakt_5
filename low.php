<?php

if (isset($_GET['Submit'])) {

	$id = filter_var(
		$_GET['id'] ?? null,
		FILTER_VALIDATE_INT,
		['options' => ['min_range' => 1]]
	);

	if ($id === false) {
		http_response_code(400);
		$html .= '<pre>Enter a positive integer user ID.</pre>';
		return;
	}

	$sql = "SELECT first_name, last_name FROM users WHERE user_id = ?";

	switch ($_DVWA['SQLI_DB']) {
		case MYSQL:
			try {
				$stmt = $GLOBALS["___mysqli_ston"]->prepare($sql);
				$stmt->bind_param("i", $id);
				$stmt->execute();
				$stmt->store_result();
			} catch (Exception $e) {
				print "There was an error.";
				exit;
			}

			$exists = $stmt->num_rows > 0;
			$stmt->close();
			break;

		case SQLITE:
			global $sqlite_db_connection;

			$stmt = $sqlite_db_connection->prepare($sql);
			$stmt->bindValue(1, $id, SQLITE3_INTEGER);

			$result = $stmt->execute();

			$exists = $result->fetchArray(SQLITE3_NUM) !== false;

			$result->finalize();
			$stmt->close();

			break;
	}

	if ($exists) {
		$html .= '<pre>User ID exists in the database.</pre>';
	} else {
		header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');

		$html .= '<pre>User ID is MISSING from the database.</pre>';
	}

}

?>