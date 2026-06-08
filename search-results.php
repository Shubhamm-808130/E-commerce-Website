<?php
include("config/db.php");

$q = $_GET['q'];

$stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ?");
$search = "%" . $q . "%";
$stmt->bind_param("s", $search);
$stmt->execute();

$result = $stmt->get_result();
?>

<h2>Search Results for "<?php echo $q; ?>"</h2>

<div style="display:flex; gap:20px; flex-wrap:wrap;">

  <?php while ($row = $result->fetch_assoc()) { ?>

    <div style="border:1px solid #ccc; padding:10px; width:200px;">
      <img src="assets/images/<?php echo $row['image']; ?>" width="100%">
      <h4><?php echo $row['name']; ?></h4>
      <p>₹<?php echo $row['price']; ?></p>
    </div>

  <?php } ?>

</div>