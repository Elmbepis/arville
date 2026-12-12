<?php
 
$grd=$grd;
$title="Cell Division";
$img1="images/celldiv1.jpg";
$img2="images/celldiv2.jpg";
$vio=$font."<font color='#800080'>";
$blue=$font."<font color='#0000CC'>";
$red=$font."<font color='#CC0000'>";
$black=$font."<font color='#000000'>";
$orange=$font."<font color='#D75D03'>";
 
if (isset($format) and $format==1){
	$tfont1="<span lang='EN-US' style='font-size:18pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:16pt;color:#000000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:20pt;color:#BB0000'>"; 
	$tfont4="<span lang='EN-US' style='font-size:18pt;color:#800080'>"; 
	}
else{
	$tfont1="<span lang='EN-US' style='font-size:30pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:26pt;color:#000000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:32pt;color:#BB0000'>"; 
	$tfont4="<span lang='EN-US' style='font-size:30pt;color:#800080'>"; 
	}

$article="
Cell division is the process by which a parent cell divides into two or more daughter cells.
In eukaryotes, there are two distinct types of cell division: mitosis and meiosis.
<br/><br/><br/>
@blue
Mitosis
@nblue
<br/><br/>
Mitosis is the type of cellular division in which the parent cell splits into two diploid daughter cells that are genetically identical to each other and to the parent cell.
Mitosis is responsible for the growth of the organism and for replacement of worn-out cells of the body.
<br/><br/>
$vio<u>Stages of Mitosis</u>$black
<br/><br/>
The process of mitosis is divided into five stages: prophase, metaphase, anaphase, telophase, and cytokinesis.  There is also an interphase stage prior to the cell division process.  
<br/><br/>
$orange 1. Interphase $black
<br/><br/>
The interphase is the stage of the cell cycle wherein the cell spends most of its time. During interphase, the cell performs many of its functions including preparation for cell division.
<br/><br/>
$orange 2. Prophase $black
<br/><br/>
The prophase is the stage of cell division during which the chromosomes become visible as paired chromatids and the nuclear envelope disappears.
<br/><br/>
$orange 3. Metaphase $black
<br/><br/>
The metaphase is the stage of cell division during which the spindle fibers attach themselves to the centromeres of the duplicated chromosomes. At this stage, the chromosomes also line up along the equatorial plate of the spindle.
<br/><br/>
$orange 4. Anaphase $black
<br/><br/>
The anaphase is the stage of cell division during which the spindle fibers shorten and the centromere splits, separating the sister chromatids in the chromosomes from each other.  
The separated sister chromatids become the daughter chromosomes, which move away from one another to opposite poles of the spindle.
<br/><br/>
$orange 5. Telophase $black
<br/><br/>
The telophase is the stage of cell division during which the separated chromosomes reach the opposite poles of the dividing cell and the nuclei of the daughter cells are formed. 
The nuclear envelopes of the nuclei reform then the chromosomes uncoil, after which the spindle fibers disintegrate.
<br/><br/>
$orange 6. Cytokinesis $black
<br/><br/>
This last stage of mitosis is called 'cytokinesis'. It is the stage in which the cytoplasmic division of the parent cell takes place, bringing about its actual separation into two daughter cells. 
Each daughter cell contains exactly the same set of chromosomes as the parent cell.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/><br/><br/>
@blue
Meiosis
@nblue
<br/><br/>
Meiosis is the type of cellular division in which the number of chromosomes are reduced by half through the separation of homologous chromosomes, producing two haploid cells.  
This is the type of cell division used in the production of haploid sex cells or gametes.
<br/><br/>
$vio<u>Stages of Meiosis</u>$black
<br/><br/>
Meiosis consists of two divisions, both of which follow the same stages as mitosis (prophase, metaphase, anaphase, telophase).
<br/><br/>
Meiosis is preceded by interphase, during which DNA is replicated to produce chromosomes consisting of two sister chromatids.
A second growth phase called interkinesis may occur between meiosis I and II, but no DNA replication occurs in this stage.
<br/><br/>
$red Meiosis I$black
<br/><br/>
The first meiotic division is a reduction division (diploid&#8594;haploid) wherein homologous chromosomes are separated.
<br/><br/>
$orange 1. Prophase 1 $black
<br/><br/>
During prophase 1, the chromosomes condense, the nuclear membrane dissolves, the homologous chromosomes form bivalents, and crossing over occurs.
<br/><br/>
$orange 2. Metaphase 1 $black
<br/><br/>
During metaphase 1, the spindle fibers from opposing centrosomes connect to the bivalents at the centromere and align them along the middle of the cell.
<br/><br/>
$orange 3. Anaphase 1 $black
<br/><br/>
During anaphase 1, the spindle fibers contract and split and the bivalent, homologous chromosomes move to opposite poles of the cell.
<br/><br/>
$orange 4. Telophase 1 $black
<br/><br/>
During telophase 1, the chromosomes decondense and the nuclear membrane may reform.
<br/><br/>
$orange 5. Cytokinesis 1 $black
<br/><br/>
During cytokinesis 1, the cell divides to form two haploid daughter cells.
<br/><br/>
$red Meiosis II$black
<br/><br/>
The second division separates sister chromatids (these chromatids may not be identical due to crossing over in prophase 1).
<br/><br/>
$orange 1. Prophase 2 $black
<br/><br/>
During prophase 2, the chromosomes condense, the nuclear membrane dissolves, and centrosomes move to opposite poles (perpendicular to before).
<br/><br/>
$orange 2. Metaphase 2 $black
<br/><br/>
During metaphase 2, the spindle fibers from opposing centrosomes attach to chromosomes at the centromere and align them along the cell equator.
<br/><br/>
$orange 3. Anaphase 2 $black
<br/><br/>
During anaphase 2, the spindle fibers contract and separate the sister chromatids and the chromatids (now called chromosomes) move to opposite poles.
<br/><br/>
$orange 4. Telophase 2 $black
<br/><br/>
During telophase 2, the chromosomes decondense and the nuclear membrane reforms.
<br/><br/>
$orange 5. Cytokinesis 2 $black
<br/><br/>
During cytokinesis 2, the cells divide to form four haploid daughter cells.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>

";
?>
