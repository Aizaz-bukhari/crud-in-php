<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bootstrap demo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
  <div class="container">
    <div class="row">
      <div class="col-md-12 mt-5">

        <div class="card">

          <div class="card header bg-color primary text-color white">

            <h2>

              Registered Here
            </h2>
          </div>
          <div class="card-body">









            <form action="connection.php" method="post">
              <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">First Name</label>
                <input type="text" class="form-control" id="exampleInputEmail1" placeholder="First Name" name="fname">
                <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
              </div>



              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Last Name" name="lname">
              </div>

              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Gmail</label>
                <input type="gmail" class="form-control" id="exampleInputPassword1" placeholder="gmail" name="gmail">
              </div>

              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Password</label>
                <input type="text" class="form-control" id="exampleInputPassword1" placeholder="password"
                  name="password">
              </div>


              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Phone Number</label>
                <input type="text" class="form-control" id="exampleInputPassword1" placeholder="password"
                  name="pnumber">
              </div>

              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Post Code</label>
                <input type="text" class="form-control" id="exampleInputPassword1" placeholder="post code" name="pcode">
              </div>

              <div>
                <button type="submit" class="btn btn-primary">Submit</button>
              </div>
              <?php


              ?>
            </form>




          </div>



        </div>
      </div>


    </div>


  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
    crossorigin="anonymous"></script>
</body>

</html>