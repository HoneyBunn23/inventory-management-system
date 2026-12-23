// =====================================================
// MANAGE CATEGORIES
// All the JavaScript for the Category tab.
// Loaded in index.php after scripts.js, so it can use the
// helper functions from scripts.js (searchTableCreator, showSuggestions, ...)
// =====================================================

// File paths of the PHP scripts used by this feature
var categoryDetailsTableCreatorFile = 'model/category/categoryDetailsTableCreator.php';
var showCategoryIDSuggestionsFile = 'model/category/showCategoryIDs.php';
var categoryNamesFile = 'model/category/getCategoryNames.php';


$(document).ready(function(){

	// Listen to the Add Category button
	$('#addCategory').on('click', function(){
		addCategory();
	});

	// Listen to the Update button in the category tab
	$('#updateCategoryDetailsButton').on('click', function(){
		updateCategory();
	});

	// Listen to the Delete button in the category tab
	$('#deleteCategoryButton').on('click', function(){
		// Confirm before deleting
		bootbox.confirm('Are you sure you want to delete this category?', function(result){
			if(result){
				deleteCategory();
			}
		});
	});

	// Show suggestions while typing in the Category ID box
	$('#categoryDetailsCategoryID').keyup(function(){
		showSuggestions('categoryDetailsCategoryID', showCategoryIDSuggestionsFile, 'categoryDetailsCategoryIDSuggestionsDiv');
	});

	// When a suggestion is clicked, load that category into the form
	$(document).on('click', '#categoryDetailsCategoryIDSuggestionsList li', function(){
		$('#categoryDetailsCategoryID').val($(this).data('id'));
		$('#categoryDetailsCategoryIDSuggestionsList').fadeOut();
		getCategoryDetailsToPopulate();
	});

	// When a row in the categories table is clicked, load it into the form
	$(document).on('click', '#categoryDetailsTable tbody tr', function(){
		var categoryID = $(this).find('td:first').text();
		// Ignore the "No data available" row
		if(/^\d+$/.test(categoryID)){
			$('#categoryDetailsCategoryID').val(categoryID);
			getCategoryDetailsToPopulate();
			$('html, body').animate({scrollTop: $('#v-pills-category').offset().top}, 300);
		}
	});

	// Clear button: the form resets itself, then we refresh the Status dropdown look
	$('#categoryClear').on('click', function(){
		setTimeout(function(){
			$('#categoryDetailsStatus').trigger('chosen:updated');
		}, 0);
	});

	// Item tab Clear button: also refresh the Category dropdown look
	$('#itemClear').on('click', function(){
		setTimeout(function(){
			$('#itemDetailsCategory').trigger('chosen:updated');
		}, 0);
	});

	// Every time the Category tab is opened, refresh the table
	// so the "No. of Items" column is up to date
	$('#v-pills-category-tab').on('shown.bs.tab', function(){
		categoryTableCreator();
	});

	// Load the categories table when the page opens
	categoryTableCreator();
});


// Load the categories table (uses searchTableCreator from scripts.js)
function categoryTableCreator(){
	searchTableCreator('categoryDetailsTableDiv', categoryDetailsTableCreatorFile, 'categoryDetailsTable');
}


// Reload the Category dropdown in the Item tab, keeping the current choice
function reloadItemCategoryDropdown(){
	var selectedCategory = $('#itemDetailsCategory').val();
	$('#itemDetailsCategory').load(categoryNamesFile, function(){
		$(this).val(selectedCategory);
		if($(this).val() === null){
			$(this).val('');
		}
		$(this).trigger('chosen:updated');
	});
}


// After any category change: refresh the category table, the item dropdown
// and the item tables (they show the category name)
function refreshCategoryViews(){
	categoryTableCreator();
	reloadItemCategoryDropdown();
	searchTableCreator('itemDetailsTableDiv', itemDetailsSearchTableCreatorFile, 'itemDetailsTable');
	reportsTableCreator('itemReportsTableDiv', itemReportsSearchTableCreatorFile, 'itemReportsTable');
}


// Show the message box returned by the PHP script
function showCategoryMessage(data){
	$('#categoryDetailsMessage').fadeIn();
	$('#categoryDetailsMessage').html(data.alertMessage);
}


// Call insertCategory.php to add a new category
function addCategory(){
	$.ajax({
		url: 'model/category/insertCategory.php',
		method: 'POST',
		dataType: 'json',
		data: {
			categoryDetailsCategoryName: $('#categoryDetailsCategoryName').val(),
			categoryDetailsDescription: $('#categoryDetailsDescription').val(),
			categoryDetailsStatus: $('#categoryDetailsStatus').val()
		},
		success: function(data){
			showCategoryMessage(data);
			if(data.success){
				// Show the new auto-generated ID
				$('#categoryDetailsCategoryID').val(data.categoryID);
				refreshCategoryViews();
			}
		},
		error: function(){
			$('#categoryDetailsMessage').html('<div class="alert alert-danger">Something went wrong. Please try again.</div>');
		}
	});
}


// Call updateCategoryDetails.php to update the category in the form
function updateCategory(){
	$.ajax({
		url: 'model/category/updateCategoryDetails.php',
		method: 'POST',
		dataType: 'json',
		data: {
			categoryDetailsCategoryID: $('#categoryDetailsCategoryID').val(),
			categoryDetailsCategoryName: $('#categoryDetailsCategoryName').val(),
			categoryDetailsDescription: $('#categoryDetailsDescription').val(),
			categoryDetailsStatus: $('#categoryDetailsStatus').val()
		},
		success: function(data){
			showCategoryMessage(data);
			if(data.success){
				refreshCategoryViews();
			}
		},
		error: function(){
			$('#categoryDetailsMessage').html('<div class="alert alert-danger">Something went wrong. Please try again.</div>');
		}
	});
}


// Call deleteCategory.php to delete the category in the form
function deleteCategory(){
	$.ajax({
		url: 'model/category/deleteCategory.php',
		method: 'POST',
		dataType: 'json',
		data: {
			categoryDetailsCategoryID: $('#categoryDetailsCategoryID').val()
		},
		success: function(data){
			showCategoryMessage(data);
			if(data.success){
				// Empty the form because that category is gone
				$('#categoryDetailsCategoryID').val('');
				$('#categoryDetailsCategoryName').val('');
				$('#categoryDetailsDescription').val('');
				$('#categoryDetailsStatus').val('Active').trigger('chosen:updated');
				refreshCategoryViews();
			}
		},
		error: function(){
			$('#categoryDetailsMessage').html('<div class="alert alert-danger">Something went wrong. Please try again.</div>');
		}
	});
}


// Get one category's details from the database and fill in the form
function getCategoryDetailsToPopulate(){
	$.ajax({
		url: 'model/category/populateCategoryDetails.php',
		method: 'POST',
		dataType: 'json',
		data: {
			categoryDetailsCategoryID: $('#categoryDetailsCategoryID').val()
		},
		success: function(data){
			if(data.categoryID){
				$('#categoryDetailsCategoryName').val(data.categoryName);
				$('#categoryDetailsDescription').val(data.description);
				$('#categoryDetailsStatus').val(data.status).trigger('chosen:updated');
			} else {
				$('#categoryDetailsMessage').fadeIn();
				$('#categoryDetailsMessage').html('<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert">&times;</button>Category ID not found.</div>');
			}
		}
	});
}
