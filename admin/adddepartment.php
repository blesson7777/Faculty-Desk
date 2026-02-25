<?php
    include "header.php";

    if(isset($_POST['save']))
    {
        $name = $_POST['name'];

        $obj = "select * from department where name='$name'";
        $rs = mysqli_query($conn,$obj);
        $count = mysqli_num_rows($rs);

        if($count > 0)
        {
            echo "<script>alert('Department Exists.');</script>";
        }
        else
        {
            $qry = "insert into department(name,status) values('$name',1)";
            mysqli_query($conn,$qry);
            echo "<script>alert('Department Added.');</script>";
        }
    }
?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Files</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Files</li>
          <li class="breadcrumb-item active">Add Department</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-6">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Add Department</h5>

              <!-- General Form Elements -->
              <form action="#" method="post">
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Name</label>
                  <div class="col-sm-10">
                    <input type="text" name="name" class="form-control" required>
                  </div>
                </div>

                <div class="row mb-3">
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary" name="save">Save</button>
                  </div>
                </div>

              </form><!-- End General Form Elements -->

            </div>
          </div>

        </div>

      </div>
    </section>

  </main>

<?php
    include "footer.php";
?>