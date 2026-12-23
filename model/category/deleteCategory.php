<?php
	require_once('../../inc/config/constants.php');
	require_once('../../inc/config/db.php');
	require_once('categoryHelpers.php');

	// Run only when the Delete button sends data
	if(isset($_POST['categoryDetailsCategoryID'])){

		$categoryID = trim($_POST['categoryDetailsCategoryID']);

		// 1. We need a valid Category ID
		if($categoryID == '' || filter_var($categoryID, FILTER_VALIDATE_INT) === false){
			categoryResponse(false, 'Please enter the Category ID of the category you want to delete.');
		}

		// 2. The category must exist in the database
		$existSql = 'SELECT categoryName FROM category WHERE categoryID = :categoryID';
		$existStatement = $conn->prepare($existSql);
		$existStatement->execute(['categoryID' => $categoryID]);
		$category = $existStatement->fetch(PDO::FETCH_ASSOC);
		if($category === false){
			categoryResponse(false, 'Category does not exist in DB. Therefore, can\'t delete.');
		}

		// 3. Do not delete a category that items are still using
		$itemCountSql = 'SELECT COUNT(*) FROM item WHERE categoryID = :categoryID';
		$itemCountStatement = $conn->prepare($itemCountSql);
		$itemCountStatement->execute(['categoryID' => $categoryID]);
		$itemCount = (int)$itemCountStatement->fetchColumn();
		if($itemCount > 0){
			categoryResponse(false, 'Can\'t delete <strong>' . categoryEscape($category['categoryName']) . '</strong> because ' . $itemCount . ' item(s) still use it. Move those items to another category first.');
		}

		// 4. Safe to delete
		$deleteSql = 'DELETE FROM category WHERE categoryID = :categoryID';
		$deleteStatement = $conn->prepare($deleteSql);
		$deleteStatement->execute(['categoryID' => $categoryID]);

		categoryResponse(true, 'Category deleted.');
	}
?>