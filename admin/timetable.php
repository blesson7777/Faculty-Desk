 <?php
    include "header.php";

    if(isset($_POST['save']))
    {

    }
?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Time table</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">Faculty</li>
          <li class="breadcrumb-item active">Add Time Table</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Add Time Table</h5>

              <!-- General Form Elements -->
              <form action="#" method="post">
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Department</label>
                  <div class="col-sm-10">
                    <select name="did" id="did" class="form-select" onchange="loadData()" required>
                        <option value="">Select</option>
                    <?php
                        $q1 = "select * from department where status=1";
                        $rr = mysqli_query($conn,$q1);
                        while($data = mysqli_fetch_array($rr))
                        {
                    ?>
                    <option value="<?php echo $data['did'] ?>"><?php echo $data['name'] ?></option>
                    <?php
                        }
                    ?>
                    </select>
                  </div>
                </div>
                <div id="mydiv"></div>                                        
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
<script src="jquery.min.js"></script>
<script type="text/javascript">
    var loadData = function(){
    const did = $("#did").val();
    $.ajax({    
        type: "post",
        url: "loadcssem.php", 
        data:{did:did},      
        dataType: "html",                  
        success: function(data){   
            $("#mydiv").html(data);
        }
    });
    };
</script> 
<?php
    include "footer.php";
?>