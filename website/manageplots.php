<?php include('pretitle.php'); ?>
<title>Stage Plot Viewer</title>
<?php include('posttitle.php'); ?>

<div class="header">Manage Stage Plots</div>
<a href='index.php'>View Next Plot</a> | 
<a href='manageplots.php'>Manage Plots</a> | 
<a href='plottemplates.php'>Manage Templates</a> | 
<a href='locations.php'>Manage Locations</a><br><br>

<?php
    if(isset($_POST['delete']))
    {
        $id=$_POST['id'];
        $delete1="DELETE FROM spv_CustomPlots WHERE (CP_PlotID='$id')";
        $delete2="DELETE FROM spv_StagePlots WHERE (Plot_ID='$id')";
        if(!mysqli_query($db,$delete1)) { echo("Unable to Run Query: $delete1"); exit; }
        if(!mysqli_query($db,$delete2)) { echo("Unable to Run Query: $delete2"); exit; }
    }
    elseif(isset($_POST['submit']))
    {
        if(isset($_POST['plotname']) && trim($_POST['plotname']) != "")
        {
            if(isset($_POST['editid'])) { $editid=$_POST['editid']; } else { $editid=""; }
            $plotname=str_replace("'","''",$_POST["plotname"]);
            $location=str_replace("'","''",$_POST["location"]);
            $eventdateinput=strtotime($_POST['eventdate']); $eventdate=date('Y-m-d',$eventdateinput);
            $start1input=strtotime($_POST['start1']); $start1=date('Y-m-d H:i:s',$start1input);
            $start2input=strtotime($_POST['start2']); $start2=date('Y-m-d H:i:s',$start2input);

            if($editid == "")
            {
                $query="INSERT INTO spv_StagePlots(Plot_Name, Plot_Location, Plot_EventDate, Plot_Start1, Plot_Start2) VALUES('$plotname', '$location', '$eventdate', '$start1', '$start2')";
            }
            else
            {
                $query="UPDATE spv_StagePlots SET Plot_Name='$plotname', Plot_EventDate='$eventdate', Plot_Start1='$start1', Plot_Start2='$start2' WHERE (Plot_ID='$editid')";
            }
            if(!mysqli_query($db,$query)) { echo("Unable to Add/Edit New Plot"); exit; }

            if($_FILES["uploadfile"]["error"] == 0)
            {
                if($editid == "") { $editid=mysqli_insert_id($db); }
                $image=imagecreatefromstring(file_get_contents($_FILES["uploadfile"]["tmp_name"]));
                imagepng($image,"files/$editid.png");
                imagedestroy($image);
            }

            $template=$_POST['template'];
            $delete="DELETE FROM spv_CustomPlots WHERE (CP_PlotID='$editid')";
            if(!mysqli_query($db,$delete)) { echo("Unable to Run Query: $delete"); exit; }

            if(isset($_POST['main1']) && $template != "")
            {
                $x=1;
                while(isset($_POST["main$x"]))
                {
                    $location=$_POST["location$x"];
                    $main=str_replace("'","''",$_POST["main$x"]);
                    $sub1=str_replace("'","''",$_POST["sub1$x"]);
                    $sub2=str_replace("'","''",$_POST["sub2$x"]);
                    $insert="INSERT INTO spv_CustomPlots(CP_PlotID, CP_PlotTemplate, CP_StageLocation, CP_MainText, CP_SubText1, CP_SubText2) VALUES('$editid', '$template', '$location', '$main', '$sub1', '$sub2')";
                    if(!mysqli_query($db,$insert)) { echo("Unable to Run Query: $insert"); exit; }
                    $x++;
                }
                //add new items
            }
            elseif($template != "")
            {
                $getlocationitems="SELECT * FROM spv_StageLocations WHERE (SL_PlotTemplate='$template')";
                if(!$rs=mysqli_query($db,$getlocationitems)) { echo("Unable to Run Query: $getlocationitems"); exit; }
                while($row = mysqli_fetch_array($rs))
                {
                    $location=$row['SL_ID'];
                    $main=str_replace("'","''",$row['SL_DefaultMainText']);
                    $sub1=str_replace("'","''",$row['SL_DefaultSub1Text']);
                    $sub2=str_replace("'","''",$row['SL_DefaultSub2Text']);

                    $insert="INSERT INTO spv_CustomPlots(CP_PlotID, CP_PlotTemplate, CP_StageLocation, CP_MainText, CP_SubText1, CP_SubText2) VALUES('$editid', '$template', '$location', '$main', '$sub1', '$sub2')";
                    if(!mysqli_query($db,$insert)) { echo("Unable to Run Query: $insert"); exit; }
                }
            }
        }
    }

    $defaultnow=date("Y-n-d\TH:m"); $downloadtemplates=""; $name=""; $locid=""; $eventdate=""; $start1=""; $start2=""; $customplot=""; $plotdetails=""; $edit="";

    $plots="SELECT Plot_ID, Plot_Name, Plot_EventDate, Plot_Start1, Plot_Start2, Loc_ID, Loc_Name, GREATEST(Plot_Start1, Plot_Start2) AS MaxStart FROM spv_StagePlots INNER JOIN spv_Locations ON spv_StagePlots.Plot_Location=spv_Locations.Loc_ID ORDER BY Plot_Location, MaxStart DESC"; $table=""; $x=0;
    if(!$rs=mysqli_query($db,$plots)) { echo("Unable to Run Query: $plots"); exit; }
    while($row = mysqli_fetch_array($rs))
    {
        if(isset($_GET['plot']) && $_GET['plot'] == $row['Plot_ID'])
        {
            $editplot=$_GET['plot'];
            $name=$row['Plot_Name'];
            $locid=$row['Loc_ID'];
            $eventdate=$row['Plot_EventDate'];
            if(substr($row['Plot_Start1'],0,4) != "1969") { $defaultnow=$row['Plot_Start1']; }
            if(substr($row['Plot_Start2'],0,4) != "1969") { $start2=$row['Plot_Start2']; }
            $edit=("<input type='hidden' name='editid' value='$editplot' />");
            $custom="SELECT CP_PlotTemplate FROM spv_CustomPlots WHERE CP_PlotID='$editplot'";
            if(!$rs1=mysqli_query($db,$custom)) { echo("Unable to Run Query: $custom"); exit; }
            while($row1 = mysqli_fetch_array($rs1)) { $customplot=$row1['CP_PlotTemplate']; $plotdetails="?plot=$editplot"; break; }
        }
        if(($x%2) == 0) { $table.=("<tr class='tr_odd'>\n"); } else { $table.=("<tr class='tr_even'>\n"); } $x++;
        $event=""; $tablestart1=""; $tablestart2="";
        if(substr($row['Plot_EventDate'],0,4) != "1969") { $event=date("m/d/Y",strtotime($row['Plot_EventDate'])); }
        if(substr($row['Plot_Start1'],0,4) != "1969") { $tablestart1=date("m/d/Y H:iA",strtotime($row['Plot_Start1'])); }
        if(substr($row['Plot_Start2'],0,4) != "1969") { $tablestart2=date("m/d/Y H:iA",strtotime($row['Plot_Start2'])); }

        $table.=("<th>" . $row['Plot_ID'] . "<input type='hidden' name='id$x' value=\"" . $row['Plot_ID'] . "\" /></th>\n");
        $table.=("<td>" . $row['Loc_Name'] . "</td>\n");
        $table.=("<td>" . $row['Plot_Name'] . "</td>\n");
        $table.=("<td>$event</td>\n");
        $table.=("<td>$tablestart1</td>\n");
        $table.=("<td>$tablestart2</td>\n");
        $table.=("<td style='text-align:center'><a href='?plot=" . $row['Plot_ID'] . "'/>View/Edit</a></td>\n");
        $table.=("<td><form method='post' action='manageplot.php'><input type='hidden' name='id' value='" . $row['Plot_ID'] . "' />");
        $table.=("<input type='submit' name='delete' value='Delete' /></form></td>\n");
        $table.=("</tr>\n");
    }

    $alllocations="SELECT Loc_ID, Loc_Name, Loc_Template FROM spv_Locations ORDER BY Loc_Name"; $locations="";
    if(!$rs=mysqli_query($db,$alllocations)) { echo("Unable to Run Query: $alllocations"); exit; }
    while($row = mysqli_fetch_array($rs))
    {
        if($row['Loc_ID'] == $locid) { $s="selected='selected'"; } else { $s=""; }
        $locations.=("<option value='" . $row['Loc_ID'] . "' $s>" . $row['Loc_Name'] . "</option>");
        if($row['Loc_Template'] != "" && file_exists("files/" . $row['Loc_Template']))
        { $downloadtemplates.=("<a href='files/" . $row['Loc_Template'] . "'>" . $row['Loc_Name'] . "</a><br>\n"); }
    }

    $alltemplates="SELECT * FROM spv_StagePlotTemplates ORDER BY SPT_Name"; $templates="";
    if(!$rs=mysqli_query($db,$alltemplates)) { echo("Unable to Run Query: $alltemplates"); exit; }
    while($row = mysqli_fetch_array($rs))
    {
        if($row['SPT_ID'] == $customplot) { $s="selected='selected'"; } else { $s=""; }
        $templates.=("<option value='" . $row['SPT_ID'] . "' $s>" . $row['SPT_Name'] . "</option>");
    }

    echo("<form method='post' action='' enctype='multipart/form-data' style='width:100%'>\n<div style='float:left'>\n$edit");
    echo("Plot Name: <input type='text' name='plotname' value='$name' /><br>\n");
    echo("For Location: <select name='location' />$locations</select><br>\n");
    echo("File: <input type='file' name='uploadfile' /><br> &nbsp; &nbsp; ");
    echo("or choose template: <select name='template'><option value=''>Select Template</option>$templates</select><br>\n");
    echo("Event Date: <input type='date' name='eventdate' value='$eventdate' /><br>\n");
    echo("Start 1: <input type='datetime-local' name='start1' value='$defaultnow' /><br>\n");
    echo("Start 2: <input type='datetime-local' name='start2' value='$start2' /><br>\n");

    if($customplot == "")
    {
        echo("<br><br>You must hit submit to edit plot.<br><input type='submit' name='submit' value='Submit' />\n");
        if(file_exists("files/$editplot.png"))
        { echo("</div><div style='overflow:hidden;padding-left:25px'><img style='width:100%' src='files/$editplot.png'>\n</div>\n"); }
    }
    else
    {
        $customlocations="SELECT * FROM spv_CustomPlots WHERE (CP_PlotID='$editplot')"; $x=1;
        if(!$rs=mysqli_query($db,$customlocations)) { echo("Unable to Run Query: $customlocations"); exit; }
        while($row = mysqli_fetch_array($rs))
        {
            echo("<br><strong>Location $x:</strong><br><input type='hidden' name='location$x' value='" . $row['CP_StageLocation'] . "' />");
            echo("Main: <input type='text' name='main$x' value='" . $row['CP_MainText'] . "' /><br>\n");
            echo("Sub #1: <input type='text' name='sub1$x' value='" . $row['CP_SubText1'] . "' /><br>\n");
            echo("Sub #2: <input type='text' name='sub2$x' value='" . $row['CP_SubText2'] . "' /><br>\n");
            $x++;
        }
        echo("<br><input type='submit' name='submit' value='Submit Changes' />");
        echo("</div><div style='overflow:hidden;padding-left:25px'><img style='width:100%' src='createimage.php$plotdetails'>\n</div>\n");
    }

    echo("<div style='clear:both'></div>\n</form>\n");
    if($table != "")
    {
        echo("<br><br><table>\n<tr>\n<th>ID</th>\n<th>Location</th>\n<th>Plot Name</th>\n<th>Event Date</th>\n");
        echo("<th>Start 1</th>\n<th>Start 2</th>\n<th>View/Edit</th>\n<th>Delete</th>\n</tr>\n$table</table>\n");
    }

    if($downloadtemplates != "") { echo("<br><br><h3 style='margin:0px'>Download Templates:</h3>$downloadtemplates"); }

    echo("<br><br><a href='locations.php'>Manage Locations</a>\n<br>");
?>

<?php include('footer.php'); ?>
