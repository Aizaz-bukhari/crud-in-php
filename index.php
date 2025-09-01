<?php
session_start();
?>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CRUD with Pagination</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    crossorigin="anonymous">
</head>

<body>
  <div class="container">
    <div class="row">
      <div class="col-md-12 mt-5">

        <div class="card">
          <div class="card header bg-primary text-black p-2">
            <h2>Crud in PHP</h2>
            <a href="register.php" class="btn btn-success float-end mt-1" name="submit">Add</a>
          </div>

          <div class="card-body">

            <?php
            $conn = mysqli_connect('localhost', 'root', '', 'apnadata');

            // ✅ Records per page
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
            if ($limit <= 0) $limit = 5;

            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            if ($page < 1) $page = 1;
            $offset = ($page - 1) * $limit;

            // ✅ Sorting (default ASC)
            $sort_order = isset($_GET['sort']) && strtolower($_GET['sort']) === 'desc' ? "DESC" : "ASC";

            // ✅ Get total records
            $total_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM apnitable");
            $total_row = mysqli_fetch_assoc($total_result);
            $total_records = $total_row['total'];
            $total_pages = ceil($total_records / $limit);

            // ✅ Fetch limited records with sorting
            $view = "SELECT * FROM apnitable ORDER BY First_Name $sort_order LIMIT $limit OFFSET $offset";
            $show = mysqli_query($conn, $view);
            ?>

            <!-- ==== Records per page dropdown ==== -->
            <form method="get" class="mb-3">
              <label for="limit" class="form-label">Records per page:</label>
              <select name="limit" id="limit" class="form-select" style="width:120px; display:inline-block;" onchange="this.form.submit()">
                <option value="5" <?php if ($limit==5) echo 'selected'; ?>>5</option>
                <option value="10" <?php if ($limit==10) echo 'selected'; ?>>10</option>
                <option value="20" <?php if ($limit==20) echo 'selected'; ?>>20</option>
                <option value="50" <?php if ($limit==50) echo 'selected'; ?>>50</option>
              </select>
              <input type="hidden" name="page" value="1">
            </form>

            <table class="table table-bordered">
              <thead class="table-primary">
                <tr>
                  <th scope="col">Id</th>
                  <th scope="col">
                    FirstName 
                  
                    <a href="?page=<?php echo $page; ?>&limit=<?php echo $limit; ?>&sort=asc">🔼</a>
                  
                    <a href="?page=<?php echo $page; ?>&limit=<?php echo $limit; ?>&sort=desc">🔽</a>
                  </th>
                  <th scope="col">LastName</th>
                  <th scope="col">Gmail</th>
                  <th scope="col">Password</th>
                  <th scope="col">PhoneNo</th>
                  <th scope="col">PostCode</th>
                  <th scope="col">Update</th>
                  <th scope="col">Delete</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($data = mysqli_fetch_array($show)) { ?>
                  <tr>
                    <td><?php echo $data['id']; ?></td>
                    <td><?php echo $data['First_Name']; ?></td>
                    <td><?php echo $data['Last_Name']; ?></td>
                    <td><?php echo $data['Gmail']; ?></td>
                    <td><?php echo $data['Password']; ?></td>
                    <td><?php echo $data['Phone_Number']; ?></td>
                    <td><?php echo $data['Post_Code']; ?></td>
                    <td><a href="update.php?id=<?php echo $data['id']; ?>" class="btn btn-primary">Update</a></td>
                    <td><a href="delete.php?id=<?php echo $data['id']; ?>" class="btn btn-danger"
                        onclick="return confirm('Are you sure?')">Delete</a></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>

            <!-- ✅ Pagination -->
            <nav>
              <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                  <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>&limit=<?php echo $limit; ?>&sort=<?php echo strtolower($sort_order); ?>">Prev</a>
                  </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                  <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&limit=<?php echo $limit; ?>&sort=<?php echo strtolower($sort_order); ?>"><?php echo $i; ?></a>
                  </li>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                  <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>&limit=<?php echo $limit; ?>&sort=<?php echo strtolower($sort_order); ?>">Next</a>
                  </li>
                <?php endif; ?>
              </ul>
            </nav>

          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
