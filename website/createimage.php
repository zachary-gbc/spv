<?php
header('Content-Type: image/png');
include($_SERVER['DOCUMENT_ROOT'] . '/other/dblogin.php');

$width=1600;
$height=800;
$image=imagecreatetruecolor($width,$height);
$backgroundcolor=imagecolorallocate($image,255,255,255);
$black=imagecolorallocate($image,0,0,0);
$plottemplate=0;
$characterheight=22;
imagefill($image,0,0,$backgroundcolor);

// Get plot template
if(isset($_GET['template'])) { $plottemplate=$_GET['template']; }
elseif(isset($_GET['plot']))
{
    $plot=$_GET['plot'];
    $getplottemplate="SELECT CP_PlotTemplate FROM spv_CustomPlots WHERE (CP_PlotID='$plot') LIMIT 1";
    if(!$rs=mysqli_query($db,$getplottemplate)) { echo("Unable to Run Query: $getplottemplate"); exit; }
    while($row = mysqli_fetch_array($rs)) { $plottemplate=$row['CP_PlotTemplate']; }
}

// Draw lines for plot
$getlines="SELECT * FROM spv_StagePlotLines WHERE (SPL_PlotTemplate='$plottemplate')";
if(!$rs=mysqli_query($db,$getlines)) { echo("Unable to Run Query: $getlines"); exit; }
while($row = mysqli_fetch_array($rs))
{
    $lineorarc=$row['SPL_LineOrArc'];
    $linestartx=$row['SPL_LineStartX'];
    $linestarty=$row['SPL_LineStartY'];
    $lineendx=$row['SPL_LineEndX'];
    $lineendy=$row['SPL_LineEndY'];
    $arccenterx=$row['SPL_ArcCenterX'];
    $arccentery=$row['SPL_ArcCenterY'];
    $arcwidth=$row['SPL_ArcWidth'];
    $archeight=$row['SPL_ArcHeight'];
    $arcstartangle=$row['SPL_ArcStartAngle'];
    $arcendangle=$row['SPL_ArcEndAngle'];

    if($lineorarc == "L") { imagesetthickness($image,6); imageline($image,$linestartx,$linestarty,$lineendx,$lineendy,$black); }
    else { imagesetthickness($image,6); imagearc($image,$arccenterx,$arccentery,$arcwidth,$archeight,$arcstartangle,$arcendangle,$black); }
}

// Get plot item locations
$getlocations="SELECT * FROM spv_StageLocations WHERE (SL_PlotTemplate=$plottemplate)"; $plsx=array(); $plsy=array();
if(!$rs=mysqli_query($db,$getlocations)) { echo("Unable to Run Query: $getlocations"); exit; }
while($row = mysqli_fetch_array($rs)) { $id=$row['SL_ID']; $plsx[$id]=$row['SL_StartX']; $plsy[$id]=$row['SL_StartY']; }

