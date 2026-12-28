
<?php
session_start();

if (!isset($_SESSION['loggedIn'])) {
    header('Location: login.php');
    exit();
}

require_once('inc/config/constants.php');
require_once('inc/config/db.php');

$message = "";
$messageType = "success";

function escapeHtml($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Security token
if (empty($_SESSION['branch_token'])) {
    $_SESSION['branch_token'] =
        bin2hex(random_bytes(32));
}

// Default form values
$editBranch = [
    'branch_id' => '',
    'vendorID' => '',
    'branch_name' => '',
    'branch_address' => '',
    'branch_phone' => '',
    'branch_manager' => '',
    'status' => 'Active'
];

// Retrieve vendors from database
$vendorStmt = $conn->query(
    "SELECT vendorID, fullName
     FROM vendor
     ORDER BY fullName ASC"
);

$vendors = $vendorStmt->fetchAll(PDO::FETCH_ASSOC);

// Add or update branch
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        $_SESSION['branch_token'],
        $_POST['branch_token'] ?? ''
    )) {
        exit('Invalid request.');
    }

    $branchId = (int)($_POST['branch_id'] ?? 0);
    $vendorID = (int)($_POST['vendorID'] ?? 0);
    $branchName = trim($_POST['branch_name'] ?? '');
    $branchAddress = trim($_POST['branch_address'] ?? '');
    $branchPhone = trim($_POST['branch_phone'] ?? '');
    $branchManager = trim($_POST['branch_manager'] ?? '');
    $status = $_POST['status'] ?? 'Active';

    // Check whether selected vendor exists
    $checkVendor = $conn->prepare(
        "SELECT vendorID FROM vendor
         WHERE vendorID = ?"
    );

    $checkVendor->execute([$vendorID]);

    $vendorExists = $checkVendor->fetchColumn();

    if (
        !$vendorExists ||
        $branchName === '' ||
        $branchAddress === '' ||
        !in_array($status, ['Active', 'Inactive'], true)
    ) {

        $message = "Please select a valid vendor 
                    and complete all required fields.";

        $messageType = "danger";

    } else {

        try {

            if ($branchId > 0) {

                // Update existing branch
                $sql = "UPDATE branches SET
                            vendorID = ?,
                            branch_name = ?,
                            branch_address = ?,
                            branch_phone = ?,
                            branch_manager = ?,
                            status = ?
                        WHERE branch_id = ?";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    $vendorID,
                    $branchName,
                    $branchAddress,
                    $branchPhone,
                    $branchManager,
                    $status,
                    $branchId
                ]);

                $_SESSION['branch_message'] =
                    "Branch updated successfully!";

            } else {

                // Insert new branch
                $sql = "INSERT INTO branches
                        (
                            vendorID,
                            branch_name,
                            branch_address,
                            branch_phone,
                            branch_manager,
                            status
                        )
                        VALUES (?, ?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    $vendorID,
                    $branchName,
                    $branchAddress,
                    $branchPhone,
                    $branchManager,
                    $status
                ]);

                $_SESSION['branch_message'] =
                    "Branch added successfully!";
            }

            header('Location: branches.php');
            exit();

        } catch (PDOException $e) {

            $messageType = "danger";

            if ($e->getCode() === '23000') {
                $message = "Duplicate branch name 
                            or invalid vendor.";
            } else {
                $message = "Unable to save branch.";
            }

            error_log($e->getMessage());
        }
    }

    // Preserve form values
    $editBranch = [
        'branch_id' => $branchId,
        'vendorID' => $vendorID,
        'branch_name' => $branchName,
        'branch_address' => $branchAddress,
        'branch_phone' => $branchPhone,
        'branch_manager' => $branchManager,
        'status' => $status
    ];
}

// Display success message
if (isset($_SESSION['branch_message'])) {

    $message = $_SESSION['branch_message'];

    unset($_SESSION['branch_message']);
}

// Retrieve branch for editing
if (
    isset($_GET['edit']) &&
    $_SERVER['REQUEST_METHOD'] !== 'POST'
) {

    $branchId = (int)$_GET['edit'];

    $stmt = $conn->prepare(
        "SELECT * FROM branches
         WHERE branch_id = ?"
    );

    $stmt->execute([$branchId]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $editBranch = $result;
    }
}

// Retrieve branches together with vendor names
$sql = "SELECT
            branches.*,
            vendor.fullName AS vendorName
        FROM branches
        LEFT JOIN vendor
        ON branches.vendorID = vendor.vendorID
        ORDER BY branches.branch_id ASC";

$stmt = $conn->query($sql);

$branches = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once('inc/header.html');
?>

<body>

<?php require 'inc/navigation.php'; ?>

