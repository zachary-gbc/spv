<?php include('pretitle.php'); ?>
<title>Stage Plot Templates</title>
<?php include('posttitle.php'); ?>

<div class="header">Stage Plot Templates</div>
<a href='manageplots.php'>Manage Plots</a><br><br>
<?php
    if(isset($_POST['submit']))
    {
        $template=$_POST['plottemplate'];
        if($_POST['submit'] == "Add Line")
        {
            $insert="INSERT INTO spv_StagePlotLines(SPL_PlotTemplate, SPL_LineOrArc, SPL_LineStartX, SPL_LineStartY, SPL_LineEndX, SPL_LineEndY) VALUES('$template', 'L', '1', '1', '1', '1')";
            if(!$rs=mysqli_query($db,$insert)) { echo("Unable to Run Query: $insert"); exit; }
        }
        if($_POST['submit'] == "Add Arc")
        {
            $insert="INSERT INTO spv_StagePlotLines(SPL_PlotTemplate, SPL_LineOrArc, SPL_ArcCenterX, SPL_ArcCenterY, SPL_ArcWidth, SPL_ArcHeight, SPL_ArcStartAngle, SPL_ArcEndAngle) VALUES('$template', 'A', '1', '1', '1', '1', '1', '1')";
            if(!$rs=mysqli_query($db,$insert)) { echo("Unable to Run Query: $insert"); exit; }
        }
        $x=1;
        while(isset($_POST["id$x"]))
        {
            $id=$_POST["id$x"];
            if($_POST["lineorarc$x"] == "L")
            {
                $startx=$_POST["startx$x"];
                $starty=$_POST["starty$x"];
                $endx=$_POST["endx$x"];
                $endy=$_POST["endy$x"];
                $update="UPDATE spv_StagePlotLines SET SPL_LineStartX='$startx', SPL_LineStartY='$starty', SPL_LineEndX='$endx', SPL_LineEndY='$endy' WHERE (SPL_ID='$id')";
                if(!$rs=mysqli_query($db,$update)) { echo("Unable to Run Query: $update"); exit; }
            }
            if($_POST["lineorarc$x"] == "A")
            {
                $centerx=$_POST["centerx$x"];
                $centery=$_POST["centery$x"];
                $width=$_POST["width$x"];
                $height=$_POST["height$x"];
                $start=$_POST["start$x"];
                $end=$_POST["end$x"];
                $update="UPDATE spv_StagePlotLines SET SPL_ArcCenterX='$centerx', SPL_ArcCenterY='$centery', SPL_ArcWidth='$width', SPL_ArcHeight='$height', SPL_ArcStartAngle='$start', SPL_ArcEndAngle='$end' WHERE (SPL_ID='$id')";
                if(!$rs=mysqli_query($db,$update)) { echo("Unable to Run Query: $update"); exit; }
            }
            if(isset($_POST["delete$x"]))
            {
                $delete="DELETE FROM spv_StagePlotLines WHERE (SPL_ID='$id')";
                if(!$rs=mysqli_query($db,$delete)) { echo("Unable to Run Query: $delete"); exit; }
            }
            $x++;
        }
        $x=1;
        while(isset($_POST["lid$x"]))
        {
            $lid=$_POST["lid$x"];
            $lstartx=$_POST["lstartx$x"];
            $lstarty=$_POST["lstarty$x"];
            $main=$_POST["main$x"];
            $sub1=$_POST["sub1$x"];
            $sub2=$_POST["sub2$x"];
            $update="UPDATE spv_StageLocations SET SL_StartX='$lstartx', SL_StartY='$lstarty', SL_DefaultMainText='$main', SL_DefaultSub1Text='$sub1', SL_DefaultSub2Text='$sub2' WHERE (SL_ID='$id')";
            if(!$rs=mysqli_query($db,$update)) { echo("Unable to Run Query: $update"); exit; }
            if(isset($_POST["delete$x"]))
            {
                $delete="DELETE FROM spv_StageLocations WHERE (SL_ID='$lid')";
                if(!$rs=mysqli_query($db,$delete)) { echo("Unable to Run Query: $delete"); exit; }
            }
            $x++;
        }

        if(isset($_POST['newtemplate']) && trim($_POST['newtemplate']) != "")
        {
            $newname=str_replace("'","''",$_POST['newtemplate']);
            $insert="INSERT INTO spv_StagePlotTemplates(SPT_Name) VALUES('$newname')";
            if(!$rs=mysqli_query($db,$insert)) { echo("Unable to Run Query: $insert"); exit; }
        }
    }

    if(isset($_GET['$template']))
    {
        $template=$_GET['template']; $table=""; $x=1;
        $getlines="SELECT * FROM spv_StagePlotLines WHERE (SPL_PlotTemplate='$template') ORDER BY SPL_LineOrArc"; $lineorarc="na";
        if(!$rs=mysqli_query($db,$getlines)) { echo("Unable to Run Query: $getlines"); exit; }
        while($row = mysqli_fetch_array($rs))
        {
            $lora=$row['SPL_LineOrArc'];
            if($lora != $lineorarc && $lora == "A")
            {
                $table.=("<tr><th colspan='7' style='text-align:left'>Arcs</th></tr>\n");
                $table.=("<tr><th>ID</th><th>Center X</th><th>Center Y</th><th>Width</th><th>Height</th><th>Start Angle</th><th>End Angle</th><th>Delete</th></tr>\n");
            }
            if($lora != $lineorarc && $lora == "L")
            {
                $table.=("<tr><th colspan='7' style='text-align:left'>Arcs</th></tr>\n");
                $table.=("<tr><th>ID</th><th>Start X</th><th>Start Y</th><th>End X</th><th>End Y</th><th></th><th></th><th>Delete</th></tr>\n");
            }
            
            if(($x%2) == 0) { $table.=("<tr class='tr_odd'>\n"); } else { $table.=("<tr class='tr_even'>\n"); } $x++;
            $table.=("<th><input type='hidden' name='id$x' value='" . $row['SPL_ID'] . "' />" . $row['SPL_ID'] . "</th>\n");
            if($row['SPL_LineOrArc'] == "L")
            {
                $table.=("<td><input type='number' style='width:75px' min='0' max='800' name='startx$x' value='" . $row['SPL_LineStartX'] . " /></td>\n");
                $table.=("<td><input type='number' style='width:75px' min='0' max='1600' name='starty$x' value='" . $row['SPL_LineStartY'] . " /></td>\n");
                $table.=("<td><input type='number' style='width:75px' min='0' max='800' name='endx$x' value='" . $row['SPL_LineEndX'] . " /></td>\n");
                $table.=("<td><input type='number' style='width:75px' min='0' max='1600' name='endy$x' value='" . $row['SPL_LineEndY'] . " /></td>\n");
                $table.=("<th></th><th></th>\n");
            }
            else
            {
                $table.=("<td><input type='number' style='width:75px' min='0' max='800' name='centerx$x' value='" . $row['SPL_ArcCenterX'] . " /></td>\n");
                $table.=("<td><input type='number' style='width:75px' min='0' max='1600' name='centery$x' value='" . $row['SPL_ArcCenterY'] . " /></td>\n");
                $table.=("<td><input type='number' style='width:75px' min='0' max='1600' name='width$x' value='" . $row['SPL_ArcWidth'] . " /></td>\n");
                $table.=("<td><input type='number' style='width:75px' min='0' max='1600' name='height$x' value='" . $row['SPL_ArcHeight'] . " /></td>\n");
                $table.=("<td><input type='number' style='width:75px' min='0' max='360' name='start$x' value='" . $row['SPL_ArcStartAngle'] . " /></td>\n");
                $table.=("<td><input type='number' style='width:75px' min='0' max='360' name='end$x' value='" . $row['SPL_ArcEndAngle'] . " /></td>\n");
            }
            $table.=("<th><input type='hidden' name='lineorarc$x' value='$lora' /><input type='checkbox' name='delete$x' /></th>\n</tr>\n"); $x++;
        }

        $getlocations="SELECT * FROM spv_StageLocations WHERE (SL_PlotTemplate='$template')"; $ltable=""; $x=0;
        if(!$rs=mysqli_query($db,$getlocations)) { echo("Unable to Run Query: $getlocations"); exit; }
        while($row = mysqli_fetch_array($rs))
        {
            if(($x%2) == 0) { $ltable.=("<tr class='tr_odd'>\n"); } else { $ltable.=("<tr class='tr_even'>\n"); } $x++;
            $ltable.=("<th><input type='hidden' name='lid$x' value='" . $row['SL_ID'] . "' />" . $row['SL_ID'] . "</th>\n");
            $ltable.=("<td><input type='number' style='width:75px' min='0' max='800' name='lstartx$x' value='" . $row['SL_StartX'] . " /></td>\n");
            $ltable.=("<td><input type='number' style='width:75px' min='0' max='1600' name='lstarty$x' value='" . $row['SL_StartY'] . " /></td>\n");
            $ltable.=("<td><input type='text' style='width:100px' name='main$x' value='" . $row['SL_DefaultMainText'] . " /></td>\n");
            $ltable.=("<td><input type='text' style='width:100px' name='sub1$x' value='" . $row['SL_DefaultSub1Text'] . " /></td>\n");
            $ltable.=("<td><input type='text' style='width:100px' name='sub2$x' value='" . $row['SL_DefaultSub2Text'] . " /></td>\n");
            $ltable.=("<th><input type='checkbox' name='ldelete$x' /></th>\n</tr>\n"); $x++;
        }

        echo("<form method='post' action=''>");
        echo("<input type='hidden' name='plottemplate' value='$template' />\n<h3 style='margin:0px'>Lines and Arcs:</h3>\n<table>$table</table>\n");
        echo("<input type='submit' name='submit' value='Submit Changes' /> &nbsp; <input type='submit' name='submit' value='Add Another Line' /> &nbsp; ");
        echo("<input type='submit' name='submit' value='Add Another Arc' />\n<br><br><h3 style='margin:0px'>Locations:</h3>\n");
        echo("<table>\n<tr>\n<th>Start X</th>\n<th>Start Y</th>\n<th>Default Main Text</th>\n<th>Default Sub Text 1</th>\n");
        echo("<th>Default Sub Text 2</th>\n<th>Delete</th>\n</tr>\n$ltable</table>\n");
        echo("<input type='submit' name='submit' value='Submit Changes' /> &nbsp; <input type='submit' name='submit' value='Add Another Location' />");
        echo("</form>\n");
        echo("<br><iframe name='view' style='width:1600px;height:800px;border=0' src='createimate.php?template=$template'></iframe>");
    }

    $templates="SELECT * FROM spv_StagePlotTemplates ORDER BY SPT_Name"; $list="";
    if(!$rs=mysqli_query($db,$templates)) { echo("Unable to Run Query: $templates"); exit; }
    while($row = mysqli_fetch_array($rs)) { $list.=("<a href='?template=" . $row['SPT_ID'] . "'>" . $row['SPT_Name'] . "</a><br>"); }

    echo("<br>$list<br><form method='post' action=''>\nNew Template: <input type='text' name='newtemplate' title='Input a Template Name' />");
    echo(" &nbsp; <input type='submit' name='submit' value='Submit Changes' />\n</form>\n");
?>

<?php include('footer.php'); ?>
