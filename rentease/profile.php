<?php
include "navbar.php";
include "dbconfig.php";
$var = 0;

// Handle profile update
if (isset($_POST['save_profile'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $user_id = $_SESSION['user_id'];
    $filename_img = $_FILES["profile_picture"]["name"];
    $tempname_img = $_FILES["profile_picture"]["tmp_name"];
    $folder_img = "./img/" . $filename_img;

    if ($_SESSION['account_type'] == 'Owner') {
        $update_query = "UPDATE owner SET username='$name', phone_num='$phone' WHERE user_id='$user_id'";
    } else {
        $update_query = "UPDATE resident SET username='$name', phone_num='$phone' WHERE user_id='$user_id'";
    }

    if (move_uploaded_file($tempname_img, $folder_img)) {
        $img_query = "UPDATE users SET profile_pic = '$filename_img' WHERE user_id = '$user_id'";
        $conn->query($img_query);
        $for_img = "SELECT * FROM users WHERE user_id = '$user_id'";
        $res = $conn->query($for_img);
        if ($res) {
            $row = $res->fetch_assoc();
            $_SESSION['profile_pic'] = $row['profile_pic'];
        }
    }

    $res2 = $conn->query($update_query);
    if ($res2) {
        $_SESSION['username'] = $name;
        $_SESSION['phone_num'] = $phone;
    }
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rent Ease - User Profile</title>
  <!-- css file link -->
    <link rel="stylesheet" href="index.css">
    <!-- Bootstrap link -->
    <link rel="stylesheet"href="css/bootstrap.min.css"></link>
    <script scr="js/bootstrap.bundle.min.js"></script>
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>
  <br /><br /><br />
  <?php
  // If viewing someone else’s profile
  if (isset($_GET['id']) && $_GET['id'] != 0 && $_GET['id'] != -1) {
      $booking_resident_id = $_GET['id'];
      if (isset($_GET['x']) && $_GET['x'] == 1) {
          $sql1 = "SELECT * FROM resident INNER JOIN users ON resident.user_id = users.user_id WHERE resident.resident_id = '$booking_resident_id'";
      } else {
          $sql1 = "SELECT * FROM owner INNER JOIN users ON owner.user_id = users.user_id WHERE owner.owner_id = '$booking_resident_id'";
      }
      $result1 = $conn->query($sql1);
      if ($result1) {
          $row1 = $result1->fetch_assoc();
          $_SESSION['username__'] = $row1['username'];
          $_SESSION['phone_num__'] = $row1['phone_num'];
          $_SESSION['email__'] = $row1['email'];
          $_SESSION['account_type__'] = $row1['account_type'];
          $_SESSION['user_id__'] = $row1['user_id'];
          $_SESSION['profile_pic__'] = $row1['profile_pic'];
      }
  }
  ?>
  <div class="container my-4">
    <h1 class="text-center mb-4">Profile</h1>
    <div class="row">
      <div class="col-md-4 text-center">
        <div class="card">
          <div class="card-body">
            <?php
            $id = isset($_GET['id']) ? $_GET['id'] : -1;
            if ($id == -1) {
                $display_pic = $_SESSION['profile_pic'];
            } elseif ($id == 0) {
                $display_pic = $_SESSION['profile_pic_'];
            } else {
                $display_pic = $_SESSION['profile_pic__'];
            }
            ?>
            <img src="./img/<?php echo htmlspecialchars($display_pic); ?>" alt="Profile Picture" class="profile-pic mb-3" />

            

            <h3>
              <?php
              if ($id == -1) echo $_SESSION['username'];
              elseif ($id == 0) echo $_SESSION['username_'];
              else echo $_SESSION['username__'];
              ?>
            </h3>
          </div>
        </div>
      </div>

      <div class="col-md-8">
        <div class="card">
          <div class="card-body">
            <h4>Personal Information</h4>
            <p>Name: <strong>
              <?php
              if ($id == -1) echo $_SESSION['username'];
              elseif ($id == 0) echo $_SESSION['username_'];
              else echo $_SESSION['username__'];
              ?>
            </strong></p>
            <p>Email: <strong>
              <?php
              if ($id == -1) echo $_SESSION['email'];
              elseif ($id == 0) echo $_SESSION['email_'];
              else echo $_SESSION['email__'];
              ?>
            </strong></p>
            <p>Phone: <strong>
              <?php
              if ($id == -1) echo $_SESSION['phone_num'];
              elseif ($id == 0) echo $_SESSION['phone_num_'];
              else echo $_SESSION['phone_num__'];
              ?>
            </strong></p>
            <p>Account Type: <strong>
              <?php
              if ($id == -1) echo $_SESSION['account_type'];
              elseif ($id == 0) echo $_SESSION['account_type_'];
              else echo $_SESSION['account_type__'];
              ?>
            </strong></p>

            <?php
            if (((!empty($_SESSION['owner_id']) && ($id == -1 || $_SESSION['owner_id'] == $_SESSION['owner_id_'])) ||
                 (!empty($_SESSION['resident_id']) && $id == -1))) {
                echo '<button class="btn btn-primary btn-edit" data-toggle="modal" data-target="#editProfileModal">Edit Information</button>';
            }
            if (((!empty($_SESSION['owner_id']) && $id != -1 && !($_SESSION['owner_id'] == $_SESSION['owner_id_'])) ||
                 (!empty($_SESSION['resident_id']) && $id != -1))) {
                echo '<a href="message.php?ed=' . intval($id) . '"><button class="btn btn-primary btn-edit">Message</button></a>';
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Profile Modal -->
  <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="profilePicture">Profile Picture</label>
              <input type="file" class="form-control-file" id="profilePicture" name="profile_picture" />
            </div>
            <div class="form-group">
              <label for="name">Name</label>
              <input
                type="text"
                class="form-control"
                id="name"
                name="name"
                value="<?php echo htmlspecialchars($_SESSION['username']); ?>"
              />
            </div>
            <div class="form-group">
              <label for="phone">Phone</label>
              <input
                type="text"
                class="form-control"
                id="phone"
                name="phone"
                value="<?php echo htmlspecialchars($_SESSION['phone_num']); ?>"
              />
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button name="save_profile" type="submit" class="btn btn-primary">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>



  <!-- Apartments listing -->
  <div class="container my-5 d-grid gap-5">
  <?php
  if ($id == 0 || $id == -1) {
      if (empty($_SESSION['account_type_']) || empty($_SESSION['account_type']) || ($_SESSION['account_type_'] == 'Owner' && $id == 0) || ($_SESSION['account_type'] == 'Owner')) {
          $owner_id = (!$id) ? $_SESSION['owner_id_'] : $_SESSION['owner_id'];
          // Modified query: only select approved apartments for non-owner visitors
          if (!empty($_SESSION['owner_id']) && $_SESSION['owner_id'] == $owner_id) {
              // the owner viewing own profile: show all
              $sql = "SELECT appartment.*, location.thana, location.district, image.title_img 
                      FROM appartment
                      INNER JOIN location ON appartment.appart_id = location.appart_id
                      INNER JOIN image ON appartment.appart_id = image.appart_id
                      WHERE appartment.owner_id = '$owner_id'";
          } else {
              // others see only those approved
              $sql = "SELECT appartment.*, location.thana, location.district, image.title_img 
                      FROM appartment
                      INNER JOIN location ON appartment.appart_id = location.appart_id
                      INNER JOIN image ON appartment.appart_id = image.appart_id
                      WHERE appartment.owner_id = '$owner_id' AND appartment.approval_status = 'approved'";
          }

          $result = $conn->query($sql);
          ?>
          <div class="container">
            <div class="row g-0 gx-5 align-items-end">
              <div class="col-lg-6">
                <div class="text-start mx-auto mb-5 wow slideInLeft" data-wow-delay="0.1s">
                  <?php
                  if (!empty($_SESSION['owner_id']) && ($id || $_SESSION['owner_id'] == $_SESSION['owner_id_'])) {
                      echo '<h3 class="mb-3">Appartment Added by Yourself</h3>';
                  }
                  if (empty($_SESSION['owner_id']) || (!$id && !($_SESSION['owner_id'] == $_SESSION['owner_id_']))) {
                      echo '<h3 class="mb-3">More From ' . htmlspecialchars($_SESSION['username_'] ?? 'Unknown User') . '</h3>';

                  }
                  ?>
                </div>
              </div>
              <div class="col-lg-6 text-start text-lg-end wow slideInRight" data-wow-delay="0.1s">
                <form method="POST" action="">
                  <ul class="nav nav-pills d-inline-flex justify-content-end mb-5">
                    <li class="nav-item me-2">
                      <?php if ($id == -1) { ?>
                        <button type="submit" name="for_rent" class="btn btn-outline-primary <?php if (!isset($_POST['booked']) || isset($_POST['for_rent'])) echo 'active'; ?>" data-bs-toggle="pill">
                          For Rent
                        </button>
                      <?php } else { ?>
                        <a class="btn btn-outline-primary active" data-bs-toggle="pill">For Rent</a>
                      <?php } ?>
                    </li>
                    <?php if ($id == -1) { ?>
                    <li class="nav-item me-2">
                      <button type="submit" name="booked" class="btn btn-outline-primary <?php if (isset($_POST['booked'])) echo 'active'; ?>" data-bs-toggle="pill">
                        Booked
                      </button>
                    </li>
                    <?php } ?>
                  </ul>
                </form>
              </div>
            </div>

            <?php
            if (isset($_POST['booked'])) $var = 1;
            if (isset($_POST['for_rent'])) $var = 0;
            ?>

            <div class="tab-content">
              <div id="tab-1" class="tab-pane fade show p-0 active">
                <div class="row g-4">
                  <?php
                  while ($row = mysqli_fetch_assoc($result)) {
                      if ($row['is_booked'] == $var) {
                          ?>
                          <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="property-item rounded overflow-hidden">
                              <div class="position-relative overflow-hidden">
                                <a href="apartmentDetails.php?id=<?php echo intval($row['appart_id']); ?>">
                                  <img class="img-fluid" src="./img/<?php echo htmlspecialchars($row['title_img']); ?>" alt="">
                                </a>

                                <?php
                                // If this is the owner viewing their own listing, show status
                                if (!empty($_SESSION['owner_id']) && $_SESSION['owner_id'] == $row['owner_id']) {
                                    $status = isset($row['approval_status']) ? strtolower($row['approval_status']) : 'pending';
                                    $badgeClass = 'bg-secondary';
                                    if ($status === 'approved') $badgeClass = 'bg-success';
                                    elseif ($status === 'rejected') $badgeClass = 'bg-danger';
                                    elseif ($status === 'pending') $badgeClass = 'bg-warning text-dark';
                                    echo '<div class="position-absolute end-0 top-0 m-4 py-1 px-3 rounded ' . $badgeClass . '">'
                                         . ucfirst($status) .
                                         '</div>';
                                }
                                ?>

                                <div class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">For Rent</div>
                                <div class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3">Appartment</div>
                              </div>
                              <div class="p-4 pb-0">
                                <h5 class="text-primary mb-3"><?php echo htmlspecialchars($row['price']); ?></h5>
                                <a class="d-block h5 mb-2" href="apartmentDetails.php?id=<?php echo intval($row['appart_id']); ?>"><?php echo htmlspecialchars($row['title']); ?></a>
                                <p><i class="fa fa-map-marker-alt text-primary me-2"></i><?php echo htmlspecialchars($row['thana'] . ", " . $row['district']); ?></p>
                              </div>
                              <div class="d-flex border-top">
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-ruler-combined text-primary me-2"></i><?php echo htmlspecialchars($row['sqft']); ?> sqft</small>
                                <small class="flex-fill text-center border-end py-2"><i class="fa fa-bed text-primary me-2"></i><?php echo htmlspecialchars($row['bedroom_num']); ?> Bed</small>
                                <small class="flex-fill text-center py-2"><i class="fa fa-bath text-primary me-2"></i><?php echo htmlspecialchars($row['bathroom_num']); ?> Bath</small>
                              </div>
                            </div>
                          </div>
                          <?php
                      }
                  }
                  $conn->close();
                  ?>
                </div>
              </div>
            </div>
          </div>
          <?php
      }
  }
  $_SESSION['owner_id_'] = "";
  ?>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/js/bootstrap.min.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
