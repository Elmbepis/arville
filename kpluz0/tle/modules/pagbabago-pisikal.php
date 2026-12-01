<?php

$_SESSION['title'] = "Mga Pagbabagong Pisikal sa Sarili";

$questions = [
    "Sa pagdadalaga, nagiging mas malapad ang mga balakang ng isang babae kaysa sa kanyang mga balikat.=tama>mali",
    "Sa pagbibinata, lumalaki ang 'larynx' at humahaba at kumakapal ang 'vocal cords' ng isang lalaki kaya nagiging mababa ang kanyang boses.=tama>mali",
    "Sa pagbibinata o pagdadalaga, nagiging mas pawisin ang mga kili-kili ng isang tao kaya kailangan niyang maligo araw-araw upang maiwasan ang pangangamoy ng kanyang katawan.=tama>mali",
    "Karaniwan lamang para sa isang batang nagbibinata o nagdadalaga ang malito sa kanyang nararamdaman kaya madalas siyang magpakita ng mga malalakas na emosyong gaya ng takot, galit, o pagkabahala.=tama>mali",
    "Karaniwan lamang para sa isang batang nagbibinata o nagdadalaga ang maghangad ng kalayaan mula sa kanyang mga magulang kaya mas pinipili niyang ilabas ang kanyang mga suliranin at damdamin sa kanyang mga kaibigan.=tama>mali",
    "Higit na mabilis ang pagtangkad ng isang taong nagbibinata o nagdadalaga kaysa sa isang pangkaraniwang bata.=tama>mali",
    "Ang mga babae ay karaniwang may dalawang obaryo at ito ang mga 'reproductive glands' na gumagawa at naglalabas ng kanilang 'testosterone'.=mali>tama",
    "Ang tawag sa 'female hormones' ay 'androgens' habang ang mga 'male hormones' naman ay tinatawag na 'estrogens'.=mali>tama",
    "Walang kinalaman ang mga 'hormones' sa mga pagbabagong pisikal at seksuwal na nagaganap sa isang taong nagdadalaga o nagbibinata.=mali>tama",
    "Sa pangkalahatan, mas maagang nagaganap ang pagbibinata kaysa sa pagdadalaga.=mali>tama",
    "Sa pagbibinata o pagdadalaga, karaniwang nagiging mas malumanay, kalmado, at hindi pabago-bago ang emosyon ng isang nagbibinata o nagdadalaga kaya mas madali silang pakitunguhan.=mali>tama",
    "Nababawasan ng langis ang balat ng isang nagbibinata o nagdadalaga kaya bihira o hindi siya nagkakaroon ng taghiyawat sa kanyang mukha.=mali>tama",
    "Sa pangkalahatan, nagsisimula ang pagdadalaga sa edad na ____ anyos.=10 to 14>7 to 11+12 to 16<13 to 17",
    "Sa pangkalahatan, nagsisimula ang pagbibinata sa edad na ____ anyos.=12 to 16>7 to 11+8 to 12<14 to 18",
    "Alin sa mga sumusunod ang salitang Ingles na tumutukoy sa unang regla ng isang nagdadalaga?=menarche>puberty+adolescence<semenarche",
    "Alin sa mga sumusunod ang salitang Ingles na tumutukoy sa unang pagkakaroon ng 'sperm' ng isang nagbibinata?=semenarche>puberty+adolescence<menarche",
    "Ang ____ gland ang gumagawa ng 'growth hormones' na nagpapatangkad o nagpapalaki sa isang tao lalo na sa kanyang pagdadalaga o pagbibinata.=pituitary>thyroid+adrenal<pineal",
    "Alin sa mga sumusunod ang 'male hormone' na nagpapalabas ng mga bagong katangiang seksuwal ng isang taong nagbibinata?=testosterone>estrogen+adrenaline<insulin",
    "Sa pagdadalaga o pagbibinata, alin sa mga sumusunod ang pisikal na pagbabagong nagaganap sa bahagi ng katawang minarkahan ng titik 'A' sa larawan?=pagtubo ng buhok at pagpapawis>paglaki+paglapad<pagreregla**tle/modules/qimages/adolescence1.jpg",
    "Sa pagdadalaga, alin sa mga sumusunod ang pangunahing pisikal na pagbabagong nagaganap sa bahagi ng katawang minarkahan ng titik 'B' sa larawan?=paglaki>pagtubo ng buhok+pagreregla<paglalangis**tle/modules/qimages/adolescence1.jpg",
    "Sa pagdadalaga, alin sa mga sumusunod ang pisikal na pagbabagong nagaganap sa bahagi ng katawang minarkahan ng titik 'D' sa larawan?=pagreregla>pagiging malangis+paglapad<pagkakaroon ng sperm**tle/modules/qimages/adolescence1.jpg",
    "Sa pagdadalaga, alin sa mga sumusunod ang pisikal na pagbabagong nagaganap sa bahagi ng katawang minarkahan ng titik 'E' sa larawan?=pagtubo ng buhok>pagpapawis+paglapad<pagkakaroon ng sperm**tle/modules/qimages/adolescence1.jpg",
    "Sa pagbibinata, alin sa mga sumusunod ang pangunahing pisikal na pagbabagong nagaganap sa mga bahagi ng katawang minarkahan ng titik 'F' sa larawan?=pagtubo ng buhok>pagkakaroon ng sperm+paglapad<paglalangis**tle/modules/qimages/adolescence1.jpg",
    "Sa pagbibinata, alin sa mga sumusunod ang pisikal na pagbabagong nagaganap sa bahagi ng katawang minarkahan ng titik 'G' sa larawan?=pagtubo ng buhok>paglalangis+paglapad<pagreregla**tle/modules/qimages/adolescence1.jpg",
    "Ang mga bahagi ng katawang apektado ng 'semenarche' sa pagbibinata ay minarkahan ng mga titik ____ sa larawan.=H at I>F at A+D at H<E at I**tle/modules/qimages/adolescence1.jpg",
    "Alin sa mga sumusunod ang salitang Ingles na tumutukoy sa pagdudugong nararanasan ng isang dalaga tuwing natatanggal ang sapin ng kanyang matris?=menstruation>menopause+ovulation<fertilization",
    "Ang lahat ng mga sumusunod ay makakatulong sa isang nagbibinata o nagdadalagang makaiwas sa 'body odor' maliban sa ____.=pag-eehersisyo>paggamit ng deodorant+paliligo araw-araw<paggamit ng antibacterial soap sa paliligo",
];