if(isset($plot))
{
    //Get location items
    $getlocationitems="SELECT * FROM spv_CustomPlots WHERE (CP_PlotID='$plot')";
    if(!$rs=mysqli_query($db,$getlocationitems)) { echo("Unable to Run Query: $getlines"); exit; }
    while($row = mysqli_fetch_array($rs))
    {
        $location=$row['CP_StageLocation'];
        $main=$row['CP_MainText'];
        $sub1=$row['CP_SubText1'];
        $sub2=$row['CP_SubText2'];
        $offset=$characterheight + 3;

        if(trim($main) != "")
        {
            $bbox=imagettfbbox(25,0,(__DIR__ . "/inter.ttf"),$main);
            $textwidth=(($bbox[2]-$bbox[0])/2);
            imagettftext($image,25,0,$plsx[$location]-$textwidth,$plsy[$location],$black,(__DIR__ . "/inter-bold.ttf"),$main);
        }
        if(trim($sub1) != "")
        {
            $bbox=imagettfbbox(14,0,(__DIR__ . "/inter.ttf"),$sub1);
            $textwidth=(($bbox[2]-$bbox[0])/2);
            imagettftext($image,14,0,$plsx[$location]-$textwidth,$plsy[$location]+$offset,$black,(__DIR__ . "/inter.ttf"),$sub1);
            $offset=$offset + $characterheight + 3;
        }
        if(trim($sub2) != "")
        {
            $bbox=imagettfbbox(14,0,(__DIR__ . "/inter.ttf"),$sub2);
            $textwidth=(($bbox[2]-$bbox[0])/2);
            imagettftext($image,14,0,$plsx[$location]-$textwidth,$plsy[$location]+$offset,$black,(__DIR__ . "/inter.ttf"),$sub2);
        }
    }
}
elseif(isset($_GET['main1']))
{
    $x=1;
    while(isset($_GET["main$x"]))
    {
        $main=$_GET["main$x"];
        $sub1=$_GET["sub1$x"];
        $sub2=$_GET["sub2$x"];
        $offset=$characterheight + 3;
        $x++;

        if(trim($main) != "")
        {
            $bbox=imagettfbbox(25,0,(__DIR__ . "/inter.ttf"),$main);
            $textwidth=(($bbox[2]-$bbox[0])/2);
            imagettftext($image,25,0,$plsx[$location]-$textwidth,$plsy[$location],$black,(__DIR__ . "/inter-bold.ttf"),$main);
        }
        if(trim($sub1) != "")
        {
            $bbox=imagettfbbox(14,0,(__DIR__ . "/inter.ttf"),$sub1);
            $textwidth=(($bbox[2]-$bbox[0])/2);
            imagettftext($image,14,0,$plsx[$location]-$textwidth,$plsy[$location]+$offset,$black,(__DIR__ . "/inter.ttf"),$sub1);
            $offset=$offset + $characterheight + 3;
        }
        if(trim($sub2) != "")
        {
            $bbox=imagettfbbox(14,0,(__DIR__ . "/inter.ttf"),$sub2);
            $textwidth=(($bbox[2]-$bbox[0])/2);
            imagettftext($image,14,0,$plsx[$location]-$textwidth,$plsy[$location]+$offset,$black,(__DIR__ . "/inter.ttf"),$sub2);
        }
    }
}
else
{
    //Get default location items
    $getlocationitems="SELECT * FROM spv_StageLocations WHERE (SL_PlotTemplate='$plottemplate')";
    if(!$rs=mysqli_query($db,$getlocationitems)) { echo("Unable to Run Query: $getlocationitems"); exit; }
    while($row = mysqli_fetch_array($rs))
    {
        $location=$row['SL_ID'];
        $main=$row['SL_DefaultMainText'];
        $sub1=$row['SL_DefaultSub1Text'];
        $sub2=$row['SL_DefaultSub2Text'];
        $offset=$characterheight + 3;

        if(trim($main) != "")
        {
            $bbox=imagettfbbox(25,0,(__DIR__ . "/inter.ttf"),$main);
            $textwidth=(($bbox[2]-$bbox[0])/2);
            imagettftext($image,25,0,$plsx[$location]-$textwidth,$plsy[$location],$black,(__DIR__ . "/inter-bold.ttf"),$main);
        }
        if(trim($sub1) != "")
        {
            $bbox=imagettfbbox(14,0,(__DIR__ . "/inter.ttf"),$sub1);
            $textwidth=(($bbox[2]-$bbox[0])/2);
            imagettftext($image,14,0,$plsx[$location]-$textwidth,$plsy[$location]+$offset,$black,(__DIR__ . "/inter.ttf"),$sub1);
            $offset=$offset + $characterheight + 3;
        }
        if(trim($sub2) != "")
        {
            $bbox=imagettfbbox(14,0,(__DIR__ . "/inter.ttf"),$sub2);
            $textwidth=(($bbox[2]-$bbox[0])/2);
            imagettftext($image,14,0,$plsx[$location]-$textwidth,$plsy[$location]+$offset,$black,(__DIR__ . "/inter.ttf"),$sub2);
        }
    }
}

//Output image
imagepng($image);
imagedestroy($image);
?>
