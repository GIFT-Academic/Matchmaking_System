<?php
session_start();
include 'connection.php'; // Include your database connection file

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "User not logged in.";
    exit();
}

// Retrieve the user ID from the session
$userId = $_SESSION['user_id'];

// Function to handle file upload
function uploadImage($file) {
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is an actual image
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return false;
    }

    // Allow certain file formats
    if (!in_array($imageFileType, ["jpg", "png", "jpeg", "gif"])) {
        return false;
    }

    // Check if file already exists
    if (file_exists($targetFile)) {
        return false;
    }

    // Check file size (5MB max)
    if ($file["size"] > 5000000) {
        return false;
    }

    // Attempt to move the uploaded file
    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        return $targetFile;
    } else {
        return false;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Retrieve form data
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $phoneNumber = $_POST['phoneNumber'];
    $maritalStatus = $_POST['maritalStatus'];
    $religion = $_POST['religion'];
    $caste = $_POST['caste'];
    $height = $_POST['height'];
    $profileStatus = 'inactive';
    $sect = $_POST['sect'];
    $mothername = $_POST['mothername'];
    $fathername = $_POST['fathername'];

    // Handle image upload
    $image = uploadImage($_FILES['image']);
    if ($image === false) {
        echo "Image upload failed.";
        exit();
    }

    $propertyName = $_POST['propertyName'];
    $propertySize = $_POST['propertySize'];
    $prize = $_POST['prize'];
    $location = $_POST['location'];

    $qualification = $_POST['qualification'];
    $studyAchievements = $_POST['studyAchievements'];

    $noOfSiblings = $_POST['noOfSiblings'];
    $noOfMarriedPerson = $_POST['noOfMarriedPerson'];
    $fatherOccupation = $_POST['fatherOccupation'];
    $motherOccupation = $_POST['motherOccupation'];

    $jobTitle = $_POST['jobTitle'];
    $income = $_POST['income'];
    $designation = $_POST['designation'];

    // Start transaction
    $connection->begin_transaction();

    try {
        // Update User table
        $stmt = $connection->prepare("UPDATE User SET religion = ?, caste = ?, height = ?, address = ?, age = ?, name = ?, image = ?, gender = ?, phoneNumber = ?, maritalStatus = ?, profileStatus = ?, sect = ?, mothername = ?, fathername = ?, username = ? WHERE userId = ?");
        $stmt->bind_param("sssssssssssssssi", $religion, $caste, $height, $address, $age, $name, $image, $gender, $phoneNumber, $maritalStatus, $profileStatus, $sect, $mothername, $fathername, $name, $userId);
        $stmt->execute();
        $stmt->close();



        // Insert into PropertyDetails
        $stmt = $connection->prepare("INSERT INTO PropertyDetails (propertyName, propertySize, prize, location, userId) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsdi", $propertyName, $propertySize, $prize, $location, $userId);
        $stmt->execute();
        $stmt->close();

        // Insert into EducationalInformation
        $stmt = $connection->prepare("INSERT INTO EducationalInformation (studyAchievements, qualification, userId) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $studyAchievements, $qualification, $userId);
        $stmt->execute();
        $stmt->close();

        // Insert into FamilyDetails
        $stmt = $connection->prepare("INSERT INTO FamilyDetails (noOfSiblings, noOfMarriedPerson, fatherOccupation, motherOccupation, userId) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $noOfSiblings, $noOfMarriedPerson, $fatherOccupation, $motherOccupation, $userId);
        $stmt->execute();
        $stmt->close();

        // Insert into JobDetails
        $stmt = $connection->prepare("INSERT INTO JobDetails (jobTitle, income, designation, userId) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdsi", $jobTitle, $income, $designation, $userId);
        $stmt->execute();
        $stmt->close();

        // Commit transaction
        $connection->commit();

        // Redirect to profile page
        header("Location: profile.php");
        exit();

    } catch (Exception $e) {
        // Rollback transaction on error
        $connection->rollback();
        echo "Error: " . $e->getMessage();
    }

    // Close connection
    $connection->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Information</title>
    <link rel="stylesheet" href="styleForAccCreation.css">
</head>
<body>
    <form id="multiStepForm" method="POST" enctype="multipart/form-data">   
        
        <!-- Personal Details -->
        <h2>Personal Details</h2>
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" required>
        
        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="other">Other</option>
        </select>
        
        <label for="age">Age:</label>
        <input type="number" id="age" name="age" required>
        
        <label for="address">Address:</label>
        <input type="text" id="address" name="address" required>
        
        <label for="phoneNumber">Phone Number:</label>
        <input type="text" id="phoneNumber" name="phoneNumber" required>
        
        <label for="maritalStatus">Marital Status:</label>
        <input type="text" id="maritalStatus" name="maritalStatus">
        
        <label for="religion">Religion:</label>
        <input type="text" id="religion" name="religion">
        
        <label for="caste">Caste:</label>
        <input type="text" id="caste" name="caste">
        
        <label for="height">Height:</label>
        <input type="text" id="height" name="height">
        
        <label for="sect">Sect:</label>
        <input type="text" id="sect" name="sect">
        
        <label for="mothername">Mother's Name:</label>
        <input type="text" id="mothername" name="mothername">
        
        <label for="fathername">Father's Name:</label>
        <input type="text" id="fathername" name="fathername">
        
         <label for="image">Profile Image:</label>
        <input type="file" id="image" name="image" accept="image/*">
        <!-- Property Details -->
        <h2>Property Details</h2>
        <label for="propertyName">Property Name:</label>
        <input type="text" id="propertyName" name="propertyName">
        
        <label for="propertySize">Property Size:</label>
        <input type="text" id="propertySize" name="propertySize">
        
        <label for="prize">Prize:</label>
        <input type="text" id="prize" name="prize">
        
        <label for="location">Location:</label>
        <input type="text" id="location" name="location">
        
        <!-- Educational Information -->
        <h2>Educational Information</h2>
        <label for="qualification">Qualification:</label>
        <input type="text" id="qualification" name="qualification">
        
        <label for="studyAchievements">Study Achievements:</label>
        <input type="text" id="studyAchievements" name="studyAchievements">

        <!-- Job Details -->
        <h2>Job Details</h2>
        <label for="jobTitle">Job Title:</label>
        <input type="text" id="jobTitle" name="jobTitle" required>

        <label for="income">Income:</label>
        <input type="number" step="0.01" id="income" name="income" required>

        <label for="designation">Designation:</label>
        <input type="text" id="designation" name="designation" required>
        
        <!-- Family Details -->
        <h2>Family Details</h2>
        <label for="noOfSiblings">Number of Siblings:</label>
        <input type="number" id="noOfSiblings" name="noOfSiblings">
        
        <label for="noOfMarriedPerson">Number of Married Persons:</label>
        <input type="number" id="noOfMarriedPerson" name="noOfMarriedPerson">
        
        <label for="fatherOccupation">Father's Occupation:</label>
        <input type="text" id="fatherOccupation" name="fatherOccupation">
        
        <label for="motherOccupation">Mother's Occupation:</label>
        <input type="text" id="motherOccupation" name="motherOccupation">
        
        <button type="submit">Submit</button>
    </form>
</body>
</html>
