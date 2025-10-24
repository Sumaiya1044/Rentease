<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "dbconfig.php";

$cnt = 0;

// Get search query (from either search or location)
$search = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
} elseif (isset($_GET['location'])) {
    $search = trim($_GET['location']);
}

// Base query
$query = "
    SELECT a.*, i.title_img, l.address, l.thana, l.district
    FROM appartment a
    LEFT JOIN image i ON a.appart_id = i.appart_id
    LEFT JOIN location l ON a.appart_id = l.appart_id
    WHERE a.is_booked = 0 AND a.approval_status = 'approved'
";

// Add search filter if available
if (!empty($search)) {
    // Escape to avoid SQL injection
    $search_esc = $conn->real_escape_string($search);
    $query .= " AND (
        l.address LIKE '%$search_esc%' OR 
        l.thana LIKE '%$search_esc%' OR 
        l.district LIKE '%$search_esc%'
    )";
}

// You can add ordering, e.g. newest first
$query .= " ORDER BY a.appart_id DESC";

$result = $conn->query($query);

if (!$result) {
    echo "Query failed: " . $conn->error;
    exit;
}
?>

<div class="tab-content">
    <div id="tab-1" class="tab-pane fade show p-0 active">
        <div class="row g-4">
            <?php
            while ($row = $result->fetch_assoc()) {
                if ($cnt == 6 && isset($_SESSION['apart_cnt']) && $_SESSION['apart_cnt'] == 0) {
                    break;
                }
                
                // Just a double check, though query filters this already
                if ($row['is_booked'] == 0 && $row['approval_status'] == 'approved') {
                    $cnt++;
                    
                    // Image from image table
                    $img = $row['title_img'];
                    $img_path = "img/" . htmlspecialchars($img);
                    ?>
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="property-item rounded overflow-hidden">
                            <div class="position-relative overflow-hidden">
                                <a href="apartmentDetails.php?id=<?php echo $row['appart_id']; ?>">
                                    <img class="img-fluid" src="<?php echo $img_path; ?>" alt="Apartment Image">
                                </a>
                                <div class="bg-primary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">For Rent</div>
                                <div class="bg-white rounded-top text-primary position-absolute start-0 bottom-0 mx-4 pt-1 px-3">Appartment</div>
                            </div>
                            <div class="p-4 pb-0">
                                <h5 class="text-primary mb-3">Tk. <?php echo htmlspecialchars($row['price']); ?>/Month</h5>
                                <a class="d-block h5 mb-2" href="apartmentDetails.php?id=<?php echo $row['appart_id']; ?>">
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </a>
                                <p><i class="fa fa-calendar-alt text-primary me-2"></i> Available from: <?php echo htmlspecialchars($row['available_date']); ?></p>
                                <p><small>Location: <?php 
                                    echo htmlspecialchars($row['address']) . ', ' . htmlspecialchars($row['thana']) . ', ' . htmlspecialchars($row['district']); 
                                ?></small></p>
                            </div>
                            <div class="d-flex border-top">
                                <small class="flex-fill text-center border-end py-2">
                                    <i class="fa fa-ruler-combined text-primary me-2"></i><?php echo htmlspecialchars($row['sqft']); ?> sqft
                                </small>
                                <small class="flex-fill text-center border-end py-2">
                                    <i class="fa fa-bed text-primary me-2"></i><?php echo htmlspecialchars($row['bedroom_num']); ?> Bed
                                </small>
                                <small class="flex-fill text-center py-2">
                                    <i class="fa fa-bath text-primary me-2"></i><?php echo htmlspecialchars($row['bathroom_num']); ?> Bath
                                </small>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            $conn->close();
            $_SESSION['apart_cnt'] = 0;
            ?>
        </div>
    </div>
</div>