<div class="container-fluid">

    <div class="row">

        <!-- Sidebar -->
        <div class="col-lg-2 mt-4">

            <div class="nav flex-column nav-pills">

                <a class="nav-link" href="index.php">
                    Back to Inventory
                </a>

                <a class="nav-link active"
                   href="branches.php">
                    Branch Management
                </a>

            </div>

        </div>

        <!-- Main Content -->
        <div class="col-lg-10">

            <div class="card my-4">

                <div class="card-header">
                    Branch Management
                </div>

                <div class="card-body">

                    <?php if ($message !== ''): ?>

                        <div class="alert alert-<?php
                            echo $messageType;
                        ?>">

                            <?php
                            echo escapeHtml($message);
                            ?>

                        </div>

                    <?php endif; ?>

                    <h4>
                        <?php
                        echo $editBranch['branch_id']
                            ? 'Edit Branch'
                            : 'Add New Branch';
                        ?>
                    </h4>

                    <?php if (empty($vendors)): ?>

                        <div class="alert alert-warning">
                            Please add a vendor before
                            creating a branch.
                        </div>

                    <?php endif; ?>

                    <form method="POST"
                          action="branches.php">

                        <input type="hidden"
                               name="branch_token"
                               value="<?php echo escapeHtml(
                                   $_SESSION['branch_token']
                               ); ?>">

                        <input type="hidden"
                               name="branch_id"
                               value="<?php echo escapeHtml(
                                   $editBranch['branch_id']
                               ); ?>">

                        <!-- Vendor Selection -->
                        <div class="form-group">

                            <label>Select Vendor *</label>

                            <select name="vendorID"
                                    class="form-control"
                                    required>

                                <option value="">
                                    -- Select Vendor --
                                </option>

                                <?php foreach ($vendors as $vendor): ?>

                                    <option
                                        value="<?php echo escapeHtml(
                                            $vendor['vendorID']
                                        ); ?>"

                                        <?php
                                        echo
                                        (string)$editBranch['vendorID']
                                        ===
                                        (string)$vendor['vendorID']
                                        ? 'selected' : '';
                                        ?>>

                                        <?php echo escapeHtml(
                                            $vendor['fullName']
                                        ); ?>

                                        (ID: <?php echo escapeHtml(
                                            $vendor['vendorID']
                                        ); ?>)

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="form-row">

                            <!-- Branch Name -->
                            <div class="form-group col-md-6">

                                <label>Branch Name *</label>

                                <input type="text"
                                       name="branch_name"
                                       class="form-control"
                                       maxlength="100"
                                       required
                                       value="<?php echo escapeHtml(
                                           $editBranch['branch_name']
                                       ); ?>">

                            </div>

                            <!-- Phone -->
                            <div class="form-group col-md-3">

                                <label>Phone Number</label>

                                <input type="text"
                                       name="branch_phone"
                                       class="form-control"
                                       maxlength="20"
                                       value="<?php echo escapeHtml(
                                           $editBranch['branch_phone']
                                       ); ?>">

                            </div>

                            <!-- Status -->
                            <div class="form-group col-md-3">

                                <label>Status</label>

                                <select name="status"
                                        class="form-control">

                                    <option value="Active"
                                        <?php echo
                                        $editBranch['status'] === 'Active'
                                        ? 'selected' : ''; ?>>
                                        Active
                                    </option>

                                    <option value="Inactive"
                                        <?php echo
                                        $editBranch['status'] === 'Inactive'
                                        ? 'selected' : ''; ?>>
                                        Inactive
                                    </option>

                                </select>

                            </div>

                        </div>

                        <!-- Branch Manager -->
                        <div class="form-group">

                            <label>Branch Manager</label>

                            <input type="text"
                                   name="branch_manager"
                                   class="form-control"
                                   maxlength="100"
                                   value="<?php echo escapeHtml(
                                       $editBranch['branch_manager']
                                   ); ?>">

                        </div>

                        <!-- Branch Address -->
                        <div class="form-group">

                            <label>Branch Address *</label>

                            <textarea name="branch_address"
                                      class="form-control"
                                      maxlength="255"
                                      rows="3"
                                      required><?php
                                echo escapeHtml(
                                    $editBranch['branch_address']
                                );
                            ?></textarea>

                        </div>

                        <!-- Buttons -->
                        <button type="submit"
                                class="btn btn-success"
                                <?php echo empty($vendors)
                                    ? 'disabled' : ''; ?>>

                            <?php
                            echo $editBranch['branch_id']
                                ? 'Update Branch'
                                : 'Add Branch';
                            ?>

                        </button>

                        <a href="branches.php"
                           class="btn btn-secondary">
                            Clear
                        </a>

                    </form>

                </div>

            </div>

            <!-- Branch List -->
            <div class="card my-4">

                <div class="card-header">
                    All Vendor Branches
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>

                                <tr>
                                    <th>ID</th>
                                    <th>Vendor Name</th>
                                    <th>Branch Name</th>
                                    <th>Address</th>
                                    <th>Phone</th>
                                    <th>Manager</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>

                            </thead>

                            <tbody>

                            <?php foreach ($branches as $branch): ?>

                                <tr>

                                    <td><?php echo escapeHtml(
                                        $branch['branch_id']
                                    ); ?></td>

                                    <td><?php echo escapeHtml(
                                        $branch['vendorName']
                                        ?? 'Not Assigned'
                                    ); ?></td>

                                    <td><?php echo escapeHtml(
                                        $branch['branch_name']
                                    ); ?></td>

                                    <td><?php echo escapeHtml(
                                        $branch['branch_address']
                                    ); ?></td>

                                    <td><?php echo escapeHtml(
                                        $branch['branch_phone']
                                    ); ?></td>

                                    <td><?php echo escapeHtml(
                                        $branch['branch_manager']
                                    ); ?></td>

                                    <td>

                                        <span class="badge badge-<?php
                                            echo $branch['status'] === 'Active'
                                            ? 'success' : 'secondary';
                                        ?>">

                                            <?php echo escapeHtml(
                                                $branch['status']
                                            ); ?>

                                        </span>

                                    </td>

                                    <td>

                                        <a href="branches.php?edit=<?php
                                            echo (int)$branch['branch_id'];
                                        ?>"

                                           class="btn btn-primary btn-sm">

                                            Edit

                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            <?php if (empty($branches)): ?>

                                <tr>

                                    <td colspan="8"
                                        class="text-center">

                                        No branches found.

                                    </td>

                                </tr>

                            <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require 'inc/footer.php'; ?>

</body>
</html>
