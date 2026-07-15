<?php
include_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/config/db.php';

// Only logged-in admin can view orders
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

// FETCH ORDERS WITH USER NAME (WITH USER & STATUS FILTER SUPPORT)
$userIdFilter = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
$statusFilter = isset($_GET['status']) ? trim($_GET['status']) : '';
$filterActive = false;
$filteredUserName = "";

$conditions = [];
$params = [];
$types = "";

if ($userIdFilter > 0) {
  $conditions[] = "o.user_id = ?";
  $params[] = $userIdFilter;
  $types .= "i";
  
  // Fetch filtered user's name for display in banner
  $userQuery = $conn->prepare("SELECT name FROM users WHERE id = ? LIMIT 1");
  $userQuery->bind_param("i", $userIdFilter);
  $userQuery->execute();
  $userRes = $userQuery->get_result();
  if ($userRes->num_rows > 0) {
    $filteredUserName = $userRes->fetch_assoc()['name'];
  }
  $filterActive = true;
}

if ($statusFilter !== '') {
  // If status is 'Pending', we display both Pending and Confirmed
  if (strtolower($statusFilter) === 'pending') {
    $conditions[] = "(o.order_status = 'Pending' OR o.order_status = 'Confirmed')";
  } else {
    $conditions[] = "o.order_status = ?";
    $params[] = $statusFilter;
    $types .= "s";
  }
  $filterActive = true;
}

$whereClause = "";
if (count($conditions) > 0) {
  $whereClause = "WHERE " . implode(" AND ", $conditions);
}

// Pagination setup
$limit = 15;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Fetch total records count
$countQuery = "SELECT COUNT(*) as total FROM orders o LEFT JOIN users u ON o.user_id = u.id $whereClause";
if (count($conditions) > 0) {
  $cStmt = $conn->prepare($countQuery);
  if ($types !== "") {
    $cStmt->bind_param($types, ...$params);
  }
  $cStmt->execute();
  $totalRows = $cStmt->get_result()->fetch_assoc()['total'];
} else {
  $totalRows = $conn->query($countQuery)->fetch_assoc()['total'];
}
$totalPages = ceil($totalRows / $limit);
if ($totalPages < 1) $totalPages = 1;

$queryStr = "
  SELECT o.*, u.name 
  FROM orders o
  LEFT JOIN users u ON o.user_id = u.id
  $whereClause
  ORDER BY o.order_id DESC
";

if (count($conditions) > 0) {
  $queryStr .= " LIMIT ? OFFSET ?";
  $stmt = $conn->prepare($queryStr);
  $bindTypes = $types . "ii";
  $bindParams = array_merge($params, [$limit, $offset]);
  $stmt->bind_param($bindTypes, ...$bindParams);
  $stmt->execute();
  $result = $stmt->get_result();
} else {
  $result = $conn->query($queryStr . " LIMIT $limit OFFSET $offset");
}

// COMPUTE METRICS COUNTS FOR FILTER CARDS
$counts = [
  'total' => 0,
  'pending' => 0,
  'shipped' => 0,
  'delivered' => 0,
  'cancelled' => 0,
  'returned' => 0
];

$countQueryStr = "SELECT order_status, COUNT(*) as cnt FROM orders GROUP BY order_status";
if ($userIdFilter > 0) {
  $countQueryStr = "SELECT order_status, COUNT(*) as cnt FROM orders WHERE user_id = $userIdFilter GROUP BY order_status";
}
$resCounts = $conn->query($countQueryStr);
while ($row = $resCounts->fetch_assoc()) {
  $st = strtolower($row['order_status']);
  $cnt = (int)$row['cnt'];
  $counts['total'] += $cnt;
  
  if ($st === 'pending' || $st === 'confirmed') {
    $counts['pending'] += $cnt;
  } elseif ($st === 'shipped') {
    $counts['shipped'] = $cnt;
  } elseif ($st === 'delivered') {
    $counts['delivered'] = $cnt;
  } elseif ($st === 'cancelled') {
    $counts['cancelled'] = $cnt;
  } elseif ($st === 'returned') {
    $counts['returned'] = $cnt;
  }
}

