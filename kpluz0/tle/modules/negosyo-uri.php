<?php

$_SESSION['title'] = "Mga Uri ng Negosyo";

$questions = [
    "Kung ikaw ay magtatayo ng isang korporasyon, kailangan mo itong irehistro sa lahat ng mga sumusunod maliban sa ____.=DTI>SEC+BIR<Opisina ng Mayor",
    "Kung ikaw ay magtatayo ng isang negosyong sole proprietorship, kailangan mo itong irehistro sa lahat ng mga sumusunod maliban sa ____.=SEC>DTI+BIR<Opisina ng Mayor",
    "Ang ____ ay isang negosyong pagmamay-ari at pinamamahalaan ng iisang tao lamang.=sole proprietorship>partnership+korporasyon<kooperatiba",
    "Kung nais mong magkaroon ng isang 'pet shop' sa inyong komunidad nang walang ibang kasosyo, ang uri ng negosyong dapat mong irehistro ay ____.=sole proprietorship>partnership+korporasyon<kooperatiba",
    "Kung ikaw at ang pinakamatalik mong kaibigan ay nais maghati nang pantay sa pagbubukas ng isang 'gym' sa inyong komunidad, ang uri ng negosyong dapat ninyong irehistro ay ____.=partnership>sole proprietorship+korporasyon<kooperatiba",
    "Kung may 30 magsasakang nais magsanib-puwersa upang mailuwas nila sa Kamaynilaan ang kanilang mga produkto, ang uri ng negosyong dapat nilang irehistro ay ____.=kooperatiba>partnership+korporasyon<sole proprietorship",
    "Kung may 5 magkakaibigang nais magtayo ng isang 'software development company' na ituturing ng batas bilang isang 'independent entity', ang uri ng negosyong dapat nilang irehistro ay ____.=korporasyon>partnership+kooperatiba<sole proprietorship",
    "Ang ____ ay isang negosyong maituturing na isa ring samahang pagmamay-ari at pinamamahalaan ng mga kasapi nito.=kooperatiba>partnership+korporasyon<sole proprietorship",
    "Alin sa mga sumusunod ang uri ng negosyong pagmamay-ari ng dalawa hanggang 15 katao at itinuturing bilang isang hiwalay na nilalang mula sa mga may-ari nito?=korporasyon>partnership+sole proprietorship<kooperatiba",
    "Ang ____ ay isang negosyong pagmamay-ari ng dalawa o higit pang kataong pantay-pantay ang karapatan at responsibilidad sa pagpapatakbo nito.=partnership>sole proprietorship+korporasyon<kooperatiba",
    "Alin sa mga sumusunod ang uri ng negosyo kung saan ang kita ay hindi napupunta sa mga may-ari nito kundi ginagamit para sa mga adbokasiya o layuning pangkawanggawa?=non-profit organization>cooperative+for-profit organization<sole proprietorship",
    "Alin sa mga sumusunod ang uri ng negosyong kumikita sa pamamagitan ng pagbebenta o pagpapaarkila ng mga bahay o gusali?=real estate>pagmamanupaktura+agrikultura<transportation",
    "Ang negosyong ____ ay ang paggawa ng mga produkto sa pamamagitan ng paggamit ng lakas-tao, makina, kasangkapan, at kemikal o biological na pagpoproseso o pagbabalangkas.=pagmamanupaktura>serbisyo+transportasyon<pagtitingi",
    "Ang negosyong ____ ay kumikita hindi sa pagbebenta ng mga pisikal na bagay kundi sa pamamagitan ng paglilingkod sa mga parokyano.=serbisyo>pagtitingi+pagmamanupaktura<pangangalakal",
    "Ang negosyong ____ ay kumikita sa pamamagitan ng pagpapautang nang may interes o pagpapalago ng salapi sa pamamagitan ng pamumuhunan sa iba pang mga uri ng negosyo.=pinansyal>transportasyon+serbisyo<pagtitingi",
    "Ikaw ay nasa negosyong ____ kung bumibili ka ng mga damit sa Taytay nang maramihan at ibinebenta mo ang mga ito nang paisa-isa sa mas mataas na halaga.=pagtitingi>transportasyon+serbisyo<pinansyal",
    "Ikaw ay nasa negosyong ____ kung mayroon kang sampung dyip na pumapasada araw-araw upang sakyan ng publiko.=transportasyon>pagtitingi+konstruksyon<pinansyal",
    "Ikaw ay nasa negosyong ____ kung mayroon kang mga 'school bus' na naghahatid at sumusundo sa mga batang pumapasok sa paaralan.=transportasyon>edukasyon+konstruksyon<pinansyal",
    "Ikaw ay nasa negosyong ____ kung nag-aangkat ka ng mga sapatos mula sa ibang bansa at ibinebenta mo ang mga ito sa mga tindahan ng sapatos sa mga mall.=pangangalakal>pagtitingi+serbisyo<pinansyal",
    "Ikaw ay nasa negosyong ____ kung nag-aangkat ka ng mga gulay mula sa Benguet at ibinebenta mo ang mga ito nang bultuhan sa mga tindero at tindera ng mga gulay sa Divisoria.=pangangalakal>pagtitingi+serbisyo<pinansyal",
    "Ikaw ay nasa negosyong ____ kung bumibili ka ng mga laruan sa Divisoria nang maramihan at ibinebenta mo ang mga ito nang paisa-isa sa mas mataas na halaga sa iyong tindahan.=pagtitingi>transportasyon+agrikultural<pagkain",
    "Ikaw ay nasa negosyong ____ kung nagtitinda ka ng almusal, tanghalian, at hapunan sa iyong karinderya.=pagkain>transportasyon+agrikultural<pinansyal",
    "Ikaw ay nasa negosyong ____ kung ikaw ay isang 'event organizer'.=serbisyo>pagkain+agrikultural<pinansyal",
    "Ang lahat ng mga ito ay mga halimbawa ng negosyong serbisyo maliban sa ____.=paggawa ng mga parol>transportasyon+edukasyon<vlogging",
    "Ang lahat ng mga ito ay mga halimbawa ng negosyong serbisyo maliban sa ____.=babuyan>pagkanta sa mga kasal+pagkukumpuni ng kompyuter<paglilinis ng mga gusali",
    "Ang lahat ng mga ito ay mga halimbawa ng negosyong serbisyo maliban sa ____.=palaisdaan>pagmamanikyur+pagmemekaniko<paglalaba",
    "Ang lahat ng mga ito ay mga halimbawa ng negosyong agrikultural maliban sa ____.=sanglaan>niyugan+manukan<babuyan",
    "Ang lahat ng mga ito ay mga halimbawa ng negosyong agrikultural maliban sa ____.=paaralan>manggahan+maisan<kambingan",
];
