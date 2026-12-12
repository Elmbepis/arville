<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>




<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Tenses - EnglishPluz.com</title>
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

<body background="../../images/bluetop-bg.jpg" style="background-repeat: repeat-x; background-position: top left;" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="../modules/english-menu.php">
				<img border="0" src="../../images/header-logo.jpg"></a></td>
				<td width="133" valign="top">
										<a href="/how-to-use-kpluz.php">
										<img border="0" id="img1" src="../../images/header1a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="/bluebars_student.php">
										<img border="0" id="img2" src="../../images/header2a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="/programs.php">
										<img border="0" id="img3" src="../../images/header3a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/community.php">
										<img border="0" id="img4" src="../../images/header4a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/contact.php">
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
								<td valign="bottom" >
								<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Tenses</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; &nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; &nbsp;&nbsp;
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											There are three basic tenses in the 
											English language: </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											present</font><font face="Arial" style="font-size: 13pt" color="#333333">,
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											past</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											future</font><font face="Arial" style="font-size: 13pt" color="#333333">.
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Each tense has the following forms:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1. a </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											simple</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											form, </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2. a </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											progressive</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											(or </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											continuous</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											form, to indicate an action that is 
											currently ongoing</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3. a </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											perfect</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											form, to indicate an action that has 
											been completed </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4. a </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											perfect progressive</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											(or </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											perfect continuous</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											form, to indicate an ongoing action 
											that will be completed at some 
											definite time</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
																	</font></p>
											<table border="0" width="484" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/note-top.jpg" ></font></td>
												</tr>
												<tr>
													<td background="images/note-middle.jpg" width="484">
											<p style="margin-left: 53px; margin-right: 50px; margin-top: 0; margin-bottom: 0" align="center">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Present 
																	Tense Forms</font></p>
											<p style="margin-left: 53px; margin-right: 50px; margin-top: 0; margin-bottom: 0" align="center">
																	<font face="Arial" style="font-size: 14pt" color="#333333">
																	Simple:
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Richard 
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	eats</font><font face="Arial" style="font-size: 14pt" color="#000080">.</font></p>
											<p style="margin-left: 53px; margin-right: 50px; margin-top: 0; margin-bottom: 0" align="center">
																	<font face="Arial" style="font-size: 14pt" color="#333333">
																	Progressive:
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Richard 
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	is eating</font><font face="Arial" style="font-size: 14pt" color="#000080">.</font></p>
											<p style="margin-left: 53px; margin-right: 50px; margin-top: 0; margin-bottom: 0" align="center">
																	<font face="Arial" style="font-size: 14pt" color="#333333">
																	Perfect:
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Richard 
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	has eaten</font><font face="Arial" style="font-size: 14pt" color="#000080">.</font></p>
											<p style="margin-left: 53px; margin-right: 50px; margin-top: 0; margin-bottom: 0" align="center">
																	<font face="Arial" style="font-size: 14pt" color="#333333">
																	Perfect 
																	Progressive:
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Richard 
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	has been 
																	eating</font><font face="Arial" style="font-size: 14pt" color="#000080">.</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
																	</font></p>
											<table border="0" width="484" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/note-top.jpg" ></font></td>
												</tr>
												<tr>
													<td background="images/note-middle.jpg" width="484">
											<p style="margin:0 30px; " align="center">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Past Tense 
																	Forms</font></p>
											<p style="margin:0 30px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#333333">
																	Simple:
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Richard 
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	ate</font><font face="Arial" style="font-size: 14pt" color="#000080">.</font></p>
											<p style="margin:0 30px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#333333">
																	Progressive:
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Richard 
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	was eating</font><font face="Arial" style="font-size: 14pt" color="#000080">.</font></p>
											<p style="margin:0 30px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#333333">
																	Perfect:
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Richard 
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	had eaten</font><font face="Arial" style="font-size: 14pt" color="#000080">.</font></p>
											<p style="margin:0 30px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#333333">
																	Perfect 
																	Progressive:
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Richard 
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	had been 
																	eating</font><font face="Arial" style="font-size: 14pt" color="#000080">.</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
																	</font></p>
											<table border="0" width="484" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/note-top.jpg" ></font></td>
												</tr>
												<tr>
													<td background="images/note-middle.jpg" width="484">
											<p style="margin:0 30px; " align="center">
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Future Tense 
																	Forms</font></p>
											<p style="margin:0 30px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#333333">
																	Simple:
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Richard 
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	will eat</font><font face="Arial" style="font-size: 14pt" color="#000080">.</font></p>
											<p style="margin:0 30px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#333333">
																	Progressive:
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Richard 
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	will be 
																	eating</font><font face="Arial" style="font-size: 14pt" color="#000080">.</font></p>
											<p style="margin:0 30px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#333333">
																	Perfect:
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Richard 
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	will have 
																	eaten</font><font face="Arial" style="font-size: 14pt" color="#000080">.</font></p>
											<p style="margin:0 30px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#333333">
																	Perfect 
																	Progressive:
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	Richard 
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	will have 
																	been eating</font><font face="Arial" style="font-size: 14pt" color="#000080">.</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	In the 
																	sentence 
																	above, the 
																	different 
																	forms of the 
																	verb </font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	'eat'</font><font face="Arial" style="font-size: 13pt" color="#333333">
																	for 
																	different 
																	tenses were 
																	presented.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To get much more examples and more 
											in-depth explanations of the 
											different forms of English tenses, 
											click on the following links:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																							<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">To learn more about the different forms of past tense, <a href="t-tenses-past.php">click here</a>.</font></p>
											<div class="wrapper">
												<div id="static-pages0">
													<div class="page-width">
														<div id="free-resources0" class="page-right-side">
															<div class="page-chunk adjectives">
																<div class="page-chunk-pad">
																							<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">To learn more about the different forms of present tense, <a href="t-tenses-present.php">click here</a>.</font></p>
																							<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">To learn more about the different forms of future tense, <a href="t-tenses-future.php">click here</a>.</font></p>
																							<p style="margin: 0 80px"><font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; </font></p>
																							<p style="margin: 0 80px"><font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt">
											<a href="home-tutorials.php">
											<img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></a></font></p>
																							<p style="margin: 0 80px"><font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; </font></p>
																							<p style="margin: 0 80px"><font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; </font>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										</td>
									</tr>
								</table>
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
        	<a href="../modules/english-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>