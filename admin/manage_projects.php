<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';

require_login();

$error = '';

$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$editing = null;

// GET PROJECT FOR EDITING
if ($editId) {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$editId]);
    $editing = $stmt->fetch();
}

// HANDLE FORM SUBMISSION
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? 'save';

    // DELETE PROJECT
    if ($action === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
            $stmt->execute([$id]);
            flash('Project deleted successfully.');
        }

        header('Location: manage_projects.php');
        exit;
    }

    // GET FORM DATA
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $tech_stack = trim($_POST['tech_stack'] ?? '');
    $project_url = trim($_POST['project_url'] ?? '');

    if ($title === '' || $description === '') {
        $error = 'Please enter the project title and description.';
    } else {

        // UPDATE PROJECT
        if (!empty($_POST['id'])) {

            $id = (int) $_POST['id'];

            $stmt = $pdo->prepare(
                "UPDATE projects
                 SET title = ?, description = ?, tech_stack = ?, project_url = ?
                 WHERE id = ?"
            );

            $stmt->execute([
                $title,
                $description,
                $tech_stack,
                $project_url,
                $id
            ]);

            flash('Project updated successfully.');

        } else {

            // ADD NEW PROJECT
            $stmt = $pdo->prepare(
                "INSERT INTO projects
                (title, description, tech_stack, project_url)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $title,
                $description,
                $tech_stack,
                $project_url
            ]);

            flash('Project added successfully.');
        }

        header('Location: manage_projects.php');
        exit;
    }
}

// GET ALL PROJECTS
$rows = $pdo->query(
    "SELECT * FROM projects ORDER BY id DESC"
)->fetchAll();

require_once __DIR__ . '/_header.php';
?>

<div class="admin-top">
    <div>
        <p class="eyebrow">CONTENT MANAGEMENT</p>
        <h1>Projects</h1>
        <p>Add, edit, or remove items displayed on your portfolio.</p>
    </div>
</div>

<?php show_flash(); ?>

<?php if ($error): ?>
    <div class="notice error"><?= e($error) ?></div>
<?php endif; ?>

<div class="panel">

    <h2><?= $editing ? 'Edit Project' : 'Add New Project' ?></h2>

    <form method="post">

        <input type="hidden" name="id"
            value="<?= e($editing['id'] ?? '') ?>">

        <div class="form-grid">

            <div class="field">
                <label>PROJECT TITLE</label>
                <input
                    type="text"
                    name="title"
                    value="<?= e($editing['title'] ?? '') ?>"
                    required
                >
            </div>

            <div class="field">
                <label>TECHNOLOGIES USED</label>
                <input
                    type="text"
                    name="tech_stack"
                    placeholder="PHP, MySQL, HTML, CSS"
                    value="<?= e($editing['tech_stack'] ?? '') ?>"
                >
            </div>

            <div class="field full">
                <label>PROJECT DESCRIPTION</label>
                <textarea name="description" required><?= e($editing['description'] ?? '') ?></textarea>
            </div>

            <div class="field">
                <label>PROJECT LINK</label>
                <input
                    type="url"
                    name="project_url"
                    placeholder="https://example.com"
                    value="<?= e($editing['project_url'] ?? '') ?>"
                >
            </div>

        </div>

        <button class="btn" type="submit">
            <?= $editing ? 'Save Changes' : 'Add Project' ?>
        </button>

        <?php if ($editing): ?>
            <a class="btn btn-light" href="manage_projects.php">
                Cancel
            </a>
        <?php endif; ?>

    </form>

</div>

<div class="panel">

    <h2>Existing Projects</h2>

    <div class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>PROJECT DETAILS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($rows as $row): ?>

                    <tr>
                        <td>
                            <strong><?= e($row['title']) ?></strong>
                            <br>

                            <span class="muted">
                                <?= e($row['tech_stack'] ?? '') ?>
                            </span>

                            <br>

                            <?= e($row['description'] ?? '') ?>

                            <?php if (!empty($row['project_url'])): ?>
                                <br>
                                <a href="<?= e($row['project_url']) ?>" target="_blank">
                                    View Project
                                </a>
                            <?php endif; ?>
                        </td>

                        <td class="actions">

                            <a class="action"
                               href="manage_projects.php?edit=<?= (int)$row['id'] ?>">
                                Edit
                            </a>

                            <form method="post"
                                  style="display:inline"
                                  onsubmit="return confirm('Are you sure you want to delete this project?')">

                                <input type="hidden" name="id"
                                       value="<?= (int)$row['id'] ?>">

                                <input type="hidden" name="action"
                                       value="delete">

                                <button class="action danger" type="submit">
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php if (!$rows): ?>
                    <tr>
                        <td colspan="2">
                            No projects yet. Add your first project above.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

<?php require __DIR__ . '/_footer.php'; ?>
