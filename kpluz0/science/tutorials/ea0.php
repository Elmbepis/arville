<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Planet Earth - Tutorials - SciencePluz.com</title>
<script language="JavaScript">
<!--
function FP_swapImg() {//v1.0
 var doc=document,args=arguments,elm,n; doc.$imgSwaps=new Array(); for(n=2; n<args.length;
 n+=2) { elm=FP_getObjectByID(args[n]); if(elm) { doc.$imgSwaps[doc.$imgSwaps.length]=elm;
 elm.$src=elm.src; elm.src=args[n+1]; } }
}

function FP_preloadImgs() {//v1.0
 var d=document,a=arguments; if(!d.FP_imgs) d.FP_imgs=new Array();
 for(var i=0; i<a.length; i++) { d.FP_imgs[i]=new Image; d.FP_imgs[i].src=a[i]; }
}

function FP_getObjectByID(id,o) {//v1.0
 var c,el,els,f,m,n; if(!o)o=document; if(o.getElementById) el=o.getElementById(id);
 else if(o.layers) c=o.layers; else if(o.all) el=o.all[id]; if(el) return el;
 if(o.id==id || o.name==id) return o; if(o.childNodes) c=o.childNodes; if(c)
 for(n=0; n<c.length; n++) { el=FP_getObjectByID(id,c[n]); if(el) return el; }
 f=o.forms; if(f) for(n=0; n<f.length; n++) { els=f[n].elements;
 for(m=0; m<els.length; m++){ el=FP_getObjectByID(id,els[n]); if(el) return el; } }
 return null;
}
// -->
</script>
</head>

<body style="background-repeat: repeat-x; background-position: top left;" background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="../modules/science-menu.php">
				<img border="0" src="../../images/header-logo.jpg"></a></td>
				<td width="133" valign="top">
										<a href="../../how-to-use-kpluz.php">
										<img border="0" id="img1" src="../../images/header1a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="../../bluebars_student.php">
										<img border="0" id="img2" src="../../images/header2a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="../../programs.php">
										<img border="0" id="img3" src="../../images/header3a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../community.php">
										<img border="0" id="img4" src="../../images/header4a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../contact.php">
										<img border="0" id="img5" src="../../images/header5a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../logout.php">
										<img border="0" id="img6" src="../../images/header6a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../images/header6b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../images/header6a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../images/header6c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../images/header6b.jpg')"></a></td>
			</tr>
		</table>
	</div>
	</td></tr></table>

</div>

	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0" id="table7">
			<tr>
				<td>
				<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table32">
					<tr>
						<td>
						<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table51">
							<tr>
								<td height="45" valign="bottom">
								<img border="0" src="../../images/lessons-gen-top.jpg"></td>
							</tr>
							<tr>
								<td  valign="top" background="../../images/lessons-gen-content.jpg">
								<div align="center">
											<div align="center">
<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
								<span style="font-weight: 700">
								<font face="Arial" color="#990000" style="font-size: 20pt">
								Our Planet Earth</font></span><br/>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Earth</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is our home planet.&nbsp; We must 
											take care of it because we live on 
											it.&nbsp; It is not just our home.&nbsp; 
											It is also the home of plants, 
											animals, and many other living 
											things.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Earth's</font></span></p>
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Landforms</font></span><br/><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/mountain.jpg"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/hill.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											mountain</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a landform that rises very 
											high.&nbsp;&nbsp; 
											</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											hill</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a small mountain.
											</font></p>
														</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/plain.jpg"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/plateau.jpg" width="235" height="213"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											plain</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a very large area of flat land 
											that is not raised.&nbsp;
											</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin-left: 25px; margin-right: 25px; margin-top: 5px; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											plateau</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a large, flat area of land that 
											is raised above the land around it. </font></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/volcano2.jpg" width="232" height="210"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/cave.jpg" width="230" height="215"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											volcano</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a mountain with an opening that 
											can erupt. The opening of a volcano 
											is called a
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											'crater'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											When a volcano erupts, it throws hot 
											lava, gases, and ashes out of its 
											crater.</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin-left: 25px; margin-right: 25px; margin-top: 5px; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											cave</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a large space inside the earth 
											with a hole on the outside where 
											people or animals can enter it.</font></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/valley.jpg"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/desert.jpg" width="231" height="213"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											valley</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a low area of land between hills 
											or mountains.</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin-left: 25px; margin-right: 25px; margin-top: 5px; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											desert</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a hot, dry landform with very little rainfall 
											and very few plants.</font></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/island.jpg" width="239" height="210"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/coast.jpg" width="238" height="210"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											An </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											island</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a piece of land that's surrounded 
											by water.</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin-left: 25px; margin-right: 25px; margin-top: 5px; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											coast</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a piece of land beside a sea. </font>
														</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/canyon.jpg" width="239" height="213"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/cliff.jpg" width="235" height="214"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											canyon</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a deep and narrow valley with 
											tall, steep rocks on its sides.&nbsp; 
											It often has a river flowing through 
											it.</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin-left: 25px; margin-right: 25px; margin-top: 5px; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											cliff</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a high and steep face of rock.
											</font></td>
													</tr>
													</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Earth's</font></span><p style="margin-bottom: 0; margin-top:-5px" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Water Bodies</font></span><br/><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/ocean.jpg" width="239" height="220"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/sea.jpg" width="237" height="218"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											An
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											ocean</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a very large body of salt 
											water.&nbsp; It is the 
											largest type of water body on Earth.  
											</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											sea</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is also a large body of salt water, 
											but&nbsp; it is smaller than an 
											ocean.</font></p>
														</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/river.jpg" width="237" height="220"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/stream2.jpg" width="243" height="219"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											river</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a large, running body of fresh 
											water.</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											stream</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is also a body of flowing fresh water, 
											but it is 
											smaller than a river.
											</font></p>
														</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/lake.jpg" width="241" height="219"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/pond.jpg" width="243" height="219"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											lake</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a large body of water on the 
											ground. It is mostly surrounded by 
											land.</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											pond</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a small lake.</font></p>
														</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/waterfall.jpg" width="247" height="218"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/canal.jpg" width="246" height="217"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											waterfall</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a stream of water that 
											falls from a high place.</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											canal</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a man-made body of water built on land. </font></p>
														</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/swamp.jpg" width="238" height="217"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/marsh.jpg" width="238" height="218"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											swamp</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a land that's always 
											wet or flooded. It has many woody 
											plants.</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											marsh</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a wet land with more grasses and 
											herbs than woody trees.</font></p>
														</td>
													</tr>
													</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											&nbsp; </font></p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											&nbsp;</p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											&nbsp;</p>
								</div>
								</td>
							</tr>
							<tr>
								<td valign="bottom" >
								<img border="0" src="../../images/lessons-gen-bottom.jpg" width="900" ></td>
							</tr>
							</table>
						</td>
					</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td bgcolor="#0086CE">
			<p align="center" style="margin-top: 5px; margin-bottom: 5px">
            <font style="font-size: 10pt"><span style="mso-spacerun: yes">
			<font face="Arial" color="#FFFFFF">
            Copyright&nbsp; 2010
        </font><b><font face="Arial" color="#365669">
        	<a href="../modules/science-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>