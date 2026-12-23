<?php
	require_once('../../inc/config/constants.php');
	require_once('../../inc/config/db.php');
	require_once('categoryHelpers.php');

	// Run only when the Update button sends data
	if(isset($_POST['categoryDetailsCategoryID'])){

		$categoryID = trim($_POST['categoryDetailsCategoryID']);
		$categoryName = trim($_POST['categoryDetailsCategoryName'] ?? '');
		$description = trim($_POST['categoryDetailsDescription'] ?? '');
		$status = $_POST['categoryDetailsStatus'] ?? 'Active';

		// 1. We need the Category ID to know which category to update
		if($categoryID == '' || filter_var($categoryID, FILTER_VALIDATE_INT) === false){
			categoryResponse(false, 'Please enter the Category ID to update that category. You can click a row in the table below to load it.');
		}

		// 2. Category name is mandatory and must fit in the column
		if($categoryName == ''){
			categoryResponse(false, 'Please enter all fields marked with a (*)');
		}
		if(strlen($categoryName) > 100){
			categoryResponse(false, 'Category name is too long. Please use 100 characters or less.');
		}

		// 3. Status can only be Active or Disabled
		if($status != 'Active' && $status != 'Disabled'){
			$status = 'Active';
		}

		// 4. The category must exist in the database
		$existSql = 'SELECT categoryID FROM category WHERE categoryID = :categoryID';
		$existStatement = $conn->prepare($existSql);
		$existStatement->execute(['categoryID' => $categoryID]);
		if($existStatement->fetch(PDO::FETCH_ASSOC) === false){
			categoryResponse(false, 'Category ID does not exist in DB. Therefore, update not possible.');
		}

		// 5. The new name must not be used by ANOTHER category
		$checkSql = 'SELECT categoryID FROM category WHERE LOWER(categoryName) = LOWER(:categoryName) AND categoryID <> :categoryID';
		$checkStatement = $conn->prepare($checkSql);
		$checkStatement->execute(['categoryName' => $categoryName, 'categoryID' => $categoryID]);
		if($checkStatement->fetch(PDO::FETCH_ASSOC) !== false){
			categoryResponse(false, 'Another category already uses this name. Please use a different name.');
		}

		// 6. All checks passed. Update the category
		$updateSql = 'UPDATE category SET categoryName = :categoryName, description = :description, status = :status WHERE categoryID = :categoryID';
		$updateStatement = $conn->prepare($updateSql);
		$updateStatement->execute(['categoryName' => $categoryName, 'description' => $description, 'status' => $status, 'categoryID' => $categoryID]);

		categoryResponse(true, 'Category details updated.');
	}
?>