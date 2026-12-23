<?php
	require_once('../../inc/config/constants.php');
	require_once('../../inc/config/db.php');
	require_once('categoryHelpers.php');

	// Run only when the Add Category button sends data
	if(isset($_POST['categoryDetailsCategoryName'])){

		$categoryName = trim($_POST['categoryDetailsCategoryName']);
		$description = trim($_POST['categoryDetailsDescription'] ?? '');
		$status = $_POST['categoryDetailsStatus'] ?? 'Active';

		// 1. Category name is mandatory
		if($categoryName == ''){
			categoryResponse(false, 'Please enter all fields marked with a (*)');
		}

		// 2. Category name must fit in the database column (100 characters)
		if(strlen($categoryName) > 100){
			categoryResponse(false, 'Category name is too long. Please use 100 characters or less.');
		}

		// 3. Status can only be Active or Disabled
		if($status != 'Active' && $status != 'Disabled'){
			$status = 'Active';
		}

		// 4. Category name must be unique (not case sensitive)
		$checkSql = 'SELECT categoryID FROM category WHERE LOWER(categoryName) = LOWER(:categoryName)';
		$checkStatement = $conn->prepare($checkSql);
		$checkStatement->execute(['categoryName' => $categoryName]);
		if($checkStatement->fetch(PDO::FETCH_ASSOC) !== false){
			categoryResponse(false, 'A category with this name already exists. Please use a different name.');
		}

		// 5. All checks passed. Insert the new category
		$insertSql = 'INSERT INTO category(categoryName, description, status) VALUES(:categoryName, :description, :status)';
		$insertStatement = $conn->prepare($insertSql);
		$insertStatement->execute(['categoryName' => $categoryName, 'description' => $description, 'status' => $status]);

		// Send back the new ID so it appears in the Category ID box
		categoryResponse(true, 'Category added to database.', ['categoryID' => $conn->lastInsertId()]);
	}
?>