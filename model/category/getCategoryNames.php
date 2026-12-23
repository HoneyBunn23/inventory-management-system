<?php
	// Builds the <option> list for the Category dropdown in the Item form.
	// Used in two ways:
	//   1. included inside index.php when the page loads
	//   2. called by category.js to reload the dropdown after a category changes
	// __DIR__ makes the paths work in both cases.
	require_once(__DIR__ . '/../../inc/config/constants.php');
	require_once(__DIR__ . '/../../inc/config/db.php');
	require_once(__DIR__ . '/categoryHelpers.php');

	$categoryNamesSql = 'SELECT categoryID, categoryName, status FROM category ORDER BY categoryName';
	$categoryNamesStatement = $conn->prepare($categoryNamesSql);
	$categoryNamesStatement->execute();

	// First option = item has no category
	echo '<option value="">-- No category --</option>';

	while($row = $categoryNamesStatement->fetch(PDO::FETCH_ASSOC)){
		$label = categoryEscape($row['categoryName']);
		// Show disabled categories clearly, so they are not picked by mistake
		if($row['status'] == 'Disabled'){
			$label .= ' (Disabled)';
		}
		echo '<option value="' . categoryEscape($row['categoryID']) . '">' . $label . '</option>';
	}
	$categoryNamesStatement->closeCursor();
?>