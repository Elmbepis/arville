<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Microscopic Organisms - Tutorials - SciencePluz.com</title>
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

<body style="background-repeat: repeat-x; background-position: top left;" background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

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
<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
								<span style="font-weight: 700">
								<font face="Arial" color="#990000" style="font-size: 20pt">What are Microscopic Organisms?</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Many living things 
															around us are so small 
															that we can not see 
															them with our own 
															eyes. We need a special 
															instrument called a 
															'microscope' to see 
															them.&nbsp; 
															Because of this, they are 
															called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'microscopic 
															organisms'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															or &nbsp; </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'microorganisms'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															for short.&nbsp; 
															They are also called
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'microbes'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															A </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															microscope</font><font face="Arial" style="font-size: 13pt" color="#333333">
															makes things 
															look much, much 
															bigger than they 
															really are.&nbsp; 
															Making very small 
															things look much 
															bigger is called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'magnifying'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
															A microscope can 
															magnify small things 
															a hundred or even a 
															thousand times. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="318" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/microscope.jpg" width="164" height="241"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														A microscope makes 
														things look bigger so 
														you can use it to study 
														microorganisms.</font></td>
													</tr>
												</table>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">Microorganisms that 
															cause diseases are 
															usually called
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'germs'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
															Because germs can 
															make us sick, we 
															must try not to get 
															them. Fortunately, 
															most microorganisms 
															are not harmful to 
															us.</font></p>
											<div align="left">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
												<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 20pt" color="#990000">
								What Microorganisms</font></span><p style="margin-top: 0px; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" color="#990000" style="font-size: 20pt">
								Look Like</font></span><br/><br/>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Different 
															microorganisms have 
															different 
															appearances. Some 
															look scary when seen 
															under a microscope, 
															while others just 
															have very simple 
															shapes.&nbsp; Here are some 
															examples of microorganisms.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#990000">
														Pictures of 
														Microorganisms</font></span></td>
													</tr>
													<tr>
														<td align="center" width="100%" colspan="2">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/bacteria1.jpg"></td>
														</tr>
													<tr>
														<td align="justify" valign="top" colspan="2">
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 12pt" color="#800080">
															Bacteria</font><font face="Arial" style="font-size: 12pt" color="#333333">
															are very simple 
															microorganisms.&nbsp; 
															They also have 
															simple shapes. </font>
															<font face="Arial" style="font-size: 12pt" color="#800080">
															Cocci</font><font face="Arial" style="font-size: 12pt" color="#333333">
															are bacteria 
															that are shaped like 
															a ball.&nbsp;&nbsp; </font>
															<font face="Arial" style="font-size: 12pt" color="#800080">
															Bacilli</font><font face="Arial" style="font-size: 12pt" color="#333333"> 
															are shaped like a 
															hotdog. </font>
															<font face="Arial" style="font-size: 12pt" color="#800080">
															Spirilla </font>
															<font face="Arial" style="font-size: 12pt" color="#333333">
															have a 
															spiral shape. Some 
															bacteria can make 
															people sick, but 
															some are also 
															useful.</font></p></td>
														</tr>
													<tr>
														<td align="center" width="100%" colspan="2">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="100%" colspan="2">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:5px">
														<img border="0" src="images/molds1.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top" colspan="2">
											<p style="margin:0 25px; " align="justify">
											<font face="Arial" style="font-size: 12pt" color="#800080">
											Molds</font><font face="Arial" style="font-size: 12pt" color="#333333"> are 
											microscopic 
											fungi.&nbsp; They look like thin branches.&nbsp;
											As they grow in large numbers, they 
											become visible.&nbsp; The greenish 
											stuff that we see on old bread are 
											molds.</font></p></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center" width="50%">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/amoeba.jpg"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:px">
														<img border="0" src="images/rotifers.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="justify">
														<font face="Arial" color="#800080" style="font-size: 12pt">
															Amoebas</font><font face="Arial" color="#333333" style="font-size: 12pt"> are 
														microbes 
															that can change 
															their shape. They 
															eat their food by 
															surrounding it with 
															their body and then 
															swallowing it.</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px">
															<font face="Arial" style="font-size: 12pt" color="#800080">
															Rotifers</font><font face="Arial" style="font-size: 12pt" color="#333333"> 
														are very tiny animals 
														that live in water and 
														whose heads have a crown 
														of cilia. They use their 
														cilia to swim.</font></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center" width="50%">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:px">
														<img border="0" src="images/flatworms.jpg" width="274" height="214"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:px">
														<img border="0" src="images/roundworms.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="justify">
														<font face="Arial" color="#800080" style="font-size: 12pt">
															Flatworms</font><font face="Arial" color="#333333" style="font-size: 12pt">
															are simple 
															animals with soft, 
															flat bodies. Their 
															bodies are covered 
															with tiny cilia, 
														which they use for 
														swimming. Flatworms have 
														a head with two or more 
														eyes.&nbsp; </font>
														</td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px">
															<font face="Arial" style="font-size: 12pt" color="#800080">
															Roundworms</font><font face="Arial" style="font-size: 12pt" color="#333333"> 
														are colorless worm-like 
														animals.&nbsp; Their 
														bodies are not flat but 
														rounded. They are also 
														shaped like the letter 
														'S'.</font></td>
													</tr>
													</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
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