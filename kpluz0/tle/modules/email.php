<?php

$_SESSION['title'] = "Wastong Paggamit ng Email";

$questions = [
    "Ang '____' ay isang paraan ng pagpapadala ng mga elektronikong mensahe gamit ang kompyuter o gadyet sa ibang taong mayroon din nito.=email>IP address+search engine<browser",
    "May panganib na dulot ang pagbibigay ng anumang personal na impormasyon bilang tugon sa isang 'email'.=tama>mali",
    "Hindi mo dapat ibigay ang iyong 'username', 'password', o anupamang personal na impormasyon kahit kanino sa pamamagitan ng 'email' o 'text', kahit na ang humihingi ay nagsasabing nagtatrabaho siya sa isang institusyong kilala mo.=tama>mali",
    "Dapat tayong umiwas sa '____', o ang pagpapanggap ng mga 'cybercriminals' bilang isang bangko o 'credit card company' upang makakuha ng mahahalagang impormasyon sa kanilang mga bibiktimahin sa pamamagitan ng 'text' o 'email'.=phishing>computer viruses+spamming<spyware",
    "Alin sa mga sumusunod ang 'link' na kailangang i-'click' upang makasagot sa isang nakabukas na 'email'?=reply>compose+attach<send",
    "Alin sa mga sumusunod ang 'link' na kailangang i-'click' upang makapaglakip ng isang dokumento o 'media file' sa ipadadalang email?=attach>reply+compose<send",
    "Alin sa mga sumusunod ang 'link' na kailangang i-'click' upang maipadala ang 'email' na tapos nang isulat?=send>reply+compose<attach",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang makagawa ng isang bagong 'email' ay ____.=pula>asul+lila<berde**tle/modules/qimages/email1.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang makita ang mga 'email' na itinuturing mong napakahalaga ay ____.=asul>pula+lila<berde**tle/modules/qimages/email1.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang makita ang mga 'email' na pansamantala mong isinantabi at inihiwalay ngunit nais mo nang muling balikan upang asikasuhin ay ____.=lila>pula+asul<berde**tle/modules/qimages/email1.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang makita ang mga 'email' na dati mo nang naipadala ay ____.=berde>pula+lila<asul**tle/modules/qimages/email1.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang makita ang mga 'email' na hindi mo pa natatapos isulat o naipapadala ngunit naitago mo upang muling balikan ay ____.=kahel>pula+lila<asul**tle/modules/qimages/email1.jpg",
    "Ang dapat mong i-'type' sa patlang na itinuturo ng palasong kulay lila ay ____.=ang email address na padadalhan>ang email address na ikokopya nang lantaran+ang email address na ikokopya nang palihim<ang paksa ng email**tle/modules/qimages/email2.jpg",
    "Ang dapat mong i-'type' sa patlang na itinuturo ng palasong kulay berde ay ____.=ang paksa ng email>ang email address na ikokopya nang lantaran+ang email address na ikokopya nang palihim<ang email address na padadalhan**tle/modules/qimages/email2.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang lantaran kang makapagpadala ng kopya ng iyong 'email' sa iba pang mga tao ay ____.=asul>pula+lila<berde**tle/modules/qimages/email2.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang palihim kang makapagpadala ng kopya ng iyong 'email' sa iba pang mga tao ay ____.=pula>asul+lila<berde**tle/modules/qimages/email2.jpg",
    "Alin sa mga sumusunod ang 'link' na kailangang i-'click' upang makita ang listahan ng lahat ng mga mensaheng natanggap na?=inbox>sent+drafts<cc",
    "Sa email address na 'juandelacruz@gmail.com', ang 'juandelacruz' ay ang ____ ng 'email account'.=username>password+domain<domain extension",
    "Sa email address na 'pedrosantos@gmail.com', ang 'gmail.com' ay tumutukoy sa ____ ng ginagamit na 'email system'.=domain name>username+password<domain name extension",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang makapaglakip ng isang 'attachment' sa iyong 'email' ay ____.=kayumanggi>abo+itim<kahel**tle/modules/qimages/email2.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang makapaglagay ng isang 'link' sa iyong 'email' ay ____.=abo>kayumanggi+itim<kahel**tle/modules/qimages/email2.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang makapaglagay ng isang 'emoji' sa iyong 'email' ay ____.=kahel>kayumanggi+itim<abo**tle/modules/qimages/email2.jpg",
    "Ang kulay ng palasong nakaturo sa 'link' na kailangan mong i-'click' upang makapaglagay ng isang larawan sa iyong 'email' ay ____.=itim>kayumanggi+kahel<abo**tle/modules/qimages/email2.jpg",
];
