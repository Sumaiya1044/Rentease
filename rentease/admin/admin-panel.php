<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.php");
    exit;
}

// Database connection
$host = 'localhost';
$db   = 'rentease';
$user = 'root';
$pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// ============ Handle GET / POST Actions ============

if (isset($_GET['approve'])) {
    $appart_id = (int)$_GET['approve'];
    $stmt = $pdo->prepare("UPDATE appartment SET approval_status = 'approved' WHERE appart_id = ?");
    $stmt->execute([$appart_id]);
    header("Location: admin-panel.php");
    exit;
}

if (isset($_GET['reject'])) {
    $appart_id = (int)$_GET['reject'];
    $stmt = $pdo->prepare("UPDATE appartment SET approval_status = 'rejected' WHERE appart_id = ?");
    $stmt->execute([$appart_id]);
    header("Location: admin-panel.php");
    exit;
}

if (isset($_GET['delete_apartment'])) {
    $appart_id = (int)$_GET['delete_apartment'];
    $stmt = $pdo->prepare("DELETE FROM image WHERE appart_id = ?");
    $stmt->execute([$appart_id]);
    $stmt = $pdo->prepare("DELETE FROM location WHERE appart_id = ?");
    $stmt->execute([$appart_id]);
    $stmt = $pdo->prepare("DELETE FROM booking WHERE appart_id = ?");
    $stmt->execute([$appart_id]);
    $stmt = $pdo->prepare("DELETE FROM appartment WHERE appart_id = ?");
    $stmt->execute([$appart_id]);
    header("Location: admin-panel.php");
    exit;
}

if (isset($_GET['remove_resident'])) {
    $resident_id = (int)$_GET['remove_resident'];
    $stmt = $pdo->prepare("DELETE FROM resident WHERE resident_id = ?");
    $stmt->execute([$resident_id]);
    header("Location: admin-panel.php");
    exit;
}

if (isset($_GET['remove_owner'])) {
    $owner_id = (int)$_GET['remove_owner'];
    $stmt = $pdo->prepare("DELETE FROM owner WHERE owner_id = ?");
    $stmt->execute([$owner_id]);
    header("Location: admin-panel.php");
    exit;
}

