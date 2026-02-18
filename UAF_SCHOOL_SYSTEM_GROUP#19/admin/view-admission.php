<?php
// admin/view-admission.php

require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/layout/header.php";
require_once __DIR__ . "/../includes/db/database.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admissions.php");
    exit;
}

$id = (int) $_GET['id'];
$db = (new Database())->getConnection();

/* ======================================
   UPDATE LOGIC
====================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $passwordSql = '';
    $params = [
        'username' => $_POST['username'],
        'email' => $_POST['email'],
        'student_name' => $_POST['student_name'],
        'father_name' => $_POST['father_name'],
        'age' => $_POST['age'],
        'b_form' => $_POST['b_form'],
        'contact_number' => $_POST['contact_number'],
        'gender' => $_POST['gender'],
        'class' => $_POST['class'],
        'date_of_birth' => $_POST['date_of_birth'],
        'address' => $_POST['address'],
        'status' => $_POST['status'],
        'id' => $id
    ];

    // Admin can change password WITHOUT old password
    if (!empty($_POST['password'])) {
        $passwordSql = ", password = :password";
        $params['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }

    $sql = "
        UPDATE admissions SET
            username = :username,
            email = :email
            $passwordSql,
            student_name = :student_name,
            father_name = :father_name,
            age = :age,
            b_form = :b_form,
            contact_number = :contact_number,
            gender = :gender,
            class = :class,
            date_of_birth = :date_of_birth,
            address = :address,
            status = :status
        WHERE id = :id
    ";

    try {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $_SESSION['success'] = "Student record updated successfully.";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Failed to update record. Please try again.";
    }

    // header("Location: admissions.php?updated=1");
    // exit;
    header("Location: view-admission.php?id=" . $id);
    exit;
}

/* ======================================
   FETCH STUDENT DATA
====================================== */
$stmt = $db->prepare("SELECT * FROM admissions WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$student) {
    echo "<p class='p-6 text-red-600'>Student not found.</p>";
    require_once "layout/footer.php";
    exit;
}

function field($name, $value)
{
    return '<input name="' . $name . '" value="' . htmlspecialchars($value) . '"
        class="border border-gray-300 rounded-lg p-2.5 bg-gray-50 w-full">';
}
?>

