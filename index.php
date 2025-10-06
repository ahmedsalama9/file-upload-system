<?php require_once "config.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>File Upload Manager</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h2>File Upload </h2>

  <form id="uploadForm" enctype="multipart/form-data" method="POST" action="upload.php">
    <input type="file" name="file" required>
    <button type="submit">Upload</button>
  </form>

  <div id="fileList">
      <?php
        $sql = "SELECT * FROM filesmanger ORDER BY sortorder ASC";
        $res = $dbConnection->query($sql);

        if ($res->num_rows > 0) {
          while ($rows = $res->fetch_assoc()) {
           
            echo "
            <div class='file-item' data-id='{$rows['id']}' >
              <a href='{$rows['filepath']}' target='_blank'>{$rows['filename']}</a>
              <button data-id='{$rows['id']}' class='deleteBtn' >Delete</button>
            </div>
            ";
          }
        } else {
          echo "
            <h5>Files are not found !</h5>
          ";
        }
      
      ?>
  </div>
</div>
<script >
  document.addEventListener("DOMContentLoaded", () => {
    //delete btn
  document.querySelectorAll(".deleteBtn").forEach((btn) =>
    btn.addEventListener("click", () => {
      if (confirm("Are you sute?")) {
        fetch("delete.php?id=" + btn.dataset.id).then(() =>
          btn.closest(".file-item").remove()
        );
      }
    })
  );
  //drag & drop
  // Drag and drop reorder
  const list = document.getElementById('fileList');
  let dragItem = null;

  list.addEventListener('dragstart', e => {
    dragItem = e.target.closest('.file-item');
  });

  list.addEventListener('dragover', e => e.preventDefault());

  list.addEventListener('drop', e => {
    e.preventDefault();
    const target = e.target.closest('.file-item');
    if (dragItem && target && dragItem !== target) {
      list.insertBefore(dragItem, target.nextSibling);
      updateOrder();
    }
  });
});
unction updateOrder() {
    const order = [...document.querySelectorAll('.file-item')].map((item, index) => ({
      id: item.dataset.id,
      order: index
    }));

    fetch('reorder.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify(order)
    });
  }
</script>

      </body> 

      </html>