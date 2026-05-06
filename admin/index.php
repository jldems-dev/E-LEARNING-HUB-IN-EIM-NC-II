<?php
include "includeadmin/navbar.php";

$query = mysqli_query($conn, "SELECT * FROM image");
$query1 = mysqli_query($conn, "SELECT * FROM pdf");
$query2 = mysqli_query($conn, "SELECT * FROM video");
$query3 = mysqli_query($conn, "SELECT * FROM quiz_list");

$image = mysqli_num_rows($query);
$pdf = mysqli_num_rows($query1);
$video = mysqli_num_rows($query2);
$quiz = mysqli_num_rows($query3);

?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div>
        </div>
      </div>  
  </div>

<section class="content">
  <div class="card">
      <div class="card card pl-3 py-2 pr-5" style="background-color:orange;">
        <div>
            <a class="text-left h3"><i class="fas fa-tachometer-alt"></i>&nbsp;Dashboard</a>
        </div>
      </div>

    <div class="container-fluid">
      <div class="row">
         
          <div class="col-lg-3 col-6">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1" ><a href="tools/index.php"><i class="fas fa-tools"></i> </a></span>
              <div class="info-box-content">
                <span class="info-box-text">Total Tools Images</span>
                <span class="info-box-number"><?php echo $image;?></span>
              </div>
            </div>
          </div>
          
          <div class="col-lg-3 col-6">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1"><a href="PDF/index.php"><i class="fas fa-file-pdf"></i></a></span>
              <div class="info-box-content">
                <span class="info-box-text">Total PDF Files</span>
                <span class="info-box-number"><?php echo $pdf;?>
              </span>
              </div>
            </div>
          </div>
       
          <div class="col-lg-3 col-6">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><a href="VIDEODEMO/index.php"><i class="fas fa-file-video"></i></a></span>
              <div class="info-box-content">
                <span class="info-box-text">Total Video Files</span>
                <span class="info-box-number"><?php  echo $video; ?></span>
              </div>
            </div>
          </div>
         
          <div class="col-lg-3 col-6">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-warning elevation-1"><a href="QUIZ/index.php"><i class="fas fa-question-circle"></a></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Total Quiz</span>
                <span class="info-box-number"><?php echo $quiz;?></span>
              </div>
            </div>
          </div>

          <section class="content pt-5" >
            <div class="card ">
                  <div class="card-header bg-secondary">
                    <h3 class="card-title "><strong>About E-learnig HUB EIMC NC II </strong></h3>
                  </div>
                  <div class="container-fluid">
                    <div class="row">
                    <h5 class="info-box-text py-3" style="font-family: Copperplate; "> <strong>Course Description</strong> </h5>
                          <div class="col-lg-12">
                            <div class="info-box">
                              <div class="info-box-content text-left" style="font-family: Copperplate; line-height: 2; font-size: 18px;">
                             <p >Bachelor of Technology and Livelihood Education Major in Industrial Arts course are train student for teaching in Industrial Arts and Technology courses whether it be on trade, Vocational and K-12 grade schools.</p>
                               <p>Student who takes BTLED IA are need to comply subjects like plumbing, welding and masonry because it will help them to become a 21st century Teacher where they train student to be skillful in any field of Industry. 
                               Especially in Electrical Installation Maintenance, now a days this skill is very in demand in the field of Industrial and Business because it considers as a vital for the safety of our home. Company and people, including ensuring the longevity of your equipment, machines and appliances. Therefore, Electrical Installation Maintenance is very essential to every student to learn this skill because it will help them to have a little knowledge on what and how they going to do if they encounter a problem on this field.</p>
                              </div>
                            </div>
                          </div>

                        <h5 class="info-box-text py-3" style="font-family: Copperplate;"><strong> Competency</strong></h5>
                          <div class="col-lg-6">
                            <div class="info-box">
                              <div class="info-box-content">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th style="width: 25%; "class= "text-center bg-secondary">Unit Code</th>
                                      <th class= "text-center bg-info">Core Units of Competency</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td><li>ELC741301</li></td>
                                      <td>Perform roughing-in activities, wiring and cabling works forsingle phase distribution, power, lighting and auxiliary systems</td>
                                    </tr>
                                    <tr>
                                      <td><li>ELC741302</li></td>
                                      <td>Install electrical protective devices for distribution, power, lighting, auxiliary, lightning protection and grounding systems</td>
                                    </tr>
                                    <tr>
                                      <td><li>ELC741303</li></td>
                                      <td>Install wiring devices of floor and wall mounted outlets, Lighting fixture/switches and auxiliary outlet</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>

                          <div class="col-lg-6">
                            <div class="info-box">
                              <div class="info-box-content">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th style="width: 25%; "class= "text-center bg-secondary">Unit Code</th>
                                      <th class= "text-center bg-info">Basic Units of Competency</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td><li>500311105</li></td>
                                      <td>Participate in workplace communication</td>
                                    </tr>
                                    <tr>
                                      <td><li>500311106</li></td>
                                      <td>Work in team environment</td>
                                    </tr>
                                    <tr>
                                      <td><li>500311107</li></td>
                                      <td>Practice career professionalism</td>
                                    </tr>
                                    <tr>
                                      <td><li>500311108</li></td>
                                      <td>Practice occupational health and safety procedures</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>

                          <div class="col-lg-6">
                            <div class="info-box">
                              <div class="info-box-content">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th style="width: 25%; "class= "text-center bg-secondary">Unit Code</th>
                                      <th class= "text-center bg-info">Common Units of Competency</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td><li>ELC311205</li></td>
                                      <td>Use Hand Tools</td>
                                    </tr>
                                    <tr>
                                      <td><li>ELC311201</li></td>
                                      <td>Perform Mensuration and Calculation</td>
                                    </tr>
                                    <tr>
                                      <td><li>ELC311202</li></td>
                                      <td>Prepare and Interpret Technical Drawing</td>
                                    </tr>
                                    <tr>
                                      <td><li>ELC311204</li></td>
                                      <td>Apply Quality Standards</td>
                                    </tr>
                                    <tr>
                                      <td><li>ELC311206</li></td>
                                      <td>Terminate and Connect Electrical Wiring and Electronic Circuits</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>
                    </div>
                  </div>
            </div>
          </section>
      </div>
    </div>
  </div>
</section>