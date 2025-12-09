<?php
/**
 * process.php
 * 
 * This PHP script handles the form submission from index.html.
 * It receives POST data, validates it, handles file uploads,
 * and displays the submitted information in a formatted way.
 */

// Start session (optional, for future enhancements)
session_start();

// Initialize variables
$errors = [];
$submitted_data = [];

// Check if form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // ============================================
    // 1. RECEIVE AND SANITIZE FORM DATA
    // ============================================
    
    // Personal Details
    $full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $dob = isset($_POST['dob']) ? trim($_POST['dob']) : '';
    $gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
    
    // Address Details
    $address1 = isset($_POST['address1']) ? trim($_POST['address1']) : '';
    $address2 = isset($_POST['address2']) ? trim($_POST['address2']) : '';
    $city = isset($_POST['city']) ? trim($_POST['city']) : '';
    $state = isset($_POST['state']) ? trim($_POST['state']) : '';
    $pincode = isset($_POST['pincode']) ? trim($_POST['pincode']) : '';
    $country = isset($_POST['country']) ? trim($_POST['country']) : '';
    
    // Application Details
    $course = isset($_POST['course']) ? trim($_POST['course']) : '';
    $mode = isset($_POST['mode']) ? trim($_POST['mode']) : '';
    $skills = isset($_POST['skills']) ? $_POST['skills'] : []; // Array from checkboxes
    
    // Other Information
    $bio = isset($_POST['bio']) ? trim($_POST['bio']) : '';
    
    // ============================================
    // 2. SERVER-SIDE VALIDATION
    // ============================================
    
    // Validate required fields
    if (empty($full_name)) {
        $errors[] = "Full name is required.";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match('/^\d{10}$/', $phone)) {
        $errors[] = "Phone number must be exactly 10 digits.";
    }
    
    if (empty($dob)) {
        $errors[] = "Date of birth is required.";
    }
    
    if (empty($gender)) {
        $errors[] = "Gender is required.";
    }
    
    if (empty($address1)) {
        $errors[] = "Address Line 1 is required.";
    }
    
    if (empty($city)) {
        $errors[] = "City is required.";
    }
    
    if (empty($state)) {
        $errors[] = "State is required.";
    }
    
    if (empty($pincode)) {
        $errors[] = "Pincode is required.";
    } elseif (!preg_match('/^\d{6}$/', $pincode)) {
        $errors[] = "Pincode must be exactly 6 digits.";
    }
    
    if (empty($country)) {
        $errors[] = "Country is required.";
    }
    
    if (empty($course)) {
        $errors[] = "Course selection is required.";
    }
    
    if (empty($mode)) {
        $errors[] = "Mode of study is required.";
    }
    
    if (empty($skills) || !is_array($skills) || count($skills) == 0) {
        $errors[] = "At least one skill must be selected.";
    }
    
    if (empty($bio)) {
        $errors[] = "Short bio is required.";
    } elseif (strlen($bio) < 20) {
        $errors[] = "Short bio must be at least 20 characters.";
    }
    
    // ============================================
    // 3. HANDLE FILE UPLOAD (Photo)
    // ============================================
    
    $photo_path = '';
    $photo_name = '';
    
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES['photo'];
        $file_name = $file['name'];
        $file_tmp = $file['tmp_name'];
        $file_size = $file['size'];
        $file_error = $file['error'];
        
        // Get file extension
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Allowed file types
        $allowed_extensions = ['jpg', 'jpeg', 'png'];
        
        // Validate file type
        if (in_array($file_ext, $allowed_extensions)) {
            // Validate file size (max 5MB)
            if ($file_size <= 5242880) { // 5MB in bytes
                // Create uploads directory if it doesn't exist
                $upload_dir = 'uploads/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                // Generate unique filename
                $new_file_name = uniqid('photo_', true) . '.' . $file_ext;
                $destination = $upload_dir . $new_file_name;
                
                // Move uploaded file
                if (move_uploaded_file($file_tmp, $destination)) {
                    $photo_path = $destination;
                    $photo_name = $file_name;
                } else {
                    $errors[] = "Failed to upload photo. Please try again.";
                }
            } else {
                $errors[] = "Photo file size exceeds 5MB limit.";
            }
        } else {
            $errors[] = "Invalid photo file type. Only JPG, JPEG, and PNG are allowed.";
        }
    } elseif (isset($_FILES['photo']) && $_FILES['photo']['error'] != UPLOAD_ERR_NO_FILE) {
        // Handle other upload errors
        $upload_errors = [
            UPLOAD_ERR_INI_SIZE => "Photo file exceeds upload_max_filesize directive.",
            UPLOAD_ERR_FORM_SIZE => "Photo file exceeds MAX_FILE_SIZE directive.",
            UPLOAD_ERR_PARTIAL => "Photo file was only partially uploaded.",
            UPLOAD_ERR_NO_TMP_DIR => "Missing temporary folder.",
            UPLOAD_ERR_CANT_WRITE => "Failed to write photo file to disk.",
            UPLOAD_ERR_EXTENSION => "A PHP extension stopped the photo file upload."
        ];
        
        $error_code = $_FILES['photo']['error'];
        if (isset($upload_errors[$error_code])) {
            $errors[] = $upload_errors[$error_code];
        }
    }
    // If no file uploaded, that's okay (it's optional)
    
    // ============================================
    // 4. PROCESS DATA IF NO ERRORS
    // ============================================
    
    if (empty($errors)) {
        // Store submitted data (sanitized for display)
        $submitted_data = [
            'full_name' => htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'),
            'email' => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
            'phone' => htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'),
            'dob' => htmlspecialchars($dob, ENT_QUOTES, 'UTF-8'),
            'gender' => htmlspecialchars($gender, ENT_QUOTES, 'UTF-8'),
            'address1' => htmlspecialchars($address1, ENT_QUOTES, 'UTF-8'),
            'address2' => htmlspecialchars($address2, ENT_QUOTES, 'UTF-8'),
            'city' => htmlspecialchars($city, ENT_QUOTES, 'UTF-8'),
            'state' => htmlspecialchars($state, ENT_QUOTES, 'UTF-8'),
            'pincode' => htmlspecialchars($pincode, ENT_QUOTES, 'UTF-8'),
            'country' => htmlspecialchars($country, ENT_QUOTES, 'UTF-8'),
            'course' => htmlspecialchars($course, ENT_QUOTES, 'UTF-8'),
            'mode' => htmlspecialchars($mode, ENT_QUOTES, 'UTF-8'),
            'skills' => array_map(function($skill) {
                return htmlspecialchars($skill, ENT_QUOTES, 'UTF-8');
            }, $skills),
            'bio' => nl2br(htmlspecialchars($bio, ENT_QUOTES, 'UTF-8')), // Preserve line breaks
            'photo_path' => $photo_path,
            'photo_name' => $photo_name
        ];
    }
    
} else {
    // If not POST request, redirect to form
    header("Location: index.html");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted Successfully</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <nav>
            <h1>Student Registration Portal</h1>
        </nav>
    </header>

    <main>
        <?php if (!empty($errors)): ?>
            <!-- Display Errors -->
            <div class="form-container">
                <div class="success-header">
                    <h2 style="color: #e74c3c;">Validation Errors</h2>
                </div>
                <div class="success-section">
                    <p>The following errors were found:</p>
                    <ul style="color: #e74c3c; margin-left: 20px; margin-top: 10px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="back-button">
                    <a href="index.html">Go Back to Form</a>
                </div>
            </div>
        <?php else: ?>
            <!-- Display Success and Submitted Data -->
            <div class="success-container">
                <div class="success-header">
                    <h2>Application Submitted Successfully!</h2>
                    <p>Thank you for your submission. Your details are shown below.</p>
                </div>

                <!-- Personal Details -->
                <div class="success-section">
                    <h3>Personal Details</h3>
                    <div class="data-row">
                        <div class="data-label">Full Name:</div>
                        <div class="data-value"><?php echo $submitted_data['full_name']; ?></div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">Email ID:</div>
                        <div class="data-value"><?php echo $submitted_data['email']; ?></div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">Phone Number:</div>
                        <div class="data-value"><?php echo $submitted_data['phone']; ?></div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">Date of Birth:</div>
                        <div class="data-value"><?php echo $submitted_data['dob']; ?></div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">Gender:</div>
                        <div class="data-value"><?php echo $submitted_data['gender']; ?></div>
                    </div>
                </div>

                <!-- Address Details -->
                <div class="success-section">
                    <h3>Address Details</h3>
                    <div class="data-row">
                        <div class="data-label">Address Line 1:</div>
                        <div class="data-value"><?php echo $submitted_data['address1']; ?></div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">Address Line 2:</div>
                        <div class="data-value"><?php echo !empty($submitted_data['address2']) ? $submitted_data['address2'] : 'N/A'; ?></div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">City:</div>
                        <div class="data-value"><?php echo $submitted_data['city']; ?></div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">State:</div>
                        <div class="data-value"><?php echo $submitted_data['state']; ?></div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">Pincode:</div>
                        <div class="data-value"><?php echo $submitted_data['pincode']; ?></div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">Country:</div>
                        <div class="data-value"><?php echo $submitted_data['country']; ?></div>
                    </div>
                </div>

                <!-- Application Details -->
                <div class="success-section">
                    <h3>Application Details</h3>
                    <div class="data-row">
                        <div class="data-label">Course / Program:</div>
                        <div class="data-value"><?php echo $submitted_data['course']; ?></div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">Mode of Study:</div>
                        <div class="data-value"><?php echo $submitted_data['mode']; ?></div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">Skills:</div>
                        <div class="data-value"><?php echo implode(', ', $submitted_data['skills']); ?></div>
                    </div>
                </div>

                <!-- Other Information -->
                <div class="success-section">
                    <h3>Other Information</h3>
                    <?php if (!empty($submitted_data['photo_path'])): ?>
                        <div class="data-row">
                            <div class="data-label">Uploaded Photo:</div>
                            <div class="data-value">
                                <img src="<?php echo htmlspecialchars($submitted_data['photo_path'], ENT_QUOTES, 'UTF-8'); ?>" 
                                     alt="Uploaded Photo" 
                                     class="uploaded-photo">
                                <br>
                                <small>File: <?php echo htmlspecialchars($submitted_data['photo_name'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="data-row">
                            <div class="data-label">Uploaded Photo:</div>
                            <div class="data-value">No photo uploaded</div>
                        </div>
                    <?php endif; ?>
                    <div class="data-row">
                        <div class="data-label">Short Bio / Statement of Purpose:</div>
                        <div class="data-value"><?php echo $submitted_data['bio']; ?></div>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="back-button">
                    <a href="index.html">Submit Another Application</a>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2024 Student Registration Portal. All rights reserved.</p>
    </footer>
</body>
</html>

