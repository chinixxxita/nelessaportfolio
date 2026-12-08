
<?php
require_once '../config.php';
require_once '../functions.php';

require_login();

$message = '';

// DELETE SKILL
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: manage_skills.php");
    exit;
}

// GET SKILL FOR EDITING
$editSkill = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = $pdo->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->execute([$id]);
    $editSkill = $stmt->fetch();
}

// ADD OR UPDATE SKILL
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $skill_name = trim($_POST['skill_name'] ?? '');
    $category = trim($_POST['category'] ?? 'General');
    $proficiency = (int) ($_POST['proficiency'] ?? 0);

    if ($skill_name !== '' && $proficiency >= 1 && $proficiency <= 100) {

        if ($id > 0) {
            $stmt = $pdo->prepare(
                "UPDATE skills
                 SET skill_name = ?, category = ?, proficiency = ?
                 WHERE id = ?"
            );

            $stmt->execute([
                $skill_name,
                $category,
                $proficiency,
                $id
            ]);
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO skills (skill_name, category, proficiency)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([
                $skill_name,
                $category,
                $proficiency
            ]);
        }

        header("Location: manage_skills.php");
        exit;
    } else {
        $message = "Please enter a skill name and proficiency from 1 to 100.";
    }
}

// GET ALL SKILLS
$skills = $pdo->query(
    "SELECT * FROM skills ORDER BY proficiency DESC, skill_name ASC"
)->fetchAll();

$pageTitle = "Manage Skills";
require_once '_header.php';
?>

<h2>Manage Skills</h2>

<?php if ($message): ?>
    <p><?= e($message) ?></p>
<?php endif; ?>

<h3><?= $editSkill ? 'Edit Skill' : 'Add New Skill' ?></h3>

<form method="POST">
    <input type="hidden" name="id"
        value="<?= e($editSkill['id'] ?? '') ?>">

    <label>Skill Name</label>
    <input type="text" name="skill_name"
        value="<?= e($editSkill['skill_name'] ?? '') ?>"
        required>

    <label>Category</label>
    <input type="text" name="category"
        value="<?= e($editSkill['category'] ?? 'General') ?>"
        required>

    <label>Proficiency (%)</label>
    <input type="number" name="proficiency"
        min="1" max="100"
        value="<?= e($editSkill['proficiency'] ?? '50') ?>"
        required>

    <button type="submit">
        <?= $editSkill ? 'Update Skill' : 'Add Skill' ?>
    </button>
</form>

<h3>Existing Skills</h3>

<table>
    <thead>
        <tr>
            <th>Skill Name</th>
            <th>Category</th>
            <th>Proficiency</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($skills as $skill): ?>
            <tr>
                <td><?= e($skill['skill_name']) ?></td>
                <td><?= e($skill['category']) ?></td>
                <td><?= e($skill['proficiency']) ?>%</td>
                <td>
                    <a href="manage_skills.php?edit=<?= (int)$skill['id'] ?>">
                        Edit
                    </a>

                    |

                    <a href="manage_skills.php?delete=<?= (int)$skill['id'] ?>"
                       onclick="return confirm('Delete this skill?')">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '_footer.php'; ?>