// Handle update (with images & location)
if (isset($_POST['update_apartment'])) {
    $appart_id = (int)$_POST['appart_id'];
    $title = $_POST['title'];
    $price = (int)$_POST['price'];
    $sqft = isset($_POST['sqft']) ? (int)$_POST['sqft'] : null;
    $available_date = $_POST['available_date'] ?? null;
    $short_des = $_POST['short_des'] ?? null;
    $lift_facility = $_POST['lift_facility'] ?? null;
    $bedroom_num = isset($_POST['bedroom_num']) ? (int)$_POST['bedroom_num'] : null;
    $bathroom_num = isset($_POST['bathroom_num']) ? (int)$_POST['bathroom_num'] : null;
    $total_room = isset($_POST['total_room']) ? (int)$_POST['total_room'] : null;
    $whom_to_rent = $_POST['whom_to_rent'] ?? null;
    $floor_no = isset($_POST['floor_no']) ? (int)$_POST['floor_no'] : null;
    $is_booked = isset($_POST['is_booked']) ? (int)$_POST['is_booked'] : 0;

    // explicit handling for approval_status
    $approval_status = $_POST['approval_status'] ?? 'pending';
    if ($approval_status !== 'approved' && $approval_status !== 'rejected') {
        $approval_status = 'pending';
    }

    // Update apartment
    $stmt = $pdo->prepare("
        UPDATE appartment
        SET
          title = ?, price = ?, sqft = ?, available_date = ?, short_des = ?, lift_facility = ?,
          bedroom_num = ?, bathroom_num = ?, total_room = ?, whom_to_rent = ?, floor_no = ?,
          is_booked = ?, approval_status = ?
        WHERE appart_id = ?
    ");
    $stmt->execute([
        $title, $price, $sqft, $available_date,
        $short_des, $lift_facility, $bedroom_num, $bathroom_num,
        $total_room, $whom_to_rent, $floor_no, $is_booked, $approval_status,
        $appart_id
    ]);

    // Update / insert location
    $division = $_POST['division'] ?? null;
    $district = $_POST['district'] ?? null;
    $thana = $_POST['thana'] ?? null;
    $ward_no = isset($_POST['ward_no']) ? (int)$_POST['ward_no'] : null;
    $house_no = $_POST['house_no'] ?? null;
    $address = $_POST['address'] ?? null;

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM location WHERE appart_id = ?");
    $stmt->execute([$appart_id]);
    $loc_exists = $stmt->fetchColumn();

    if ($loc_exists) {
        $stmt = $pdo->prepare("
            UPDATE location
            SET division = ?, district = ?, thana = ?, ward_no = ?, house_no = ?, address = ?
            WHERE appart_id = ?
        ");
        $stmt->execute([$division, $district, $thana, $ward_no, $house_no, $address, $appart_id]);
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO location (appart_id, division, district, thana, ward_no, house_no, address)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$appart_id, $division, $district, $thana, $ward_no, $house_no, $address]);
    }

    // Handle image upload/update
    $image_fields = ['title_img', 'bedroom_img', 'bathroom_img', 'kitchen_img', 'extra_img'];
    $upload_dir = realpath(__DIR__ . '/../img') . '/';
    $img_base_url = '../img/';

    $stmt = $pdo->prepare("SELECT * FROM image WHERE appart_id = ?");
    $stmt->execute([$appart_id]);
    $existing_images = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing_images) {
        $updates = [];
        $params = [];
        foreach ($image_fields as $field) {
            if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                $tmp = $_FILES[$field]['tmp_name'];
                $orig = basename($_FILES[$field]['name']);
                $newname = uniqid() . "_" . $orig;
                $target = $upload_dir . $newname;
                if (move_uploaded_file($tmp, $target)) {
                    $updates[] = "$field = ?";
                    $params[] = $newname;
                }
            }
        }
        if (!empty($updates)) {
            $sql = "UPDATE image SET " . implode(", ", $updates) . " WHERE appart_id = ?";
            $params[] = $appart_id;
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }
    } else {
        $cols = [];
        $phs = [];
        $params = [];
        foreach ($image_fields as $field) {
            $cols[] = $field;
            $phs[] = "?";
            if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                $tmp = $_FILES[$field]['tmp_name'];
                $orig = basename($_FILES[$field]['name']);
                $newname = uniqid() . "_" . $orig;
                $target = $upload_dir . $newname;
                if (move_uploaded_file($tmp, $target)) {
                    $params[] = $newname;
                } else {
                    $params[] = null;
                }
            } else {
                $params[] = null;
            }
        }
        $sql = "INSERT INTO image (appart_id, " . implode(", ", $cols) . ") VALUES (?, " . implode(", ", $phs) . ")";
        array_unshift($params, $appart_id);
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    }

    header("Location: admin-panel.php");
    exit;
}

// ============ Fetch Data for Displaying ============

