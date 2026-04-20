<?php
session_start();
require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = $_POST['first_name'] ?? '';
    $lastName = $_POST['last_name'] ?? '';
    $department = $_POST['department'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $hobbies = isset($_POST['hobbies']) ? implode(", ", $_POST['hobbies']) : '';
    $others = $_POST['others'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // If all information not included to say fill all info
    if (empty($firstName) || empty($lastName) || empty($department) || empty($gender) || empty($hobbies) || empty($username) || empty($password)) {
        $message = "<div class='alert alert-danger'>fill all info</div>";
    } else {
        // Prepare statement and hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (first_name, last_name, department, gender, hobbies, others, username, password) VALUES (:first_name, :last_name, :department, :gender, :hobbies, :others, :username, :password)";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':first_name' => $firstName,
                ':last_name' => $lastName,
                ':department' => $department,
                ':gender' => $gender,
                ':hobbies' => $hobbies,
                ':others' => $others,
                ':username' => $username,
                ':password' => $hashed_password
            ]);
            // if all information included to say registration is succesfull
            $message = "<div class='alert alert-success'>registration is succesfull <br><a href='login.php'>Click here to login</a></div>";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { 
                $message = "<div class='alert alert-danger'>Username already exists.</div>";
            } else {
                $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Registration Form</h2>
        
        <?php if(!empty($message)) echo $message; ?>

        <form action="register.php" method="POST">
            <!-- Row 1: First Name, Last Name, Department -->
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="department">Department</label>
                    <select id="department" name="department">
                        <option value="">Select Department</option>
                        <option value="Computer Science" <?php echo (isset($_POST['department']) && $_POST['department'] == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                        <option value="Information Technology" <?php echo (isset($_POST['department']) && $_POST['department'] == 'Information Technology') ? 'selected' : ''; ?>>Information Technology</option>
                        <option value="Software Engineering" <?php echo (isset($_POST['department']) && $_POST['department'] == 'Software Engineering') ? 'selected' : ''; ?>>Software Engineering</option>
                    </select>
                </div>
            </div>

            <!-- Row 2: Gender, Hobbies, Others -->
            <div class="form-row">
                <div class="form-group">
                    <label>Gender</label>
                    <div class="radio-group">
                        <label><input type="radio" name="gender" value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'checked' : ''; ?>> Male</label>
                        <label><input type="radio" name="gender" value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'checked' : ''; ?>> Female</label>
                        <label><input type="radio" name="gender" value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'checked' : ''; ?>> Other</label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Hobbies</label>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="hobbies[]" value="Reading" <?php echo (isset($_POST['hobbies']) && in_array('Reading', $_POST['hobbies'])) ? 'checked' : ''; ?>> Reading</label>
                        <label><input type="checkbox" name="hobbies[]" value="Sports" <?php echo (isset($_POST['hobbies']) && in_array('Sports', $_POST['hobbies'])) ? 'checked' : ''; ?>> Sports</label>
                        <label><input type="checkbox" name="hobbies[]" value="Music" <?php echo (isset($_POST['hobbies']) && in_array('Music', $_POST['hobbies'])) ? 'checked' : ''; ?>> Music</label>
                        <label><input type="checkbox" name="hobbies[]" value="Travel" <?php echo (isset($_POST['hobbies']) && in_array('Travel', $_POST['hobbies'])) ? 'checked' : ''; ?>> Travel</label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="others">Others</label>
                    <textarea id="others" name="others"><?php echo htmlspecialchars($_POST['others'] ?? ''); ?></textarea>
                </div>
            </div>

            <!-- Row 3: Account info (Username, Password) for Login system -->
            <div class="form-row">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                </div>
            </div>

            <div class="buttons">
                <button type="submit" class="btn-primary">Register</button>
                <button type="reset" class="btn-danger">Clear</button>
            </div>
            
            <a href="login.php" class="create-account">Already have an account? Login here</a>
        </form>
    </div>
</body>
</html>
