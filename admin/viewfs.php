<?php
include "header.php";

// Handle delete request
if (isset($_GET['delete_fid'])) {
    $fid = $_GET['delete_fid'];
    mysqli_query($conn, "DELETE FROM faculty WHERE fid='$fid'");
    echo "<script>alert('Faculty removed successfully'); window.location='viewfaculties.php';</script>";
}
?>

<main id="main" class="main">

    <div class="pagetitle">
        <h1>View Faculties</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item">View</li>
                <li class="breadcrumb-item active">Faculties</li>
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
                                <th scope="col">Name</th>
                                <th scope="col">Department</th>
                                <th scope="col">E-Mail</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody id="mybody">
                            <?php 
                                $q1 = "SELECT faculty.*, department.name AS dnm 
                                       FROM faculty 
                                       INNER JOIN department ON faculty.did=department.did";
                                $r1 = mysqli_query($conn,$q1);
                                $i = 0;
                                while($d1 = mysqli_fetch_assoc($r1)) {
                                    $i++;
                            ?>
                            <tr>
                                <td><?php echo $i ?></td>
                                <td><?php echo $d1['name'] ?></td>
                                <td><?php echo $d1['dnm'] ?></td>
                                <td><?php echo $d1['email'] ?></td>
                                <td>
                                    <a href="editfs.php?fid=<?php echo $d1['fid'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="viewfaculties.php?delete_fid=<?php echo $d1['fid'] ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to remove this faculty?');">
                                       Remove
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <!-- End Table with stripped rows -->

                </div>
            </div>
        </div>
    </section>

</main><!-- End #main -->

<?php
include "footer.php";
?>