// Modified SELECT to include location
$appartments = $pdo->query("
    SELECT a.*, o.username,
           i.title_img, i.bedroom_img, i.bathroom_img, i.kitchen_img, i.extra_img,
           l.division, l.district, l.thana, l.ward_no, l.house_no, l.address
    FROM appartment a
    LEFT JOIN owner o ON a.owner_id = o.owner_id
    LEFT JOIN image i ON a.appart_id = i.appart_id
    LEFT JOIN location l ON a.appart_id = l.appart_id
")->fetchAll(PDO::FETCH_ASSOC);

$residents = $pdo->query("
    SELECT r.*, u.email
    FROM resident r
    LEFT JOIN users u ON r.user_id = u.user_id
")->fetchAll(PDO::FETCH_ASSOC);

$owners = $pdo->query("
    SELECT o.*, u.email
    FROM owner o
    LEFT JOIN users u ON o.user_id = u.user_id
")->fetchAll(PDO::FETCH_ASSOC);




?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Panel - RentEase</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body { padding-top: 56px; }
    .sidebar { min-height: 100vh; border-right: 1px solid #dee2e6; background-color: #f8f9fa; padding-top: 1rem; }
    .sidebar .nav-link.active { background-color: #0d6efd; color: white !important; border-radius: 0.25rem; }
    .sidebar .nav-link { color: #333; }
    .sidebar .nav-link:hover { color: #0d6efd; }
    section { scroll-margin-top: 70px; }
    @media (min-width: 992px) {
      #sidebarMenu { position: fixed; top: 56px; bottom: 0; left: 0; width: 250px; padding-top: 1rem; overflow-y: auto; }
      main { margin-left: 250px; padding: 2rem; }
    }
    @media (max-width: 991.98px) {
      #sidebarMenu {
        position: fixed; top: 56px; bottom: 0; left: 0; width: 250px;
        background-color: #f8f9fa; overflow-y: auto; z-index: 1040;
        transform: translateX(-100%); transition: transform 0.3s ease-in-out;
      }
      #sidebarMenu.show { transform: translateX(0); }
      main { padding: 1rem; }
    }
    .img-preview { max-width: 120px; max-height: 90px; display: block; margin-bottom: 0.5rem; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container-fluid">
    <button class="navbar-toggler me-2 d-lg-none" type="button" id="sidebarToggle" aria-label="Toggle sidebar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <a class="navbar-brand d-flex align-items-center" href="#"><i class="fas fa-user-shield me-2"></i>RentEase Admin</a>
    <div class="dropdown ms-auto">
      <button class="btn btn-secondary rounded-circle d-flex align-items-center justify-content-center"
              type="button" data-bs-toggle="dropdown" aria-expanded="false"
              style="width: 40px; height: 40px; font-weight: 600; font-size: 16px;">RA</button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editProfileModal">Edit Profile</a></li>
        <li><hr class="dropdown-divider" /></li>
        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<nav id="sidebarMenu" class="sidebar collapse d-lg-block">
  <ul class="nav flex-column px-3">
    <li class="nav-item mb-2"><a class="nav-link" href="#posts">Manage Posts</a></li>
    <li class="nav-item mb-2"><a class="nav-link" href="#users">Manage Users</a></li>
    <li class="nav-item mb-2"><a class="nav-link" href="#bookings">See Bookings</a></li>
    <li class="nav-item mb-2"><a class="nav-link" href="#analytics">Analytics</a></li>
  </ul>
</nav>

<main>
  <div id="posts" class="section mb-5">
    <h3>Manage Apartment Listings</h3>
    <table class="table table-bordered align-middle">
      <thead>
        <tr>
          <th>Apartment</th><th>Owner</th><th>Price</th><th>Status</th><th>Approval</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($appartments as $apt): ?>
        <tr>
          <td><?= htmlspecialchars($apt['title']) ?></td>
          <td><?= htmlspecialchars($apt['username'] ?? '—') ?></td>
          <td><?= htmlspecialchars(number_format($apt['price'])) ?> BDT</td>
          <td><?= $apt['is_booked'] ? '<span class="badge bg-danger">Booked</span>' : '<span class="badge bg-success">Available</span>' ?></td>
          <td>
            <?php
            $st = $apt['approval_status'] ?? '';
            if ($st === 'approved') {
              echo '<span class="badge bg-primary">Approved</span>';
            } elseif ($st === 'rejected') {
              echo '<span class="badge bg-secondary">Rejected</span>';
            } else {
              echo '<a href="?approve=' . $apt['appart_id'] . '" class="btn btn-sm btn-success me-1">Approve</a>';
              echo '<a href="?reject=' . $apt['appart_id'] . '" class="btn btn-sm btn-outline-danger">Reject</a>';
            }
            ?>
          </td>
          <td>
            <button class="btn btn-sm btn-warning edit-apartment-btn"
              data-id="<?= $apt['appart_id'] ?>"
              data-title="<?= htmlspecialchars($apt['title'], ENT_QUOTES) ?>"
              data-price="<?= $apt['price'] ?>"
              data-sqft="<?= $apt['sqft'] ?>"
              data-available_date="<?= htmlspecialchars($apt['available_date'], ENT_QUOTES) ?>"
              data-short_des="<?= htmlspecialchars($apt['short_des'], ENT_QUOTES) ?>"
              data-lift_facility="<?= htmlspecialchars($apt['lift_facility'], ENT_QUOTES) ?>"
              data-bedroom_num="<?= $apt['bedroom_num'] ?>"
              data-bathroom_num="<?= $apt['bathroom_num'] ?>"
              data-total_room="<?= $apt['total_room'] ?>"
              data-whom_to_rent="<?= htmlspecialchars($apt['whom_to_rent'], ENT_QUOTES) ?>"
              data-floor_no="<?= $apt['floor_no'] ?>"
              data-is_booked="<?= $apt['is_booked'] ?>"
              data-approval_status="<?= htmlspecialchars($apt['approval_status'] ?? 'pending', ENT_QUOTES) ?>"
              data-title_img="<?= htmlspecialchars($apt['title_img'] ?? '', ENT_QUOTES) ?>"
              data-bedroom_img="<?= htmlspecialchars($apt['bedroom_img'] ?? '', ENT_QUOTES) ?>"
              data-bathroom_img="<?= htmlspecialchars($apt['bathroom_img'] ?? '', ENT_QUOTES) ?>"
              data-kitchen_img="<?= htmlspecialchars($apt['kitchen_img'] ?? '', ENT_QUOTES) ?>"
              data-extra_img="<?= htmlspecialchars($apt['extra_img'] ?? '', ENT_QUOTES) ?>"
              data-division="<?= htmlspecialchars($apt['division'] ?? '', ENT_QUOTES) ?>"
              data-district="<?= htmlspecialchars($apt['district'] ?? '', ENT_QUOTES) ?>"
              data-thana="<?= htmlspecialchars($apt['thana'] ?? '', ENT_QUOTES) ?>"
              data-ward_no="<?= htmlspecialchars($apt['ward_no'] ?? '', ENT_QUOTES) ?>"
              data-house_no="<?= htmlspecialchars($apt['house_no'] ?? '', ENT_QUOTES) ?>"
              data-address="<?= htmlspecialchars($apt['address'] ?? '', ENT_QUOTES) ?>"
            >Edit</button>
            <a href="?delete_apartment=<?= $apt['appart_id'] ?>"
               class="btn btn-sm btn-danger"
               onclick="return confirm('Are you sure you want to delete this apartment and all associated data?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div id="users" class="section mb-5">
    <h3>Manage Users</h3>
    <h5>Residents</h5>
    <table class="table table-sm table-striped mb-4">
      <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Remove</th></tr></thead>
      <tbody>
      <?php foreach ($residents as $res): ?>
        <tr>
          <td><?= htmlspecialchars($res['username']) ?></td>
          <td><?= htmlspecialchars($res['email']) ?></td>
          <td><?= htmlspecialchars($res['phone_num']) ?></td>
          <td>
            <a href="?remove_resident=<?= $res['resident_id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Remove this resident?')">Remove</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>

    <h5>Owners</h5>
    <table class="table table-sm table-striped">
      <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Remove</th></tr></thead>
      <tbody>
      <?php foreach ($owners as $own): ?>
        <tr>
          <td><?= htmlspecialchars($own['username']) ?></td>
          <td><?= htmlspecialchars($own['email']) ?></td>
          <td><?= htmlspecialchars($own['phone_num']) ?></td>
          <td>
            <a href="?remove_owner=<?= $own['owner_id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Remove this owner?')">Remove</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>


</main>

<!-- Edit Apartment Modal -->
<div class="modal fade" id="editApartmentModal" tabindex="-1" aria-labelledby="editApartmentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form id="editApartmentForm" method="POST" class="modal-content" action="admin-panel.php" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title" id="editApartmentModalLabel">Edit Apartment Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body row">
        <input type="hidden" name="appart_id" id="editAppartId" />

        <div class="col-md-6 mb-3">
          <label class="form-label">Title</label>
          <input type="text" class="form-control" id="editTitle" name="title" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Price (BDT)</label>
          <input type="number" class="form-control" id="editPrice" name="price" required min="0">
        </div>

        <div class="col-md-4 mb-3">
          <label class="form-label">Square Feet</label>
          <input type="number" class="form-control" id="editSqft" name="sqft">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Available Date</label>
          <input type="date" class="form-control" id="editAvailableDate" name="available_date">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Floor No</label>
          <input type="number" class="form-control" id="editFloorNo" name="floor_no">
        </div>

        <div class="col-12 mb-3">
          <label class="form-label">Short Description</label>
          <textarea class="form-control" id="editShortDes" name="short_des" rows="2"></textarea>
        </div>

        <div class="col-md-4 mb-3">
          <label class="form-label">Lift Facility</label>
          <select class="form-select" id="editLift" name="lift_facility">
            <option value="">Select</option>
            <option value="Yes">Yes</option>
            <option value="No">No</option>
          </select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Bedrooms</label>
          <input type="number" class="form-control" id="editBedroomNum" name="bedroom_num">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Bathrooms</label>
          <input type="number" class="form-control" id="editBathroomNum" name="bathroom_num">
        </div>

        <div class="col-md-4 mb-3">
          <label class="form-label">Total Rooms</label>
          <input type="number" class="form-control" id="editTotalRoom" name="total_room">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Whom to Rent</label>
          <input type="text" class="form-control" id="editWhomToRent" name="whom_to_rent">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Booking Status</label>
          <select class="form-select" id="editIsBooked" name="is_booked">
            <option value="0">Available</option>
            <option value="1">Booked</option>
          </select>
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label">Approval Status</label>
          <select class="form-select" id="editApprovalStatus" name="approval_status">
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
          </select>
        </div>

        <hr class="mt-3 mb-3">

        <h5 class="mt-3">Location Details</h5>
        <div class="col-md-4 mb-3">
          <label class="form-label">Division</label>
          <input type="text" class="form-control" id="editDivision" name="division">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">District</label>
          <input type="text" class="form-control" id="editDistrict" name="district">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Thana</label>
          <input type="text" class="form-control" id="editThana" name="thana">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Ward No</label>
          <input type="number" class="form-control" id="editWardNo" name="ward_no">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">House No</label>
          <input type="text" class="form-control" id="editHouseNo" name="house_no">
        </div>
        <div class="col-12 mb-3">
          <label class="form-label">Address</label>
          <textarea class="form-control" id="editAddress" name="address" rows="2"></textarea>
        </div>

        <hr class="mt-3 mb-3">

        <h5 class="mt-3">Images (existing + upload new)</h5>
        <div class="row">
          <?php
          $fields = ['title_img','bedroom_img','bathroom_img','kitchen_img','extra_img'];
          foreach ($fields as $f) {
            ?>
            <div class="col-md-4 mb-3">
              <label class="form-label"><?= ucfirst(str_replace('_', ' ', $f)) ?></label>
              <img id="preview_<?= $f ?>" class="img-preview" src="" alt="No image">
              <input type="file" class="form-control" name="<?= $f ?>" id="<?= $f ?>">
            </div>
          <?php
          } ?>
        </div>

      </div>
      <div class="modal-footer">
        <button type="submit" name="update_apartment" class="btn btn-success">Save Changes</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Profile Modal (unchanged) -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="text" class="form-control mb-2" name="username" placeholder="Username" required>
        <input type="email" class="form-control mb-2" name="email" placeholder="Email" required>
        <input type="password" class="form-control mb-2" name="password" placeholder="Password">
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Save Changes</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.getElementById('sidebarToggle').addEventListener('click', () => {
    document.getElementById('sidebarMenu').classList.toggle('show');
  });

  const editButtons = document.querySelectorAll('.edit-apartment-btn');
  const editModal = new bootstrap.Modal(document.getElementById('editApartmentModal'));

  editButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('editAppartId').value = btn.dataset.id;
      document.getElementById('editTitle').value = btn.dataset.title;
      document.getElementById('editPrice').value = btn.dataset.price;
      document.getElementById('editSqft').value = btn.dataset.sqft;
      document.getElementById('editAvailableDate').value = btn.dataset.available_date;
      document.getElementById('editShortDes').value = btn.dataset.short_des;
      document.getElementById('editLift').value = btn.dataset.lift_facility;
      document.getElementById('editBedroomNum').value = btn.dataset.bedroom_num;
      document.getElementById('editBathroomNum').value = btn.dataset.bathroom_num;
      document.getElementById('editTotalRoom').value = btn.dataset.total_room;
      document.getElementById('editWhomToRent').value = btn.dataset.whom_to_rent;
      document.getElementById('editFloorNo').value = btn.dataset.floor_no;
      document.getElementById('editIsBooked').value = btn.dataset.is_booked;

      // Set approval status in modal
      let approvalStatus = btn.dataset.approval_status;
      if (!approvalStatus || approvalStatus === 'pending') {
        approvalStatus = 'pending';
      }
      const approvalSelect = document.getElementById('editApprovalStatus');
      Array.from(approvalSelect.options).forEach(opt => {
        opt.selected = (opt.value === approvalStatus);
      });

      // Populate location fields
      document.getElementById('editDivision').value = btn.dataset.division || '';
      document.getElementById('editDistrict').value = btn.dataset.district || '';
      document.getElementById('editThana').value = btn.dataset.thana || '';
      document.getElementById('editWardNo').value = btn.dataset.ward_no || '';
      document.getElementById('editHouseNo').value = btn.dataset.house_no || '';
      document.getElementById('editAddress').value = btn.dataset.address || '';

      const imgFields = ['title_img','bedroom_img','bathroom_img','kitchen_img','extra_img'];
      imgFields.forEach(f => {
        const previewEl = document.getElementById('preview_' + f);
        const fname = btn.dataset[f];
        if (fname) {
          previewEl.src = '../img/' + fname;
        } else {
          previewEl.src = '';
        }
      });

      editModal.show();
    });
  });
</script>
</body>
</html>
