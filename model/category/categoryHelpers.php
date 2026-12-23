<?php
	// =====================================================
	// Shared helper functions for the Manage Categories scripts
	// =====================================================

	// Build a Bootstrap alert box (same style as the rest of the system)
	function categoryAlert($type, $message){
		return '<div class="alert alert-' . $type . '"><button type="button" class="close" data-dismiss="alert">&times;</button>' . $message . '</div>';
	}

	// Send the result back to category.js as JSON, then stop the script
	// $success = true/false, $message = text for the alert box
	function categoryResponse($success, $message, $extra = []){
		$data = array_merge([
			'success' => $success,
			'alertMessage' => categoryAlert($success ? 'success' : 'danger', $message)
		], $extra);
		echo json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE);
		exit();
	}

	// Make text safe before showing it on the page
	// (stops someone from saving HTML or JavaScript as a category name)
	function categoryEscape($text){
		return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	}
?>