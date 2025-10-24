<?php
include "dbconfig.php";
include "navbar.php";

$message = "";

if (isset($_POST['upload'])) {
    $title = $_POST['title'];
    $price = $_POST['price'];
    $short_des = $_POST['short_des'];
    $whom_to_rent = $_POST['whom_to_rent'];
    $total_room = $_POST['total_room'];
    $bedroom_num = $_POST['bedroom_num'];
    $bathroom_num = $_POST['bathroom_num'];
    $sqft = $_POST['sqft'];
    $lift = $_POST['lift'];
    $date = $_POST['date'];
    $floor_no = $_POST['floor_no'];
    $temp = $_SESSION['owner_id'];

    $sql = "INSERT INTO appartment(owner_id, price, sqft, available_date, short_des, lift_facility, bedroom_num, bathroom_num, total_room, whom_to_rent, floor_no, title)
            VALUES ('$temp', '$price', '$sqft', '$date', '$short_des', '$lift', '$bedroom_num', '$bathroom_num', '$total_room', '$whom_to_rent', '$floor_no', '$title')";
    $result = $conn->query($sql);

    if ($result) {
        $division = $_POST['division'];
        $district = $_POST['district'];
        $thana = $_POST['thana'];
        $ward_no = $_POST['ward_no'];
        $house_no = $_POST['house_no'];
        $address = $_POST['address'];

        $query = "SELECT appart_id FROM appartment WHERE owner_id='$temp' ORDER BY appart_id DESC LIMIT 1";
        $result = $conn->query($query);
        $row = $result->fetch_assoc();
        $appart_id = $row['appart_id'];

        $sql = "INSERT INTO location(appart_id, division, district, thana, ward_no, house_no, address)
                VALUES ('$appart_id', '$division', '$district', '$thana', '$ward_no', '$house_no', '$address')";
        $conn->query($sql);

        // ========== Image Upload Section ==========
        $uploadDir = 'img/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        function uploadImage($fieldName, $uploadDir) {
            $filename = basename($_FILES[$fieldName]['name']);
            $uniqueName = time() . '_' . $filename;
            $tempName = $_FILES[$fieldName]['tmp_name'];
            $targetPath = $uploadDir . $uniqueName;

            if (move_uploaded_file($tempName, $targetPath)) {
                return $uniqueName;
            }
            return null;
        }

        $title_img = uploadImage('uploadtitle', $uploadDir);
        $bed_img = uploadImage('uploadbed', $uploadDir);
        $bath_img = uploadImage('uploadbath', $uploadDir);
        $kitchen_img = uploadImage('uploadkitchen', $uploadDir);
        $extra_img = uploadImage('uploadadditional', $uploadDir);

        if ($title_img && $bed_img && $bath_img && $kitchen_img && $extra_img) {
            $sql = "INSERT INTO image (appart_id, title_img, bedroom_img, bathroom_img, kitchen_img, extra_img)
                    VALUES ('$appart_id', '$title_img', '$bed_img', '$bath_img', '$kitchen_img', '$extra_img')";
            $conn->query($sql);
            $message = "Successfully added!";
        } else {
            $message = "Error uploading one or more images.";
        }
        // ===========================================
    } else {
        $message = "Error: Unable to add property.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Ease - Add Apartment</title>
    <!-- css file link -->
    <link rel="stylesheet" href="index.css">
    <!-- Bootstrap link -->
    <link rel="stylesheet"href="css/bootstrap.min.css"></link>
    <scrip scr="js/bootstrap.bundle.min.js"></scrip>
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <br><br><br>
    <div class="container custom-form-container">
        <h2 class="text-center mb-4">Property Details</h2>
        <?php if ($message): ?>
            <div class="alert alert-info text-center"><?php echo $message; ?></div>
        <?php endif; ?>
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control" placeholder="Title" required>
            </div>
            <div class="form-group">
                <label>Price</label>
                <input type="text" name="price" class="form-control" placeholder="Price" required>
            </div>
            <div class="form-group">
                <label>Short Description</label>
                <textarea class="form-control" name="short_des" placeholder="Short Description" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>Whom to Rent</label>
                <select class="form-control" name="whom_to_rent" required>
                    <option value="" disabled selected>Select an option</option>
                    <option value="Family">Family</option>
                    <option value="Bachelor">Bachelor</option>
                    <option value="Any">Any</option>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Total Rooms</label>
                    <input type="number" name="total_room" class="form-control" placeholder="Total Rooms" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Number of Bedrooms</label>
                    <input type="number" name="bedroom_num" class="form-control" placeholder="Number of Bedrooms" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Number of Bathrooms</label>
                    <input type="number" name="bathroom_num" class="form-control" placeholder="Number of Bathrooms" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Square Feet</label>
                    <input type="number" name="sqft" class="form-control" placeholder="Square Feet" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Floor No</label>
                    <input type="number" name="floor_no" class="form-control" placeholder="Floor No" required>
                </div>
            </div>
            <div class="form-group">
                <label>Lift Facilities</label>
                <select class="form-control" name="lift" required>
                    <option value="" disabled selected>Select an option</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
            <div class="form-group">
                <label>Available Date</label>
                <input type="date" name="date" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Division</label>
                <select class="form-control" name="division" required>
                    <option value="" disabled selected>Select an option</option>
                    <option>Dhaka</option>
                    <option>Chattogram</option>
                    <option>Barisal</option>
                    <option>Khulna</option>
                    <option>Rajshahi</option>
                    <option>Rangpur</option>
                    <option>Mymensingh</option>
                    <option>Sylhet</option>
                </select>
            </div>
            <div class="form-group">
                <label>District</label>
                <input type="text" name="district" class="form-control" placeholder="District" required>
            </div>
            <div class="form-group">
                <label>Thana</label>
                <input type="text" name="thana" class="form-control" placeholder="Thana" required>
            </div>
            <div class="form-group">
                <label>Ward No</label>
                <input type="number" name="ward_no" class="form-control" placeholder="Ward No" required>
            </div>
            <div class="form-group">
                <label>House No</label>
                <input type="text" name="house_no" class="form-control" placeholder="House No" required>
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" class="form-control" placeholder="Address" required>
            </div>
            <div class="form-group">
                <label>Title Image</label>
                <input type="file" class="form-control-file" name="uploadtitle" required>
            </div>
            <div class="form-group">
                <label>Bedroom Image</label>
                <input type="file" class="form-control-file" name="uploadbed" required>
            </div>
            <div class="form-group">
                <label>Bathroom Image</label>
                <input type="file" class="form-control-file" name="uploadbath" required>
            </div>
            <div class="form-group">
                <label>Kitchen Image</label>
                <input type="file" class="form-control-file" name="uploadkitchen" required>
            </div>
            <div class="form-group">
                <label>Additional Image</label>
                <input type="file" class="form-control-file" name="uploadadditional" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block" name="upload">Submit</button>
        </form>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/js/bootstrap.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
