<?php
	require_once('../../inc/config/constants.php');
	require_once('../../inc/config/db.php');

	// Send back one category's details so the form can be filled in
	if(isset($_POST['categoryDetailsCategoryID'])){

		$categoryID = trim($_POST['categoryDetailsCategoryID']);

		$categorySql = 'SELECT categoryID, categoryName, description, status FROM category WHERE categoryID = :categoryID';
		$categoryStatement = $conn->prepare($categorySql);
		$categoryStatement->execute(['categoryID' => $categoryID]);
		$row = $categoryStatement->fetch(PDO::FETCH_ASSOC);

		// Empty object {} means the category was not found
		echo json_encode($row === false ? new stdClass() : $row, JSON_INVALID_UTF8_SUBSTITUTE);
	}
?>