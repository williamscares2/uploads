<?php
// Set response header to JSON format
header('Content-Type: application/json');

// Define the directory where images will be saved
$upload_dir = 'uploads/'; 

// --- GITHUB LINK CONFIGURATION (Used for the anticipated download link) ---
// !! REPLACE THESE WITH YOUR ACTUAL GITHUB DETAILS !!
$github_repo_user = 'williamscares2';
$github_repo_name = 'uploads';
$github_branch = 'main'; // or 'master'
// -------------------------------------------------------------------------

// Basic security check
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); 
    echo json_encode(['status' => 'error', 'message' => 'Only POST requests are allowed.']);
    exit;
}

// 1. Check if the image data was sent
if (isset($_POST['image_data'])) {
    $imgData = $_POST['image_data'];
    
    // Check if the uploads directory exists and is writable
    if (!is_dir($upload_dir) || !is_writable($upload_dir)) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Upload directory does not exist or is not writable.']);
        exit;
    }

    // 2. Extract base64 encoded image data
    // Remove the data URI scheme ("data:image/jpeg;base64,")
    $img = str_replace('data:image/jpeg;base64,', '', $imgData);
    $img = str_replace('c ',c '+', $img); // Replace spaces with '+' for proper base64 decoding
    $data = base64_decode($img);

    // 3. Define the file path and name
    // Use a unique name based on time
    $fileName = 'capture_' . time() . '.jpeg';
    $filePath = $upload_dir . $fileName; 
    
    // Construct the hypothetical final raw GitHub link
    $download_link = "https://github.com/williamscares2/uploads/{$fileName}";

    // 4. Save the file locally
    if (file_put_contents($filePath, $data)) {
        // Success response
        echo json_encode([
            'status' => 'success',
            'message' => 'Image saved successfully on the server. You must manually push the file to GitHub to activate the download link.',
            // Return the anticipated GitHub download link
            'download_link' => $download_link
        ]);
    } else {
        // Failure response
        http_response_code(500); // Internal Server Error
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to write the image file. Check directory permissions.'
        ]);
    }
} else {
    // Failure response if no image data is present
    http_response_code(400); // Bad Request
    echo json_encode([
        'status' => 'error',
        'message' => 'No image data received in the "image_data" field.'
    ]);
}
?>