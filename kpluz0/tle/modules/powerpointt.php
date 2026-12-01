<?php

$_SESSION['title'] = "Paglikha ng Presentasyon<br/>Gamit ang MS PowerPoint";

$questions = [
    "Alin sa mga sumusunod ang popular na 'slide presentation program' na nilikha ng Microsoft?=MS PowerPoint>MS Word+MS Excel<MS Publisher",
    "Ang ____ ng PowerPoint ay natatagpuan sa ibabaw ng pahina at naglalaman ng mga 'buttons' para sa mga pinakamadalas mong gamiting 'commands', kabilang ang mga paborito mong 'commands' na idinagdag mo rito.=Quick Access Toolbar>Title Bar+Status Bar<Ribbon",
    "Ano ang tawag sa binilugang bahagi ng 'PowerPoint window' sa larawan?=Quick Access Toolbar>Title Bar+Status Bar<Ribbon**tle/modules/qimages/ppt1.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang simulang patakbuhin ang iyong 'slide show' mula sa pinakaunang 'slide' nito ay ____.=pula>asul+kahel<lila**tle/modules/qimages/ppt1.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang simulang patakbuhin ang iyong 'slide show' mula sa aktibo o nakasalang na 'slide' nito ay ____.=asul>pula+kahel<lila**tle/modules/qimages/ppt1.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang makapagdagdag ka ng larawan o teksto sa iyong 'slide presentation' ay ____.=berde>itim+kahel<lila**tle/modules/qimages/ppt1.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang magkaroon ng iisang tema o itsura ang bawat 'slide' ng iyong 'slide presentation' ay ____.=itim>berde+kahel<lila**tle/modules/qimages/ppt1.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang maglagay ng 'visual effect' sa paglipat ng isang 'slide' sa iyong 'slide presentation' patungo sa susunod na 'slide' ay ____.=lila>itim+kahel<berde**tle/modules/qimages/ppt1.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang mapagalaw ang isang larawan o teksto sa isang 'slide' ng iyong 'slide presentation' kung ito ay tumatakbo na bilang isang 'slide show' ay ____.=kahel>berde+itim<lila**tle/modules/qimages/ppt1.jpg",
    "Ano ang tawag sa binilugang bahagi ng 'PowerPoint window' sa larawan?=Title Bar>Quick Access Toolbar+Status Bar<Ribbon**tle/modules/qimages/ppt2.jpg",
    "Sa aling 'PowerPoint tab' matatagpuan ang mga 'links' na ipinapakita sa larawan?=Home>Slide Show+Transitions<Animations**tle/modules/qimages/ppt2.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang ipakita ang isang teksto nang pababa imbes na pahalang ay ____.=pula>asul+kahel<lila**tle/modules/qimages/ppt2.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang magtalaga ng posisyon ng isang teksto relatibo sa 'text box' nito ay ____.=asul>pula+kahel<lila**tle/modules/qimages/ppt2.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang magsingit ng 'text box' sa iyong aktibong 'slide' ay ____.=lila>berde+kahel<itim**tle/modules/qimages/ppt2.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang magsingit ng manipis na palasong maaaring pumunta sa anumang direksyon sa iyong aktibong 'slide' ay ____.=berde>lila+kahel<itim**tle/modules/qimages/ppt2.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang magsingit ng pahalang na palasong nababago ang lapad sa iyong aktibong 'slide' ay ____.=itim>lila+kahel<berde**tle/modules/qimages/ppt2.jpg",
    "Kapag pinindot mo ang 'link' na itinuturo ng kahel na palaso sa larawan, magagawa mo ang lahat ng mga ito maliban sa ____.=magkulay ng mga bagay sa islayd>magpalitaw o magpalubog ng mga bagay sa islayd+magpangkat ng mga bagay sa islayd<magposisyon ng mga bagay sa islayd**tle/modules/qimages/ppt2.jpg",
    "Ano ang tawag sa bahagi ng 'PowerPoint Window' kung saan matatagpuan ang lahat ng mga 'tabs'?=Ribbon>Title Bar+Status Bar<Quick Access Toolbar",
    "Ang lahat ng mga ito ay mga 'presentation views' sa PowerPoint maliban sa ____.=Handout Master View>Normal View+Reading View<Slide Sorter View",
    "Ang lahat ng mga ito ay mga 'master views' sa PowerPoint maliban sa ____.=Notes Page View>Handout Master View+Slide Master View<Notes Master View",
    "Kung nais mong magdagdag ng teksto sa isang islayd, kailangan mo munang lumikha ng isang ____ kung saan mo maita-'type' ang tekstong nais mong ilagay.=Text Box>Header+Footer<Word Art",
    "Upang makalikha ng isang 'text box' sa iyong islayd, kailangan mong i-'click' ang '____ tab', ang '____ button', at ang posisyon sa islayd kung saan mo ito gustong isingit.=Insert, Text Box>Text Box, Insert+Add, Text Box<Text Box, Add",
    "Upang makapagdagdag ng larawan sa iyong islayd, kailangan mong i-'click' ang '____ tab' at '____ button' at piliin ang larawang idadagdag gamit ang 'dialog box' na lilitaw.=Insert, Picture>Picture, Insert+Add, Picture<Picture, Add",
    "Aling 'tab' ang dapat mong i-'click' kung nais mong magkaroon ang iyong islayd ng alinman sa mga sumusunod: awdyo, bidyo, 'clip art', o tsart?=Insert>Home+Design<Format",
    "Ang 'Cut', 'Push', 'Wipe', 'Split', 'Flash', 'Reveal', 'Checkerboard', at 'Uncover' ay mga halimbawa ng '____' sa MS PowerPoint.=transitions>designs+animations<shows",
    "Ang 'Appear', 'Fly In', 'Float In', 'Wheel', 'Zoom', 'Bounce', at 'Spin' ay mga halimbawa ng '____' sa MS PowerPoint.=animations>designs+transitions<shows",
    "Upang makapagdagdag ng 'hyperlink' sa isang teksto sa iyong islayd, kailangan mong ____.=piliin ang teksto, pindutin ang Insert, at pindutin ang Hyperlink>piliin ang teksto, pindutin ang Hyperlink, at pindutin ang Insert+piliin ang teksto, pindutin ang Add, at pindutin ang Hyperlink<piliin ang teksto, pindutin ang Hyperlink, at pindutin ang Add",
];
