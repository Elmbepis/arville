<?php

$grd=$grd;
$title="Identifying Fact and<br/>Nonfact Images";
$red="<font color='#CC0000'>";
$vio="<font color='#800080'>";
$blue="<font color='#0000CC'>";
$black="<font color='#000000'>";
$img1="images/fact-opinion1.jpg";
$img2="images/fact-opinion2.jpg";
$img3="images/fact-opinion3.jpg";
$img4="images/fact-opinion4.jpg";
$img5="images/fact-opinion5.jpg";
$img6="images/fact-opinion6.jpg";
$img7="images/fact-opinion-ex1.jpg";
$img8="images/fact-opinion-ex2.jpg";
$img9="images/fact-opinion-ex3.jpg";
$img10="images/fact-opinion-ex4.jpg";
$img11="images/fact-opinion-ex5.jpg";

if ($format==1){
	$tfont1="<span lang='EN-US' style='font-size:18pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:18pt;color:#000000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:20pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:18pt;color:#BB0000'>"; 
	}
else{
	$tfont1="<span lang='EN-US' style='font-size:30pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:30pt;color:#000000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:32pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:30pt;color:#BB0000'>"; 
	}

$article="
A fact is something that is known to be true.
It is consistent with reality and can be proven to be true by evidence.
<br/><br/>
Something that is not a fact is a nonfact.
An opinion, or a belief or judgment about something, is an example of a nonfact.
Unlike a fact, an opinion isn't always true.
<br/><br/>
In this lesson, we will learn to distinguish fact images from nonfact ones.
<br/><br/><br/>
@blue
Fact Images
@nblue
<br/>
A fact image is a picture that depicts a fact or something that can be proven or verified.
To understand this, let's look at some examples.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/><br/>
The picture above compares the sizes of the economies of ASEAN countries.
It uses actual gross domestic product (GDP) data from the World Bank to make the comparison. 
GDP numbers can be verified, so this is a fact image.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>
<br/><br/>
The picture above is a chart of Earth's average temperature levels from 1850 to 2018. 
This chart is based on actual temperature measurements that could be verified from records, so this is a fact image.<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img3'>
</td></tr></table>
<br/><br/>
The picture above shows a typical world map. 
This map was made using verifiable common knowledge that people generally accept as true, so this is a fact image. 
<br/><br/><br/>
@blue
Nonfact Images
@nblue
<br/>
A nonfact image is a picture of something that is not factual.
It may also depict something that could never be proven to be true, even if there's a chance that it could be true.
To understand this, let's look at some examples.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img4'>
</td></tr></table>
<br/><br/>
The picture above shows a meme.
It's funny but, obviously, its message isn't true.
It is therefore a nonfact image. 
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img5'>
</td></tr></table>
<br/><br/>
The picture above is a political cartoon with caricatures of Donald Trump and Angela Merkel.
Political cartoons are satirical expressions of opinions, not facts, so they are generally nonfact images. 
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img6'>
</td></tr></table>
<br/><br/>
The picture above shows an artist's depiction of the Tyrannosaurus rex.
Nobody has actually seen a dinosaur, and even scientists couldn't agree on what a T. rex looks like.
Although many of its features are based on facts, this illustration of the T. rex could never be verified to be accurate, so it is a nonfact image. 
<br/><br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont3 Exercise </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#E6FEED' bordercolor='#D2FBD8'>
<tr><td align='left' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1
Tell whether the following pictures are fact or nonfact:<br/><br/>$tfont1
<table align='center'><tr><td align='center'>
<img border='0' src='$img7'>
</td></tr></table><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img8'>
</td></tr></table><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img9'>
</td></tr></table><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img10'>
</td></tr></table><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img11'>
</td></tr></table>
</td>
</tr></table>
<br/><br/>
<table width='90%' align='center'><tr><td align='center'><b>$tfont4 Answers to the Exercise </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='90%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#EEEEEE' bordercolor='#DDDDDD'>
<tr><td align='left' width = '100%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont2
1. fact<br/>
2. nonfact<br/>
3. fact<br/>
4. fact<br/>
5. nonfact
</td>
</tr></table> 
";



















