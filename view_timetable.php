<?php
include "header.php";
include "connection.php";

$fid = $_SESSION['fid']; // logged-in faculty

// Fetch timetable entries for this faculty
$query = "SELECT t.*, s.subject, c.course, s.type, s.sem_id, sem.sem_name
          FROM timetable t
          JOIN subject s ON t.sid = s.subid
          JOIN course c ON t.cid = c.cid
          JOIN semester sem ON s.sem_id = sem.sem_id
          WHERE t.fid='$fid'
          ORDER BY FIELD(t.day,'Monday','Tuesday','Wednesday','Thursday','Friday'), t.hour";

$result = mysqli_query($conn, $query);

// Organize timetable by day
$timetable = [];
while($row = mysqli_fetch_assoc($result)){
    $day = $row['day'];
    $timetable[$day][] = $row;
}

// Days of the week
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];
?>

<main id="main" class="main">

<div class="pagetitle">
  <h1>My Timetable</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="home.php">Home</a></li>
      <li class="breadcrumb-item active">My Timetable</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <?php foreach($days as $day): ?>
        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title"><?php echo $day; ?></h5>

            <?php if(isset($timetable[$day])): ?>
              <div class="table-responsive">
                <table class="table table-bordered mb-0">
                  <thead>
                    <tr>
                      <th>Hour</th>
                      <th>Course</th>
                      <th>Semester</th>
                      <th>Subject</th>
                      <th>Type</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($timetable[$day] as $entry): ?>
                      <tr>
                        <td><?php echo $entry['hour']; ?></td>
                        <td><?php echo $entry['course']; ?></td>
                        <td><?php echo $entry['sem_name']; ?></td>
                        <td><?php echo $entry['subject']; ?></td>
                        <td><?php echo $entry['type']; ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <p class="text-center">No classes assigned for <?php echo $day; ?>.</p>
            <?php endif; ?>
            
          </div>
        </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>

</main>

<?php include "footer.php"; ?>
