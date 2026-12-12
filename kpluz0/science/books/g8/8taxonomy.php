<?php
 
$grd=$grd;
$title="The Hierarchical<br/>Taxonomic System";
$img1="images/taxonomy1.jpg";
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
Taxonomy refers to the branch of science that deals with the biological classification of different living organisms. 
The sequence of successive levels of biological classification of organisms is called the taxonomic hierarchy.
Each classification level or group of organisms in the taxonomic hierarchy is called a taxon (plural: taxa).
<br/><br/>
In modern taxonomy, the taxonomic hierarchy consists of seven (7) main taxa. Listed from broadest to most specific, they are: kingdom, phylum, class, order, family, genus, and species.
<br/><br/><br/>
@blue
Taxa of the<br/>Taxonomic Hierarchy 
@nblue
<br/><br/>$vio<u>
Kingdom
</u>$black<br/><br/>
The kingdom is the highest level of classification in the taxonomic hierarchy.  
There are 5 kingdoms under which all known living organisms are classified: Animalia (animals), Plantae (plants), Fungi, Protista, and Monera.
<br/><br/>$vio<u>
Phylum
</u>$black<br/><br/>
The next level of classification in the taxonomic hierarchy is the phylum, which is more specific than the kingdom.
<br/><br/>
There are more than 30 recognized phyla in Kingdom Animalia, notable examples of which include the Phyla Chordata (mammals, birds, fishes, reptiles, etc.), 
Arthropoda (insects, arachnids, crabs, lobsters, etc.), and Mollusca (squids, snails, clams, oysters, etc.).
<br/><br/>
A kingdom is broader than a phylum, so for any given phylum belonging to a kingdom, there are organisms in the kingdom that are no longer included in the phylum. 
For example, all vertebrates and invertebrates belong to Kingdom Animalia, but only vertebrates and a very few invertebrates would be found in Phylum Chordata.
<br/><br/>$vio<u>
Class
</u>$black<br/><br/>
The next level of classification in the taxonomic hierarchy is the class, which is more specific than the phylum.
<br/><br/>
There are more than 100 classes under the more than 30 phyla in Kingdom Animalia. 
Notable examples of classes under Phylum Chordata include the Classes Mammalia (mammals), Aves (birds), Reptilia (reptiles), and Osteichthyes (bony fishes).
Notable examples of classes under Phylum Arthropoda include the Classes Insecta (insects), Arachnida (arachnids such as spiders and scorpions), and Crustacea (crustaceans such as crabs and lobsters).
<br/><br/>$vio<u>
Order
</u>$black<br/><br/>
The taxon below the class in the taxonomic hierarchy is the order. As such, an order is more specific than its class.
Notable examples of orders under Class Mammalia include the Orders Primates (humans, apes, monkeys, etc.), Rodentia (mice, rats, etc.), Chiroptera (bats), and Carnivora (dogs, cats, bears, etc.).
<br/><br/>$vio<u>
Family
</u>$black<br/><br/>
The taxon below the order in the taxonomic hierarchy is the family. As such, a family is more specific than its order.
Notable examples of families under Order Primates include the Families Hominidae (humans, gorillas, chimpanzees, etc.), Cercopithecidae (Old World monkeys), and Callitrichidae (marmosets and tamarins).
<br/><br/>$vio<u>
Genus
</u>$black<br/><br/>
The taxon below the family in the taxonomic hierarchy is the genus. As such, a genus is more specific than its family.
A genus is basically a group of similar species.
<br/><br/>
There are four (4) genera under the Family Hominidae:  Homo (humans), Gorilla (gorillas), Pongo (orangutans), and Pan (chimpanzees and bonobos).
<br/><br/>$vio<u>
Species
</u>$black<br/><br/>
The species is the lowest level of taxonomic hierarchy. 
A species commonly refers to related organisms that share common characteristics and are capable of interbreeding.
<br/><br/>
A species is commonly defined scientifically as the largest group of organisms in which any two individuals of the appropriate sexes or mating types can produce fertile offspring, typically by sexual reproduction. 
<br/><br/>
Other definitions of species are based on the following: their karyotype (the number and visual appearance of the chromosomes in the cell nuclei), DNA sequence, morphology, behaviour, or ecological niche.
<br/><br/>
Every known type of organism on Earth is given a two-part scientific name consisting of its genus and its species. This system of naming organisms is called 'binomial nomenclature'.
Every scientific name in the binomial nomenclature is unique.
For example, the scientific name 'Homo sapiens' refers to, and only to, modern humans.
<br/><br/>
The illustration below shows how modern humans are classified using the taxonomic hierarchy from the highest taxon (kingdom) to the lowest taxon (species).
Note how certain organisms in the diagram are eliminated as the taxon becomes more specific. 
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
";
?>
