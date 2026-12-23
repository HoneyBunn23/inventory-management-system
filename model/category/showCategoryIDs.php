<?php
	require_once('../../inc/config/constants.php');
	require_once('../../inc/config/db.php');
	require_once('categoryHelpers.php');

	// Show suggestions while the user types in the Category ID box
	// (matches the ID or the name, e.g. typing "sport" finds "Sports Bags")
	if(isset($_POST['textBoxValue'])){
		$searchText = '%' . trim($_POST['textBoxValue']) . '%';

		$sql = 'SELECT categoryID, categoryName FROM category WHERE categoryID LIKE :idText OR categoryName LIKE :nameText ORDER BY categoryID';
		$stmt = $conn->prepare($sql);
		$stmt->execute(['idText' => $searchText, 'nameText' => $searchText]);
		$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

		if(count($rows) > 0){
			$output = '<ul class="list-unstyled suggestionsList" id="categoryDetailsCategoryIDSuggestionsList">';
			foreach($rows as $row){
				$output .= '<li data-id="' . categoryEscape($row['categoryID']) . '">' . categoryEscape($row['categoryID']) . ' - ' . categoryEscape($row['categoryName']) . '</li>';
			}
			$output .= '</ul>';
			echo $output;
		}
	}
?>