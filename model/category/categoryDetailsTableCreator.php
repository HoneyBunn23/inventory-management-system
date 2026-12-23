<?php
	require_once('../../inc/config/constants.php');
	require_once('../../inc/config/db.php');
	require_once('categoryHelpers.php');
	
	// Get every category and count how many items are in each one.
	// LEFT JOIN keeps categories that have 0 items.
	$categorySql = 'SELECT category.categoryID, category.categoryName, category.description, category.status, COUNT(item.productID) AS itemCount
					FROM category
					LEFT JOIN item ON item.categoryID = category.categoryID
					GROUP BY category.categoryID, category.categoryName, category.description, category.status
					ORDER BY category.categoryID';
	$categoryStatement = $conn->prepare($categorySql);
	$categoryStatement->execute();
	
	$output = '<table id="categoryDetailsTable" class="table table-sm table-striped table-bordered table-hover" style="width:100%; cursor:pointer;">
				<thead>
					<tr>
						<th>Category ID</th>
						<th>Category Name</th>
						<th>Description</th>
						<th>Status</th>
						<th>No. of Items</th>
					</tr>
				</thead>
				<tbody>';
	
	// Create table rows from the selected data
	while($row = $categoryStatement->fetch(PDO::FETCH_ASSOC)){
		$output .= '<tr>' .
						'<td>' . categoryEscape($row['categoryID']) . '</td>' .
						'<td>' . categoryEscape($row['categoryName']) . '</td>' .
						'<td>' . categoryEscape($row['description']) . '</td>' .
						'<td>' . categoryEscape($row['status']) . '</td>' .
						'<td>' . categoryEscape($row['itemCount']) . '</td>' .
					'</tr>';
	}
	
	$categoryStatement->closeCursor();
	
	$output .= '</tbody>
				</table>';
	echo $output;
?>