<?php
$conn = mysqli_connect('localhost', 'root', '', 'apnadata');

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);

  $record = "SELECT * FROM apnitable WHERE id=$id";
  $query = mysqli_query($conn, $record);

  if ($query && mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_array($query);
  } else {
    echo "Record not found!";
    exit;
  }

}
?>
s


<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Update Record</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <div class="container">
    <div class="row">
      <div class="col-md-12 mt-5">

        <div class="card">
          <div class="card-header bg-primary text-white">
            <h2>Update Your Record</h2>
          </div>

          <div class="card-body">
            <form action="updaterecord.php" method="post">


              <input type="hidden" name="personal_id" id="id" value="<?php echo $data['id']; ?>">

              <div class="mb-3">
                <label class="form-label">First Name</label>
                <input type="text" class="form-control" name="fname" value="<?php echo $data['First_Name']; ?>">
              </div>

              <div class="mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" class="form-control" name="lname" value="<?php echo $data['Last_Name']; ?>">
              </div>

              <div class="mb-3">
                <label class="form-label">Gmail</label>
                <input type="email" class="form-control" name="gmail" value="<?php echo $data['Gmail']; ?>">

              </div>

              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="text" class="form-control" name="password" value="<?php echo $data['Password']; ?>">
              </div>

              <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" class="form-control" name="pnumber" value="<?php echo $data['Phone_Number']; ?>">
              </div>

              <div class="mb-3">
                <label class="form-label">Post Code</label>
                <input type="text" class="form-control" name="pcode" value="<?php echo $data['Post_Code']; ?>">
              </div>

              <button type="submit" name="update_data" class="btn btn-info">Update</button>

            </form>
          </div>

        </div>
      </div>
    </div>
  </div>
</body>

</html>