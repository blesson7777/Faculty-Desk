<?php
include "header.php";
?>

<main id="main" class="main">

<div class="pagetitle">
  <h1>View Subjects</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
      <li class="breadcrumb-item">View</li>
      <li class="breadcrumb-item active">Subjects</li>
    </ol>
  </nav>
</div>

<section class="section">
    <div class="row">
        <div class="card">
            <div class="card-body">
                <form class="row g-3">
                    <div class="col-md-4">
                        <label class="col-form-label">Department</label>
                        <select name="did" class="form-select" id="did" required>
                            <option value="">Select</option>
                            <?php
                                $q1 = "SELECT * FROM department WHERE status=1";
                                $rr = mysqli_query($conn,$q1);
                                while($data = mysqli_fetch_array($rr)) {
                                    echo "<option value='{$data['did']}'>{$data['name']}</option>";
                                }
                            ?>
                        </select>
                    </div>   

                    <div class="col-md-4">
                        <label class="col-form-label">Course</label>
                        <select name="cid" class="form-select" id="cid" required>
                            <option value="">Select Course</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="col-form-label">Semester</label>
                        <select name="sem_id" class="form-select" id="sem_id">
                            <option value="">All Semesters</option>
                        </select>
                    </div>
                </form>
            </div>                            
        </div>
    </div>

    <div class="col-lg-12 mt-3">
      <div class="card">
        <div class="card-body">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Subject</th>
                <th>Type</th>
                <th>Semester</th>
                <th>Faculty</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="mybody"></tbody>
          </table>
        </div>
      </div>
    </div>
</section>

</main>

<script>
document.getElementById('did').addEventListener('change', function () {
    let did = this.value;
    document.getElementById('cid').innerHTML = '<option value="">Select Course</option>';
    document.getElementById('sem_id').innerHTML = '<option value="">All Semesters</option>';
    document.getElementById('mybody').innerHTML = '';
    
    if(did) {
        fetch(`loadcourse.php?did=${did}`)
        .then(res => res.json())
        .then(data => {
            let csSelect = document.getElementById('cid');
            data.forEach(cs => {
                let option = document.createElement('option');
                option.value = cs.cid;
                option.textContent = cs.course;
                csSelect.appendChild(option);
            });
        });
    }
});

document.getElementById('cid').addEventListener('change', function () {
    let cid = this.value;
    document.getElementById('sem_id').innerHTML = '<option value="">All Semesters</option>';
    document.getElementById('mybody').innerHTML = '';

    if(cid) {
        fetch(`loadsemesters.php?cid=${cid}`)
        .then(res => res.json())
        .then(data => {
            let semSelect = document.getElementById('sem_id');
            data.forEach(sem => {
                let option = document.createElement('option');
                option.value = sem.sem_id;
                option.textContent = sem.sem_name;
                semSelect.appendChild(option);
            });
        });

        loadSubjects(cid, 0); // load all semesters by default
    }
});

document.getElementById('sem_id').addEventListener('change', function () {
    let cid = document.getElementById('cid').value;
    let sem_id = this.value;
    if(cid) loadSubjects(cid, sem_id);
});

function loadSubjects(cid, sem_id) {
    let url = `loadsubs.php?cid=${cid}`;
    if(sem_id) url += `&sem_id=${sem_id}`;

    fetch(url)
    .then(res => res.json())
    .then(data => {
        let tbody = document.getElementById('mybody');
        tbody.innerHTML = '';
        data.forEach((sub,index) => {
            tbody.innerHTML += `<tr>
                <td>${index+1}</td>
                <td>${sub.subject}</td>
                <td>${sub.type}</td>
                <td>${sub.sem}</td>
                <td>${sub.faculty}</td>
                <td><a href="editsubjects.php?subid=${sub.subid}">Edit</a></td>
            </tr>`;
        });
    });
}
</script>

<?php include "footer.php"; ?>
