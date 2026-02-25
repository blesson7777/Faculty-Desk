<?php
include "header.php";

$subid = $_GET['subid'];

// Handle form submission
if (isset($_POST['save'])) {
    $subject = $_POST['subject'];
    $cid = $_POST['cid'];
    $sem_id = $_POST['sem_id'];
    $type = $_POST['type'];
    $fid = $_POST['fid'];

    $qry = "UPDATE subject 
            SET cid='$cid', sem_id='$sem_id', subject='$subject', fid='$fid', type='$type' 
            WHERE subid='$subid'";
    mysqli_query($conn, $qry);
    echo "<script>alert('Subject Updated.');window.location='viewsubs.php';</script>";
}

// Fetch current subject details with semester, course, and faculty info
$q1 = "SELECT subject.*, semester.sem_name, course.course, faculty.name AS faculty_name
       FROM subject
       LEFT JOIN semester ON subject.sem_id = semester.sem_id
       LEFT JOIN course ON subject.cid = course.cid
       LEFT JOIN faculty ON subject.fid = faculty.fid
       WHERE subject.subid='$subid'";
$r1 = mysqli_query($conn, $q1);
$d1 = mysqli_fetch_assoc($r1);
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Subject</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item">View</li>
                <li class="breadcrumb-item">Subject</li>
                <li class="breadcrumb-item active">Edit Subject</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Edit Subject</h5>

                        <form action="#" method="post">
                            <!-- Course -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Course</label>
                                <div class="col-sm-10">
                                    <select name="cid" id="cid" class="form-select" required>
                                        <option value="<?php echo $d1['cid'] ?>"><?php echo $d1['course'] ?></option>
                                        <?php
                                        $courses = mysqli_query($conn, "SELECT * FROM course WHERE status=1");
                                        while ($course = mysqli_fetch_assoc($courses)) {
                                            echo "<option value='{$course['cid']}'>{$course['course']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Semester -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Semester</label>
                                <div class="col-sm-10">
                                    <select name="sem_id" id="sem" class="form-select" required>
                                        <option value="<?php echo $d1['sem_id'] ?>"><?php echo $d1['sem_name'] ?></option>
                                    </select>
                                </div>
                            </div>

                            <!-- Subject -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Subject</label>
                                <div class="col-sm-10">
                                    <input type="text" name="subject" class="form-control" value="<?php echo $d1['subject'] ?>" required>
                                </div>
                            </div>

                            <!-- Type -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Type</label>
                                <div class="col-sm-10">
                                    <select name="type" class="form-select" required>
                                        <option value="<?php echo $d1['type'] ?>"><?php echo $d1['type'] ?></option>
                                        <option value="Theory">Theory</option>
                                        <option value="Lab">Lab</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Faculty -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Faculty</label>
                                <div class="col-sm-10">
                                    <select name="fid" id="fid" class="form-select" required>
                                        <option value="<?php echo $d1['fid'] ?>"><?php echo $d1['faculty_name'] ?></option>
                                    </select>
                                </div>
                            </div>

                            <!-- Save button -->
                            <div class="row mb-3">
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary" name="save">Save</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.getElementById('cid').addEventListener('change', function() {
    let cid = this.value;

    // Load semesters for selected course
    if (cid) {
        fetch(`loadsem.php?cid=${cid}`)
        .then(res => res.json())
        .then(data => {
            let semSelect = document.getElementById('sem');
            semSelect.innerHTML = '';
            data.forEach(s => {
                let option = document.createElement('option');
                option.value = s.sem_id;
                option.textContent = s.sem_name;
                semSelect.appendChild(option);
            });
        });

        // Load faculty for selected course
        fetch(`loadfid.php?cid=${cid}`)
        .then(res => res.json())
        .then(data => {
            let fidSelect = document.getElementById('fid');
            fidSelect.innerHTML = '';
            data.forEach(f => {
                let option = document.createElement('option');
                option.value = f.fid;
                option.textContent = f.name; // faculty name
                fidSelect.appendChild(option);
            });
        });
    } else {
        document.getElementById('sem').innerHTML = '<option value="">Select Semester</option>';
        document.getElementById('fid').innerHTML = '<option value="">Select Faculty</option>';
    }
});
</script>

<?php
include "footer.php";
?>
