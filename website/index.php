<?php
include('pretitle.php'); $urlvars=""; $locations="";

if(isset($_GET['plot']))
{
    $getid=$_GET['plot'];
    $plot="SELECT Plot_ID, Plot_Name, Plot_Location FROM spv_StagePlots WHERE (Plot_ID='$getid')"; $plotid=""; $location=""; $name="";
    if(!$rs=mysqli_query($db,$plot)) { echo("Unable to Run Query: $plot"); exit; }
    while($row = mysqli_fetch_array($rs)) { $plotid=$row['Plot_ID']; $name=$row['Plot_Name']; $location=$row['Plot_Location']; }
    $urlvars="<input type='hidden' name='location' value='$location' />";
}
elseif(isset($_GET['location']))
{
    $location=$_GET['location']; $plotid=""; $name=""; $idarray=array(); $names=array(); 
    $plots="SELECT Plot_ID, Plot_Name, Plot_Start1, Plot_Start2 FROM spv_StagePlots WHERE (Plot_Location=$location)";
    if(!$rs=mysqli_query($db,$plots)) { echo("Unable to Run Query: $plots"); exit; }
    while($row = mysqli_fetch_array($rs))
    {
        $id=$row['Plot_ID']; $names[$id]=$row['Plot_Name'];
        $start1=strtotime($row['Plot_Start1']);
        $start2=strtotime($row['Plot_Start2']);

        if($start1 <= time()) { $idarray[$start1]=$id; }
        if($start2 <= time()) { $idarray[$start2]=$id; }
    }
    ksort($idarray);
    if(count($idarray) > 0) { $plotid=end($idarray); $name=$names[$plotid]; }
    $urlvars="<input type='hidden' name='location' value='$location' />";
}
else
{
    $locations.=("<div style='margin:auto;width:75%;text-align:center'>\n"); $plotid=""; $name="";
    $alllocations="SELECT Loc_ID, Loc_Name FROM spv_StagePlots INNER JOIN spv_Locations ON spv_StagePlots.Plot_Location=spv_Locations.Loc_ID GROUP BY Plot_Location ORDER BY Loc_Name"; $haslocation=false;
    if(!$rs=mysqli_query($db,$alllocations)) { echo("Unable to Run Query: $alllocations"); exit; }
    while($row = mysqli_fetch_array($rs))
    { $locations.=("<br><h1><a href='?location=" . $row['Loc_ID'] . "'>" . $row['Loc_Name'] . "</a></h1><br>\n"); $haslocation=true; }
    if($haslocation == false) { echo("<h1>No Locations or Plots Available, Please Check Back Later</h1>\n"); }
    $locations.=("</div>\n");
}

echo("<title>$name Stage Plot</title>");
include('posttitle.php');
echo($locations);

if ($plotid != "")
{
    echo("<div class='viewplot'>\n<div class='viewplotname'><br>$name</div>\n");
    echo("<form method='get' action='index.php' class='viewplotrefreshform'>$urlvars<input type='submit' value='REFRESH' /></form>\n");
    $customplot="SELECT * FROM spv_CustomPlots WHERE (CP_PlotID='$plotid')"; $custom=false;
    if(!$rs=mysqli_query($db,$customplot)) { echo("Unable to Run Query: $customplot"); exit; }
    while($row = mysqli_fetch_array($rs)) { $custom=true; break; }

    if($custom == true) { echo("<img src='createimage.php?plot=$plotid' style='width:99%;height:auto'>\n"); }
    elseif(file_exists("files/$plotid.png")) { echo("<img src='files/$plotid.png' style='width:99%;height:auto'>\n"); }
    else { echo("<div class='viewplotname'><br><br>No Plot File Available</div>\n"); }
    echo("</div>\n");
}

include('footer.php');
?>
