<?php
require_once '../config.php';
require_once '../functions.php';

require_login();

$message = '';

// DELETE EXPERIENCE
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM experience WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: manage_experience.php");
    exit;
}

// GET EXPERIENCE FOR EDITING
$editExperience = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = $pdo->prepare("SELECT * FROM experience WHERE id = ?");
    $stmt->execute([$id]);
    $editExperience = $stmt->fetch();
}

// ADD OR UPDATE EXPERIENCE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $entry_type = $_POST['entry_type'] ?? 'Work';
    $position = trim($_POST['position'] ?? '');
    $organization = trim($_POST['organization'] ?? '');
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $description = trim($_POST['description'] ?? '');

    if (
        !in_array($entry_type, ['Work', 'Education'], true) ||
        $position === '' ||
        $organization === '' ||
        $start_date === ''
    ) {
        $message = "Please complete all required fields.";
    } else {
        $end_date = $end_date !== '' ? $end_date : null;

        if ($id > 0) {
            $stmt = $pdo->prepare(
                "UPDATE experience
                 SET entry_type = ?, position = ?, organization = ?,
                     start_date = ?, end_date = ?, description = ?
                 WHERE id = ?"
            );

            $stmt->execute([
                $entry_type,
                $position,
                $organization,
                $start_date,
                $end_date,
                $description,
                $id
            ]);
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO experience
                 (entry_type, position, organization, start_date, end_date, description)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $entry_type,
                $position,
                $organization,
                $start_date,
                $end_date,
                $description
            ]);
        }

        header("Location: manage_experience.php");
        exit;
    }
}

// GET ALL EXPERIENCE
$experiences = $pdo->query(
    "SELECT * FROM experience ORDER BY start_date DESC, id DESC"
)->fetchAll();

$pageTitle = "Manage Experience";
require_once '_header.php';
?>

<h2>Manage Experience</h2>

<?php if ($message): ?>
    <p><?= e($message) ?></p>
<?php endif; ?>

<h3><?= $editExperience ? 'Edit Entry' : 'Add New Entry' ?></h3>

<form method="POST">

    <input type="hidden" name="id"
        value="<?= e($editExperience['id'] ?? '') ?>">

    <label>Entry Type</label>
    <select name="entry_type" required>
        <option value="Work"
            <?= ($editExperience['entry_type'] ?? '') === 'Work' ? 'selected' : '' ?>>
            Work
        </option>

        <option value="Education"
            <?= ($editExperience['entry_type'] ?? '') === 'Education' ? 'selected' : '' ?>>
            Education
        </option>
    </select>

    <label>Position / Degree</label>
    <input type="text" name="position"
        value="<?= e($editExperience['position'] ?? '') ?>" required>

    <label>Organization / School</label>
    <input type="text" name="organization"
        value="<?= e($editExperience['organization'] ?? '') ?>" required>

    <label>Start Date</label>
    <input type="date" name="start_date"
        value="<?= e($editExperience['start_date'] ?? '') ?>" required>

    <label>End Date</label>
    <input type="date" name="end_date"
        value="<?= e($editExperience['end_date'] ?? '') ?>">

    <label>Description</label>
    <textarea name="description" rows="4"><?= e($editExperience['description'] ?? '') ?></textarea>

    <button type="submit">
        <?= $editExperience ? 'Update Entry' : 'Add Entry' ?>
    </button>

</form>

<h3>Existing Experience</h3>

<table>
    <thead>
        <tr>
            <th>Type</th>
            <th>Position</th>
            <th>Organization</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($experiences as $experience): ?>
            <tr>
                <td><?= e($experience['entry_type']) ?></td>
                <td><?= e($experience['position']) ?></td>
                <td><?= e($experience['organization']) ?></td>
                <td><?= e($experience['start_date']) ?></td>
                <td><?= e($experience['end_date'] ?? 'Present') ?></td>
                <td><?= e($experience['description'] ?? '') ?></td>
                <td>
                    <a href="manage_experience.php?edit=<?= (int)$experience['id'] ?>">
                        Edit
                    </a>
                    |
                    <a href="manage_experience.php?delete=<?= (int)$experience['id'] ?>"
                       onclick="return confirm('Delete this entry?')">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '_footer.php'; ?>