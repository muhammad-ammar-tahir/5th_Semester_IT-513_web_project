<?php
// admin/admissions.php


require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/layout/header.php";
require_once __DIR__ . "/../includes/db/database.php";

$db = (new Database())->getConnection();

/* ===============================
   Class Filter Logic (Safe & Accurate)
================================ */
$selectedClass = $_GET['class'] ?? '';
$params = [];

$sql = "
    SELECT *,
    REGEXP_SUBSTR(class, '[0-9]+') AS class_number
    FROM admissions
";
// if not filter applied then all shows 

if ($selectedClass !== '' && is_numeric($selectedClass)) {
    $sql .= " WHERE REGEXP_SUBSTR(class, '[0-9]+') = :class";
    $params[':class'] = (int)$selectedClass;
}

$sql .= " ORDER BY id DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ===============================
   Student Count Logic
================================ */

// Total students (without filter)
$totalStudents = $db->query("SELECT COUNT(*) FROM admissions")->fetchColumn();

// Filtered students
$filteredStudents = count($rows);
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">
            Admissions Management
        </h1>
        <p class="text-sm text-gray-500">
            Click a student row to view full details
        </p>
    </div>

    <!-- Filter -->
    <form method="GET" class="bg-white p-4 rounded-xl border mb-6 flex flex-col sm:flex-row sm:items-end gap-4 shadow-sm">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Filter by Class</label>
            <select name="class"
                    class="w-full sm:w-48 rounded-md border border-gray-400 p-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                <option value="">All Classes</option>
                <?php for ($i = 1; $i <= 10; $i++): ?>
                    <option value="<?= $i ?>" <?= ((int)$selectedClass === $i) ? 'selected' : '' ?>>
                        Class <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit"
                    class="px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition">
                Apply Filter
            </button>

            <a href="admissions.php"
               class="px-4 py-2 rounded-md bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200 transition">
                Reset
            </a>
        </div>

    </form>

    <!-- Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">

        <table class="min-w-full divide-y divide-gray-200 text-sm">

            <!-- Table Head -->
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left font-bold  uppercase tracking-wider">ID With Name</th>
                    <th class="px-6 py-3 text-left font-bold  uppercase tracking-wider">Student Name</th>
                    <th class="px-6 py-3 text-left font-bold  uppercase tracking-wider">Class</th>
                    <th class="px-6 py-3 text-left font-bold  uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-center font-bold uppercase tracking-wider">Actions</th>
                </tr>
            </thead>

            <!-- Table Body -->
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if ($filteredStudents > 0): ?>
                    <?php foreach ($rows as $r): ?>
                        <?php
                            $classNumber = $r['class_number'] ? (int)$r['class_number'] : 'N/A';
                            $statusClass = match ($r['status']) {
                                'Approved' => 'bg-green-100 text-green-700',
                                'Rejected' => 'bg-red-100 text-red-700',
                                default => 'bg-yellow-100 text-yellow-700',
                            };
                        ?>
                        
                        <tr onclick="window.location='view-admission.php?id=<?= $r['id'] ?>'"
                            class="cursor-pointer hover:bg-blue-50 transition border-b">

                            <td class="px-6 py-4 text-gray-600"><?= $r['id'] ?></td>
                            <td class="px-6 py-4 font-medium text-gray-800"><?= htmlspecialchars($r['student_name']) ?></td>
                            <td class="px-6 py-4 text-gray-700">
                                <?= $classNumber !== 'N/A' ? 'Class ' . $classNumber : 'Not specified' ?>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $statusClass ?>">
                                    <?= htmlspecialchars($r['status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="update-admission.php?id=<?= $r['id'] ?>&status=Approved"
                                   class="px-3 py-1.5 rounded-md text-xs font-medium bg-green-600 text-white hover:bg-green-700 transition">
                                    Approve
                                </a>
                                <a href="update-admission.php?id=<?= $r['id'] ?>&status=Rejected"
                                   class="px-3 py-1.5 rounded-md text-xs font-medium bg-red-600 text-white hover:bg-red-700 transition">
                                    Reject
                                </a>
                                <a href="delete-admission.php?id=<?= $r['id'] ?>"
                                   onclick="return confirm('Delete this admission record?')"
                                   class="px-3 py-1.5 rounded-md text-xs font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                            No records found for selected class.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>

        <!-- ===============================
             Student Count Footer
        ================================ -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-3 px-6 py-4 bg-gray-50 border-t text-sm">

            <div class="text-gray-700">
                <span class="font-semibold">Showing:</span>
                <span class="text-blue-600 font-bold"><?= $filteredStudents ?></span>
                student<?= $filteredStudents !== 1 ? 's' : '' ?>
                <?php if (!empty($selectedClass)): ?>
                    <span class="text-gray-500">(Class <?= htmlspecialchars($selectedClass) ?>)</span>
                <?php endif; ?>
            </div>

            <div class="text-gray-700">
                <span class="font-semibold">Total Students:</span>
                <span class="text-green-600 font-bold"><?= $totalStudents ?></span>
            </div>

        </div>

    </div>
</div>

<?php require_once "layout/footer.php"; ?>

