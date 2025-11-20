<?php
include('header.php');
include('config.php');

// CREATE - Add new menu item
if (isset($_POST['add_item'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $sql = "INSERT INTO menu_items (name, description, price)
            VALUES ('$name', '$description', '$price')";
    $conn->query($sql);
    header("Location: menu.php");
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM menu_items WHERE id=$id");
    header("Location: menu.php");
}

// UPDATE
if (isset($_POST['update_item'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $conn->query("UPDATE menu_items SET name='$name', description='$description', price='$price' WHERE id=$id");
    header("Location: menu.php");
}
?>

<section class="menu-admin">
  <h2>Manage Menu</h2>

  <form method="POST" class="add-form">
    <input type="text" name="name" placeholder="Item Name" required>
    <textarea name="description" placeholder="Description"></textarea>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <button type="submit" name="add_item">Add Item</button>
  </form>

  <table border="1" cellpadding="10" cellspacing="0">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Description</th>
      <th>Price (₹)</th>
      <th>Action</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM menu_items");
    while ($row = $result->fetch_assoc()):
    ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['description']; ?></td>
        <td><?php echo $row['price']; ?></td>
        <td>
          <a href="menu.php?edit=<?php echo $row['id']; ?>">Edit</a> |
          <a href="menu.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this item?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</section>

<?php
// EDIT FORM SECTION
if (isset($_GET['edit'])):
  $id = $_GET['edit'];
  $edit_result = $conn->query("SELECT * FROM menu_items WHERE id=$id");
  $item = $edit_result->fetch_assoc();
?>
  <section class="edit-form">
    <h3>Edit Menu Item</h3>
    <form method="POST">
      <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
      <input type="text" name="name" value="<?php echo $item['name']; ?>" required>
      <textarea name="description"><?php echo $item['description']; ?></textarea>
      <input type="number" step="0.01" name="price" value="<?php echo $item['price']; ?>" required>
      <button type="submit" name="update_item">Update</button>
    </form>
  </section>
<?php endif; ?>

<?php include('footer.php'); ?>