<div class="max-w-4xl mx-auto px-4 py-8">

    <!-- SUCCESS / ERROR MESSAGE -->
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="mb-6 p-4 rounded-lg border border-green-300 bg-green-50 text-green-800 font-medium">
            <?= $_SESSION['success']; ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="mb-6 p-4 rounded-lg border border-red-300 bg-red-50 text-red-800 font-medium">
            <?= $_SESSION['error']; ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <h2 class="text-3xl font-bold text-center text-blue-600 mb-8 text-shadow-black">
        Student Admission Details
    </h2>

    <form method="POST" class="bg-white p-8 shadow-md rounded-xl space-y-8">

        <!-- Account Information -->
        <legend class="border-b-2 border-blue-600 px-3 text-2xl font-bold text-black">
            Account Information
        </legend>

        <fieldset class="border-l-4 border-blue-600 p-6 shadow-sm bg-white">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-500 font-medium mb-1">Username</label>
                    <input name="username" required value="<?= htmlspecialchars($student['username']) ?>"
                        class="border border-gray-300 rounded-lg p-2.5 bg-gray-50 w-full">
                </div>

                <div>
                    <label class="block text-gray-500 font-medium mb-1">Email</label>
                    <input name="email" required value="<?= htmlspecialchars($student['email']) ?>"
                        class="border border-gray-300 rounded-lg p-2.5 bg-gray-50 w-full">
                </div>

                <div>
                    <label class="block text-gray-500 font-medium mb-1">New Password</label>
                    <input type="password" name="password"
                        placeholder="Leave blank to keep current password"
                        class="border border-gray-300 rounded-lg p-2.5 bg-gray-50 w-full">
                </div>

                <div>
                    <label class="block text-gray-500 font-medium mb-1">Confirm Password</label>
                    <input type="password" name="confirm_password"
                        placeholder="Repeat new password"
                        class="border border-gray-300 rounded-lg p-2.5 bg-gray-50 w-full">
                </div>
            </div>
        </fieldset>

        <!-- Personal Information -->
        <legend class="border-b-2 border-blue-600 px-3 text-2xl font-bold text-black">
            Personal Information
        </legend>

        <fieldset class="border-l-4 border-blue-600 p-6 shadow-sm bg-white">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">

                <!-- <div>
                    <label class="block text-gray-500 font-medium mb-1">Student Name</label>
                    <?= field('student_name', $student['student_name']) ?>
                </div> -->

                <div>
                    <label class="block text-gray-500 font-medium mb-1">Student Name</label>
                    <input
                        name="student_name"
                        value="<?= htmlspecialchars($student['student_name'] ?? '') ?>"
                        class="border border-gray-300 rounded-lg p-2.5 bg-gray-50 w-full"
                        required>
                </div>


                <div>
                    <label class="block text-gray-500 font-medium mb-1">Father Name</label>
                    <input
                        name="father_name"
                        value="<?= htmlspecialchars($student['father_name'] ?? '') ?>"
                        class="border border-gray-300 rounded-lg p-2.5 bg-gray-50 w-full"
                        required>
                </div>


                <div>
                    <label class="block text-gray-500 font-medium mb-1">Age</label>
                    <input
                        type="number"
                        name="age"
                        value="<?= htmlspecialchars($student['age'] ?? '') ?>"
                        class="border border-gray-300 rounded-lg p-2.5 bg-gray-50 w-full"
                        required
                        min="1"
                        max="120">
                </div>


                <div>
                    <label class="block text-gray-500 font-medium mb-1">B_Form / ID</label>
                    <input
                        type="text"
                        name="b_form"
                        value="<?= htmlspecialchars($student['b_form'] ?? '') ?>"
                        class="border border-gray-300 rounded-lg p-2.5 bg-gray-50 w-full"
                        required>
                </div>


                <div>
                    <label class="block text-gray-500 font-medium mb-1">Contact Number</label>
                    <input
                        type="text"
                        name="contact_number"
                        value="<?= htmlspecialchars($student['contact_number'] ?? '') ?>"
                        placeholder="1234-5678901"
                        pattern="\d{4}-\d{7}"
                        title="Enter contact number in 0323-2323023 format"
                        required
                        class="border border-gray-300 rounded-lg p-2.5 bg-gray-50 w-full">
                </div>


                <div>
                    <label for="gender" class="block text-gray-500 font-medium mb-1">Gender</label>
                    <select name="gender" id="gender" required
                        class="w-full border rounded-md px-3 py-2 bg-gray-50 border-gray-300">
                        
                        <option value="Male" <?= ($student['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= ($student['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                        <option value="Other" <?= ($student['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-500 font-medium mb-1">Class</label>
                    <select name="class" class="border border-gray-300 rounded-lg p-2.5 w-full bg-gray-50" required> 
                        <?php
                        for ($i = 1; $i <= 10; $i++) {
                            $selected = ($student['class'] ?? '') === "Class $i" ? 'selected' : '';
                            echo "<option value='Class $i' $selected>Class $i</option>";
                        }
                        ?>
                    </select>
                </div>

                <div>
                    <label class="block text-black font-medium mb-1">Date of Birth</label>
                    <input type="date" name="date_of_birth"
                        class="border border-gray-300 rounded-lg p-2.5 w-full bg-gray-100"
                        value="<?= htmlspecialchars($student['date_of_birth']) ?>">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-500 font-medium mb-1">Address</label>
                    <textarea name="address"
                        class="border border-gray-300 rounded-lg p-2.5 bg-gray-50 w-full"><?= htmlspecialchars($student['address']) ?></textarea>
                </div>

                <div>
                    <label class="block text-gray-500 font-medium mb-1">Status</label>
                    <select name="status" class="border border-gray-300 rounded-lg p-2.5 bg-gray-50 w-full">
                        <option value="Pending" <?= $student['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="Approved" <?= $student['status'] === 'Approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="Rejected" <?= $student['status'] === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-500 font-medium mb-1">Admission ID</label>
                    <p class="border border-gray-300 rounded-lg p-2.5 bg-gray-50"><?= $student['id'] ?></p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-500 font-medium mb-1">Received At</label>

                    <p class="border border-gray-300 rounded-lg p-2.5 bg-gray-50"><?= date('l, d F Y \a\t h:i A', strtotime($student['received_at'])) ?>
                    </p>
                </div>

            </div>
        </fieldset>

        <div class="text-center">
            <button type="submit"
                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Update Student Record
            </button>
        </div>

    </form>
</div>

<?php require_once "layout/footer.php"; ?>

