<?php
include "../connection.php";
include "header.php";

// Save timetable
if(isset($_POST['save'])){
    $did = $_POST['did'];
    $cid = $_POST['cid'];
    $sem = $_POST['sem'];
    $days = $_POST['day'];
    $hours = $_POST['hour'];
    $sids = $_POST['sid'];

    $errors = [];
    for($i=0; $i<count($sids); $i++){
        $day = $days[$i];
        $hour = $hours[$i];
        $sid = $sids[$i];

        $subRes = mysqli_query($conn,"SELECT fid,type FROM subject WHERE subid='$sid' AND cid='$cid' AND sem_id='$sem'");
        if(mysqli_num_rows($subRes) == 0){
            $errors[] = "Invalid Subject ID $sid";
            continue;
        }
        $sub = mysqli_fetch_assoc($subRes);
        $fid = $sub['fid'];
        $type = $sub['type'];

        // check faculty clash
        $check = mysqli_query($conn,"SELECT * FROM timetable WHERE day='$day' AND hour='$hour' AND fid='$fid' AND sem_id='$sem' AND cid='$cid'");
        if(mysqli_num_rows($check) == 0){
            mysqli_query($conn,"INSERT INTO timetable(did,cid,sem_id,day,hour,fid,sid) 
                                VALUES('$did','$cid','$sem','$day','$hour','$fid','$sid')");
            // For lab, insert next consecutive period
            if($type == 'Lab'){
                $next_hour = $hour + 1;
                mysqli_query($conn,"INSERT INTO timetable(did,cid,sem_id,day,hour,fid,sid) 
                                VALUES('$did','$cid','$sem','$day','$next_hour','$fid','$sid')");
            }
        } else {
            $errors[] = "Faculty already assigned at $day Hour $hour (Subject ID $sid)";
        }
    }

    if(empty($errors)){
        echo "<div class='alert alert-success'>Timetable saved successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Some issues detected: ".implode(", ",$errors)."</div>";
    }
}
?>

<main id="main" class="main">
    <div class="pagetitle">
      <h1>Time Table</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Faculty</li>
          <li class="breadcrumb-item active">Add Time Table</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Add Time Table</h5>

              <form action="#" method="post">
                <!-- Department -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Department</label>
                  <div class="col-sm-10">
                    <select name="did" id="did" class="form-select" onchange="loadCourses()" required>
                        <option value="">Select</option>
                        <?php
                        $q1 = "SELECT * FROM department WHERE status=1";
                        $rr = mysqli_query($conn,$q1);
                        while($data = mysqli_fetch_array($rr)){
                            echo "<option value='{$data['did']}'>{$data['name']}</option>";
                        }
                        ?>
                    </select>
                  </div>
                </div>

                <!-- Course -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Course</label>
                  <div class="col-sm-10">
                    <select name="cid" id="cid" class="form-select" onchange="loadSemesters()" required>
                        <option value="">Select Course</option>
                    </select>
                  </div>
                </div>

                <!-- Semester Type -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Semester Type</label>
                  <div class="col-sm-10">
                    <select id="sem_type" class="form-select" onchange="loadSemesters()">
                      <option value="">Select</option>
                      <option value="odd">Odd</option>
                      <option value="even">Even</option>
                    </select>
                  </div>
                </div>

                <!-- Semester -->
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Semester</label>
                  <div class="col-sm-10">
                    <select name="sem" id="sem" class="form-select" onchange="loadData()" required>
                        <option value="">Select Semester</option>
                    </select>
                  </div>
                </div>

                <!-- Auto-generate timetable -->
                <div class="row mb-3">
                  <div class="col-sm-10">
                    <button type="button" class="btn btn-success" onclick="autoGenerate()">Auto-generate Timetable</button>
                  </div>
                </div>

                <!-- Timetable will appear here -->
                <div id="mydiv"></div>

                <!-- Save button -->
                <div class="row mb-3">
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary" name="save">Save</button>
                  </div>
                </div>
                <!-- Regenerate button -->
                <div class="row mb-3">
                  <div class="col-sm-10">
                    <button type="button" class="btn btn-warning" onclick="regenerateTimetable()">Delete</button>
                  </div>
                </div>

              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
</main>

<script src="jquery.min.js"></script>
<script>
function loadCourses(){
    const did = $("#did").val();
    if(!did) return;
    $.ajax({
        type: "post",
        url: "loadcourses.php",
        data: { did: did },
        success: function(response){
            $("#cid").html(response);
            $("#sem").html('<option value="">Select Semester</option>'); // reset
        }
    });
}

function loadSemesters(){
    const cid = $("#cid").val();
    const type = $("#sem_type").val();
    if(!cid || !type) return;

    $.ajax({
        type: "post",
        url: "loadsemester.php",
        data: { cid: cid, type: type },
        success: function(response){
            $("#sem").html(response);
        }
    });
}

function loadData(){
    const did = $("#did").val();
    const cid = $("#cid").val();
    const sem = $("#sem").val();
    if(!did || !cid || !sem) return;

    $.ajax({    
        type: "post",
        url: "loadtimetable.php", 
        data: {did: did, cid: cid, sem: sem},
        success: function(data){   
            $("#mydiv").html(data);
        }
    });
}

function autoGenerate() {
    const did = $("#did").val();
    const cid = $("#cid").val();
    const sem = $("#sem").val();
    if(!did || !cid || !sem){
        alert("Please select Department, Course, and Semester!");
        return;
    }

    $.ajax({
        type: "post",
        url: "autogenerate.php",
        data: { did: did, cid: cid, sem: sem },
        success: function(response){
            $("#mydiv").html(response);
            alert("Timetable auto-generated. You can review and then save.");
        }
    });
}
function regenerateTimetable() {
    const did = $("#did").val();
    const cid = $("#cid").val();
    const sem = $("#sem").val();

    if (!did || !cid || !sem) {
        alert("Please select Department, Course, and Semester first!");
        return;
    }

    if (!confirm("This will delete the existing timetable and regenerate it. Continue?")) return;

    $.ajax({
        type: "post",
        url: "regenerate.php",
        data: { did: did, cid: cid, sem: sem },
        success: function(response){
            $("#mydiv").html(response);
            alert("Timetable regenerated. Review it and then click Save.");
        }
    });
}

</script>

<?php include "footer.php"; ?>