function getPageUrl($pageNum, $statusFilter, $userIdFilter) {
  $params = ['page' => $pageNum];
  if ($statusFilter !== '') {
    $params['status'] = $statusFilter;
  }
  if ($userIdFilter > 0) {
    $params['user_id'] = $userIdFilter;
  }
  return '?' . http_build_query($params);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Orders</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/dark_mode.css" rel="stylesheet">
  <script src="assets/dark_mode.js"></script>


  <style>
    body {
      background: #f1f5f9;
    }

    .topbar {
      background: #fff;
      padding: 15px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
    }

    .table thead {
      background: #0f172a;
      color: #fff;
    }

    .table tbody tr:hover {
      background: #f8fafc;
      transition: 0.2s;
    }

    .container {
      max-width: 1100px;
    }
    .hover-grow {
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .hover-grow:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.1) !important;
    }
    .ring-active {
      outline: 3px solid #0d6efd;
      outline-offset: 2px;
    }
    @keyframes pulse-glowing {
      0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.7); }
      70% { transform: scale(1); box-shadow: 0 0 0 5px rgba(25, 135, 84, 0); }
      100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(25, 135, 84, 0); }
    }
    .animate-pulse {
      animation: pulse-glowing 2s infinite;
    }
  </style>
</head>

<body>

  <div class="topbar position-relative">
    
    <!-- Left side: Back Button + Admin Info -->
    <div class="d-flex align-items-center gap-3">
      <a href="dashboard.php" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Back
      </a>
      <span class="text-muted small">
        <i class="bi bi-person-badge text-primary me-1"></i>
        Admin: <strong><?php echo htmlspecialchars(ucfirst($_SESSION['admin'])); ?></strong>
        <span class="ms-2 px-2 py-1 bg-success-subtle text-success border border-success-subtle rounded-pill" style="font-size: 11px; font-weight: 500;">
          <span class="d-inline-block bg-success rounded-circle me-1 animate-pulse" style="width: 7px; height: 7px; vertical-align: middle;"></span>
          Active
        </span>
      </span>
    </div>

    <!-- Center: Title -->
    <h5 class="mb-0 position-absolute start-50 translate-middle-x">Orders Management</h5>

    <!-- Right side: Dark Mode + Clock -->
    <div class="d-flex align-items-center gap-3">
      <div class="dark-toggle-wrap">
        <i class="bi bi-sun"></i>
        <div class="dark-toggle" id="darkToggle" onclick="handleDarkToggle()">
          <div class="knob"></div>
        </div>
        <i class="bi bi-moon-stars"></i>
      </div>
      
      <span class="fw-semibold text-muted border-start ps-3 d-none d-md-inline-block" id="topbarClock" style="font-size: 14px;">
        <i class="bi bi-clock me-1 text-primary"></i> --:--:-- --
      </span>
    </div>

  </div>

  <div class="container mt-4">

    <?php if ($filterActive) { ?>
      <div class="alert alert-info d-flex justify-content-between align-items-center mb-3">
        <div>
          <i class="bi bi-funnel-fill me-2"></i>
          Active Filters: 
          <?php if ($userIdFilter > 0) { ?>
            User: <strong><?php echo htmlspecialchars($filteredUserName ?: 'ID #'.$userIdFilter); ?></strong>
          <?php } ?>
          <?php if ($statusFilter !== '') { ?>
            <?php echo $userIdFilter > 0 ? ' &bull; ' : ''; ?>
            Status: <span class="badge bg-secondary"><?php echo htmlspecialchars($statusFilter); ?></span>
          <?php } ?>
        </div>
        <a href="orders.php" class="btn btn-sm btn-outline-info text-dark">Clear All Filters</a>
      </div>
    <?php } ?>

    <!-- Interactive Status Metrics Cards Row -->
    <div class="row g-3 mb-4">
      
      <!-- Total Orders Card -->
      <div class="col-6 col-md-2">
        <a href="?status=<?php echo $userIdFilter > 0 ? '&user_id='.$userIdFilter : ''; ?>" class="text-decoration-none">
          <div class="card text-center p-3 border-0 bg-secondary text-white shadow-sm hover-grow <?php echo $statusFilter === '' ? 'ring-active' : ''; ?>">
            <div class="small">All Orders</div>
            <h3 class="fw-bold mb-0 mt-1"><?php echo $counts['total']; ?></h3>
          </div>
        </a>
      </div>

      <!-- Pending Card -->
      <div class="col-6 col-md-2">
        <a href="?status=Pending<?php echo $userIdFilter > 0 ? '&user_id='.$userIdFilter : ''; ?>" class="text-decoration-none">
          <div class="card text-center p-3 border-0 bg-warning text-dark shadow-sm hover-grow <?php echo strtolower($statusFilter) === 'pending' ? 'ring-active' : ''; ?>">
            <div class="small">Pending</div>
            <h3 class="fw-bold mb-0 mt-1"><?php echo $counts['pending']; ?></h3>
          </div>
        </a>
      </div>

      <!-- Shipped Card -->
      <div class="col-6 col-md-2">
        <a href="?status=Shipped<?php echo $userIdFilter > 0 ? '&user_id='.$userIdFilter : ''; ?>" class="text-decoration-none">
          <div class="card text-center p-3 border-0 bg-info text-white shadow-sm hover-grow <?php echo strtolower($statusFilter) === 'shipped' ? 'ring-active' : ''; ?>">
            <div class="small">Shipped</div>
            <h3 class="fw-bold mb-0 mt-1"><?php echo $counts['shipped']; ?></h3>
          </div>
        </a>
      </div>

      <!-- Delivered Card -->
      <div class="col-6 col-md-2">
        <a href="?status=Delivered<?php echo $userIdFilter > 0 ? '&user_id='.$userIdFilter : ''; ?>" class="text-decoration-none">
          <div class="card text-center p-3 border-0 bg-success text-white shadow-sm hover-grow <?php echo strtolower($statusFilter) === 'delivered' ? 'ring-active' : ''; ?>">
            <div class="small">Delivered</div>
            <h3 class="fw-bold mb-0 mt-1"><?php echo $counts['delivered']; ?></h3>
          </div>
        </a>
      </div>

      <!-- Cancelled Card -->
      <div class="col-6 col-md-2">
        <a href="?status=Cancelled<?php echo $userIdFilter > 0 ? '&user_id='.$userIdFilter : ''; ?>" class="text-decoration-none">
          <div class="card text-center p-3 border-0 bg-danger text-white shadow-sm hover-grow <?php echo strtolower($statusFilter) === 'cancelled' ? 'ring-active' : ''; ?>">
            <div class="small">Cancelled</div>
            <h3 class="fw-bold mb-0 mt-1"><?php echo $counts['cancelled']; ?></h3>
          </div>
        </a>
      </div>

      <!-- Returned Card -->
      <div class="col-6 col-md-2">
        <a href="?status=Returned<?php echo $userIdFilter > 0 ? '&user_id='.$userIdFilter : ''; ?>" class="text-decoration-none">
          <div class="card text-center p-3 border-0 text-white shadow-sm hover-grow <?php echo strtolower($statusFilter) === 'returned' ? 'ring-active' : ''; ?>" style="background-color: #fd7e14 !important;">
            <div class="small">Returned</div>
            <h3 class="fw-bold mb-0 mt-1"><?php echo $counts['returned']; ?></h3>
          </div>
        </a>
      </div>

    </div>

    <div class="card">
      <div class="card-body">

        <h6 class="mb-3">All Orders</h6>

        <div class="table-responsive">
          <table class="table table-hover align-middle">

            <thead>
              <tr>
                <th>S.no.</th>
                <th>User</th>
                <th>Products</th>
                <th>Address</th> <!-- NEW -->
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>

              <?php $i = 1;
              while ($row = $result->fetch_assoc()) { ?>

                <tr>
                  <td><?= $i++; ?></td>

                  <!-- USER -->
                  <td>
                    <i class="bi bi-person-circle"></i>
                    <?= htmlspecialchars($row['name'] ?? 'Guest'); ?>
                  </td>

                  <!-- PRODUCTS -->
                  <td>
                    <?php
                    $itemStmt = $conn->prepare(
                      "SELECT oi.*, p.name
                       FROM order_items oi
                       JOIN products p ON oi.product_id = p.id
                       WHERE oi.order_id = ?"
                    );
                    $itemStmt->bind_param("i", $row['order_id']);
                    $itemStmt->execute();
                    $items = $itemStmt->get_result();

                    while ($item = $items->fetch_assoc()) {
                      echo "<div>" . htmlspecialchars($item['name']) . " (" . (int) $item['quantity'] . ")</div>";
                    }
                    ?>
                  </td>

                  <!-- ADDRESS (NEW) -->
                  <td>
                    <?php
                    $addrStmt = $conn->prepare("SELECT * FROM order_addresses WHERE order_id = ?");
                    $addrStmt->bind_param("i", $row['order_id']);
                    $addrStmt->execute();
                    $addr = $addrStmt->get_result();

                    if ($addr->num_rows > 0) {
                      $a = $addr->fetch_assoc();

                      echo "<div><strong>" . htmlspecialchars($a['name']) . "</strong></div>";
                      echo "<div>" . htmlspecialchars($a['address']) . "</div>";
                      echo "<div>" . htmlspecialchars($a['city'] . " - " . $a['pincode']) . "</div>";
                      echo "<div>" . htmlspecialchars($a['mobile']) . "</div>";
                    } else {
                      echo "<span class='text-muted'>No Address</span>";
                    }
                    ?>
                  </td>

                  <!-- TOTAL -->
                  <td><strong>₹<?= htmlspecialchars($row['total_amount']); ?></strong></td>

                  <!-- PAYMENT -->
                  <td>
                    <span class="badge bg-info mb-1"><?= htmlspecialchars($row['payment_method']); ?></span><br>
                    <select class="form-select form-select-sm payment-change" data-id="<?= $row['order_id']; ?>" style="font-size: 11px; padding: 2px 5px; width: auto; display: inline-block;">
                      <option value="Pending" <?php echo trim($row['payment_status']) === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                      <option value="Paid" <?php echo trim($row['payment_status']) === 'Paid' ? 'selected' : ''; ?>>Paid</option>
                    </select>
                  </td>

                  <!-- STATUS -->
                  <td>
                    <?php
                    $currStatus = trim($row['order_status']);
                    if ($currStatus === 'Cancelled') {
                      echo '<span class="badge bg-danger">Cancelled</span>';
                    } elseif ($currStatus === 'Returned') {
                      echo '<span class="badge bg-dark" style="background-color: #fd7e14 !important;">Returned</span>';
                    } elseif ($currStatus === 'Delivered') {
                      echo '<span class="badge bg-success">Delivered</span>';
                    } else {
                      $statuses = ['Pending', 'Confirmed', 'Shipped', 'Delivered'];
                    ?>
                      <select class="form-select form-select-sm status-change" data-id="<?= $row['order_id']; ?>">
                        <?php
                        foreach ($statuses as $s) {
                          $selected = ($currStatus == $s) ? 'selected' : '';
                          echo "<option $selected>$s</option>";
                        }
                        ?>
                      </select>
                    <?php } ?>

                    <?php if ($currStatus === 'Shipped' || $currStatus === 'Delivered') { ?>
                      <div class="mt-2">
                        <button class="btn btn-xs btn-outline-primary edit-shipping-btn" style="font-size: 11px; padding: 2px 6px;" 
                                data-id="<?= $row['order_id']; ?>" 
                                data-courier="<?= htmlspecialchars($row['courier_name'] ?? ''); ?>" 
                                data-tracking="<?= htmlspecialchars($row['tracking_id'] ?? ''); ?>" 
                                data-url="<?= htmlspecialchars($row['tracking_url'] ?? ''); ?>">
                          <i class="bi bi-truck"></i> Shipping Info
                        </button>
                      </div>
                    <?php } ?>
                  </td>

                  <!-- DATE -->
                  <td><?= date("d M Y", strtotime($row['order_date'])); ?></td>

                  <!-- ACTION -->
                  <td>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="<?= $row['order_id']; ?>">
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>

                </tr>

              <?php } ?>

            </tbody>

          </table>
        </div>

        <!-- Pagination Controls -->
        <?php if ($totalPages > 1) { ?>
          <nav class="mt-3">
            <ul class="pagination justify-content-center">
              <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                <a class="page-link" href="<?php echo getPageUrl($page - 1, $statusFilter, $userIdFilter); ?>">Previous</a>
              </li>
              <?php for ($p = 1; $p <= $totalPages; $p++) { ?>
                <li class="page-item <?php echo $page == $p ? 'active' : ''; ?>">
                  <a class="page-link" href="<?php echo getPageUrl($p, $statusFilter, $userIdFilter); ?>"><?php echo $p; ?></a>
                </li>
              <?php } ?>
              <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                <a class="page-link" href="<?php echo getPageUrl($page + 1, $statusFilter, $userIdFilter); ?>">Next</a>
              </li>
            </ul>
          </nav>
        <?php } ?>

      </div>
    </div>

  </div>

  <!-- JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <script>
    // UPDATE STATUS
    $('.status-change').change(function() {
      let id = $(this).data('id');
      let status = $(this).val();

      if (status === 'Shipped') {
        // Trigger shipping modal automatically
        $('#ship_order_id').val(id);
        $('#ship_courier').val('');
        $('#ship_tracking_id').val('');
        $('#ship_tracking_url').val('');
        $('#ship_tracking_url').prop('readonly', false);
        $('#shippingModal').data('pendingStatus', 'Shipped');
        
        const modal = new bootstrap.Modal(document.getElementById('shippingModal'));
        modal.show();
      } else {
        $.post('update_order.php', {
          order_id: id,
          status: status
        }, function() {
          alert('Status Updated');
          location.reload();
        });
      }
    });

    // UPDATE PAYMENT STATUS
    $('.payment-change').change(function() {
      let id = $(this).data('id');
      let status = $(this).val();

      $.post('update_payment_status.php', {
        order_id: id,
        status: status
      }, function(res) {
        if (res === 'ok') {
          alert('Payment Status Updated');
        } else {
          alert('Failed to update payment status');
        }
      });
    });

    // DELETE ORDER
    $('.delete-btn').click(function() {
      if (confirm('Delete this order?')) {
        let id = $(this).data('id');

        $.post('delete_order.php', {
          id: id
        }, function() {
          location.reload();
        });
      }
    });

    // OPEN SHIPPING MODAL MANUALLY
    $('.edit-shipping-btn').click(function() {
      let id = $(this).data('id');
      let courier = $(this).data('courier');
      let tracking = $(this).data('tracking');
      let url = $(this).data('url');

      $('#ship_order_id').val(id);
      $('#ship_courier').val(courier);
      $('#ship_tracking_id').val(tracking);
      $('#ship_tracking_url').val(url);
      $('#shippingModal').removeData('pendingStatus'); // clear if any

      autoGenerateTrackingUrl();

      const modal = new bootstrap.Modal(document.getElementById('shippingModal'));
      modal.show();
    });

    // TRACKING LINK AUTO-GENERATOR HELPERS
    function autoGenerateTrackingUrl() {
      const courier = $('#ship_courier').val();
      const awb = $('#ship_tracking_id').val().trim();
      const urlInput = $('#ship_tracking_url');

      if (!awb) {
        urlInput.val('');
        return;
      }

      if (courier === 'Delhivery') {
        urlInput.val('https://www.delhivery.com/track/package/' + awb);
        urlInput.prop('readonly', true);
      } else if (courier === 'Blue Dart') {
        urlInput.val('https://www.bluedart.com/tracking?awb=' + awb);
        urlInput.prop('readonly', true);
      } else if (courier === 'DTDC') {
        urlInput.val('https://www.dtdc.in/tracking/tracking_results.asp?ctAvbNo=' + awb);
        urlInput.prop('readonly', true);
      } else if (courier === 'Speed Post') {
        urlInput.val('https://www.indiapost.gov.in/_layouts/15/dop.portal.tracking/tracksp.aspx?trackId=' + awb);
        urlInput.prop('readonly', true);
      } else if (courier === 'Shiprocket') {
        urlInput.val('https://shiprocket.co/tracking/' + awb);
        urlInput.prop('readonly', true);
      } else if (courier === 'Other') {
        urlInput.prop('readonly', false);
      } else {
        urlInput.val('');
        urlInput.prop('readonly', false);
      }
    }

    $('#ship_courier, #ship_tracking_id').on('input change', autoGenerateTrackingUrl);

    // SUBMIT SHIPPING FORM
    $(document).on('submit', '#shippingForm', function(e) {
      e.preventDefault();
      let orderId = $('#ship_order_id').val();
      let courier = $('#ship_courier').val();
      let tracking = $('#ship_tracking_id').val();
      let url = $('#ship_tracking_url').val();
      let pendingStatus = $('#shippingModal').data('pendingStatus');

      $.post('update_shipping.php', {
        order_id: orderId,
        courier_name: courier,
        tracking_id: tracking,
        tracking_url: url
      }, function(res) {
        if (res.success) {
          if (pendingStatus) {
            // Update order status now
            $.post('update_order.php', {
              order_id: orderId,
              status: pendingStatus
            }, function() {
              alert('Order status updated to Shipped and Tracking details saved.');
              location.reload();
            });
          } else {
            alert('Shipping details updated successfully.');
            location.reload();
          }
        } else {
          alert(res.message || 'Failed to update shipping details');
        }
      });
    });

    // Dark mode toggle (applies site-wide via localStorage — see assets/dark-mode.js)
    function handleDarkToggle() {
      const nowOn = !window.isAdminDarkMode();
      window.setAdminDarkMode(nowOn);
      document.getElementById("darkToggle").classList.toggle("on", nowOn);
    }
    document.getElementById("darkToggle").classList.toggle("on", window.isAdminDarkMode());

    function updateClock() {
      const clockEl = document.getElementById('topbarClock');
      if (!clockEl) return;
      const now = new Date();
      let hours = now.getHours();
      const minutes = String(now.getMinutes()).padStart(2, '0');
      const seconds = String(now.getSeconds()).padStart(2, '0');
      const ampm = hours >= 12 ? 'PM' : 'AM';
      hours = hours % 12;
      hours = hours ? hours : 12;
      const hourStr = String(hours).padStart(2, '0');
      clockEl.innerHTML = `<i class="bi bi-clock me-1 text-primary"></i> ${hourStr}:${minutes}:${seconds} ${ampm}`;
    }
    setInterval(updateClock, 1000);
    updateClock();
  </script>

  <!-- Shipping Info Modal -->
  <div class="modal fade" id="shippingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form id="shippingForm">
          <div class="modal-header">
            <h5 class="modal-title">Update Shipping Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="order_id" id="ship_order_id">
            
            <div class="mb-3">
              <label for="ship_courier" class="form-label">Courier Partner</label>
              <select name="courier_name" id="ship_courier" class="form-select" required>
                <option value="">-- Select Courier --</option>
                <option value="Delhivery">Delhivery</option>
                <option value="Blue Dart">Blue Dart</option>
                <option value="DTDC">DTDC</option>
                <option value="Speed Post">Speed Post</option>
                <option value="Shiprocket">Shiprocket</option>
                <option value="Other">Other (Custom Tracking URL)</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="ship_tracking_id" class="form-label">Tracking Number (AWB)</label>
              <input type="text" name="tracking_id" id="ship_tracking_id" class="form-control" placeholder="Enter tracking AWB number" required>
            </div>

            <div class="mb-3">
              <label for="ship_tracking_url" class="form-label">Tracking URL</label>
              <input type="url" name="tracking_url" id="ship_tracking_url" class="form-control" placeholder="Auto-generated or custom URL">
              <div class="form-text text-muted" id="url_hint">Selecting a courier will auto-generate the tracking link.</div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Details</button>
          </div>
        </form>
      </div>
    </div>
  </div>

</body>
</html>