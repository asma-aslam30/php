<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <title> Documents</title>
    <style>
      .grade-A { color: green; }
      .grade-B { color: blue; }
      .grade-C { color: orange; }
      .grade-D { color: brown; }
      .grade-F { color: red; }
    </style>
  </head>
  <body>
    
    <table class="table">
      <thead>
        <tr>
          <th>Subject</th>
          <th>Obtained Marks</th>
          <th>Total Marks</th>
          <th>Percentage</th>
          <th>Grade</th>
        </tr>
      </thead>
      <tbody>
        <?php 
$Subject_details = array(
  array("Subject"=>"English","Obtained Marks"=>68,"Total Marks"=>100),
  array("Subject"=>"DSA","Obtained Marks"=>54,"Total Marks"=>100),
  array("Subject"=>"OOP","Obtained Marks"=>79,"Total Marks"=>100),
  array("Subject"=>"CyberSecurity","Obtained Marks"=>91,"Total Marks"=>100),
);

$obtained_total = 0;    
$Overall_total = 400;  

foreach ($Subject_details as $subjects) {
    $subj = $subjects["Subject"];
    $obt = $subjects["Obtained Marks"];
    $total = $subjects["Total Marks"];
    $percentage = ($obt / $total) * 100;
    $obtained_total += $obt;
    $overall_percentage = ($obtained_total / $Overall_total) * 100;
 
    if ($percentage >= 85 | $overall_percentage >= 85) {
      $grade = "A";
      $css = "grade-A";
    } elseif ($percentage >= 70 | $overall_percentage >= 70) {
      $grade = "B";
      $css = "grade-B";
    } elseif ($percentage >= 60 | $overall_percentage >= 60) {
      $grade = "C";
      $css = "grade-C";
    } elseif ($percentage >= 50 | $overall_percentage >= 50) {
      $grade = "D";
      $css = "grade-D";
    } else {
      $grade = "F";
      $css = "grade-F";
    }
?>
     <tr>
        <td><?php echo $subj ?></td>
        <td><?php echo $obt ?></td>
        <td><?php echo $total ?></td>
        <td><?php echo $percentage ?>%</td>
        <td class="<?php echo $css ?>"><?php echo $grade ?></td>
     </tr>
<?php 
} 

?>
      </tbody>
    </table>

    <div class="container mt-5  d-flex flex-column-reverse justify-content-end align-items-end">
    <div>
          <p><b>Total Marks:</b> <?php echo $Overall_total ?></p>
      <p><b>Obtained Marks:</b> <?php echo $obtained_total ?></p>
      <p><b>Overall Percentage:</b> <?php echo $overall_percentage?>%</p>
      <p><b>Overall Grade:</b> <span class="<?php echo $css ?>"><?php echo $grade ?></span></p>
    </div>
    </div>

  </body>
</html>
