<?php
    include "header.php";
?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>View Courses</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">View</li>
          <li class="breadcrumb-item active">Courses</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title"></h5>

              <!-- Table with stripped rows -->
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Course</th>
                    <th scope="col">Department</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody id="mybody">
                  <?php 
                    $q1 = "select course.*,department.name from course inner join department on 
                    course.did=department.did";
                    $r1 = mysqli_query($conn,$q1);
                    $i = 0;
                    while($d1 = mysqli_fetch_assoc($r1))
                    {
                      $i++;
                  ?>
                  <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $d1['course'] ?></td>
                    <td><?php echo $d1['name'] ?></td>
                    <td><a href="editcs.php?cid=<?php echo $d1['cid'] ?>">Edit</a></td>
                  </tr>
                  <?php } ?>
                </tbody>
              </table>
              <!-- End Table with stripped rows -->

            </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->

<?php
    include "footer.php";
?>