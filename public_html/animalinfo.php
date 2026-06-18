<?php include 'header.php';

$pageid = base64url_decode($_REQUEST['id']);

if($pageid=='lion'){
		include 'mammals/lion.php';

}else if($pageid=='cheetah'){
	include 'mammals/cheetah.php';

}else if($pageid=='jaguar'){
	include 'mammals/jaguar.php';

}else if($pageid=='tiger'){
	include 'mammals/tiger.php';

}else if($pageid=='snowleopard'){
	include 'mammals/snowleopard.php';

}else if($pageid=='elephant'){
	include 'mammals/elephant.php';

}else if($pageid=='bison'){
	include 'mammals/bison.php';

}else if($pageid=='guanaco'){
	include 'mammals/guanaco.php';

}else if($pageid=='caribou'){
	include 'mammals/caribou.php';

}else if($pageid=='hippopotamus'){
	include 'mammals/hippopotamus.php';

}else if($pageid=='rabbit'){
	include 'mammals/rabbit.php';

}else if($pageid=='squirrel'){
	include 'mammals/squirrel.php';
}

//birds
else if($pageid=='Crow'){
	include 'birds/crow.php';

}else if($pageid=='Goldfinch'){
	include 'birds/Goldfinch.php';
}
else if($pageid=='Eagle'){
	include 'birds/Eagle.php';
}
else if($pageid=='Booby'){
	include 'birds/Booby.php';
}
else if($pageid=='Thrasher'){
	include 'birds/Thrasher.php';
}
else if($pageid=='goose'){
	include 'birds/goose.php';
}
else if($pageid=='Bluebird'){
	include 'birds/Bluebird.php';
}
else if($pageid=='Flamingo'){
	include 'birds/Flamingo.php';
}
else if($pageid=='Owl'){
	include 'birds/Owl.php';
}

//reptiles
else if($pageid=='kingcobra'){
	include 'reptiles/kingcobra.php';

}else if($pageid=='Anaconda'){
	include 'reptiles/Anaconda.php';
}
else if($pageid=='Constrictor'){
	include 'reptiles/Constrictor.php';
}
else if($pageid=='Chameleon'){
	include 'reptiles/Chameleon.php';
}
else if($pageid=='Gecko'){
	include 'reptiles/Gecko.php';
}
else if($pageid=='Crocodiles'){
	include 'reptiles/Crocodiles.php';
}
else if($pageid=='geochelone'){
	include 'reptiles/geochelone.php';
}
else if($pageid=='lizard'){
	include 'reptiles/lizard.php';
}
else if($pageid=='snake'){
	include 'reptiles/snake.php';
}

//Other animals
else if($pageid=='canetoad'){
	include 'others/canetoad.php';
}
else if($pageid=='Axolotl'){
	include 'others/Axolotl.php';
}
else if($pageid=='dartfrog'){
	include 'others/dartfrog.php';
}
else if($pageid=='TreeFrog'){
	include 'others/TreeFrog.php';
}
else if($pageid=='GlassFrog'){
	include 'others/GlassFrog.php';
}
else if($pageid=='Salamander'){
	include 'others/Salamander.php';
}
else if($pageid=='blackWidows'){
	include 'others/blackWidows.php';
}
else if($pageid=='RedCrab'){
	include 'others/RedCrab.php';
}
else if($pageid=='DungBeetle'){
	include 'others/DungBeetle.php';
}
else if($pageid=='Earthworm'){
	include 'others/Earthworm.php';
}
else if($pageid=='Firefly'){
	include 'others/Firefly.php';
}
else if($pageid=='GiantSquid'){
	include 'others/GiantSquid.php';
}

//aquatic
else if($pageid=='Angelfish'){
	include 'aquatic/Angelfish.php';
}
else if($pageid=='Anthias'){
	include 'aquatic/Anthias.php';
}
else if($pageid=='Bluedotgrouper'){
	include 'aquatic/Bluedotgrouper.php';
}
else if($pageid=='BlueShark'){
	include 'aquatic/BlueShark.php';
}
else if($pageid=='DuskyShark'){
	include 'aquatic/DuskyShark.php';
}
else if($pageid=='GreatWhiteShark'){
	include 'aquatic/GreatWhiteShark.php';
}
else if($pageid=='GreenlandShark'){
	include 'aquatic/GreenlandShark.php';
}
else if($pageid=='Hammerhead'){
	include 'aquatic/Hammerhead.php';
}
else if($pageid=='NurseShark'){
	include 'aquatic/NurseShark.php';
}


else{
	echo 'You are on the wrong page';
}

include 'footer.php';
?>

<style>
strong {
  text-transform: uppercase;
}
</style>
	<!----> 
<script src="js/lightbox-plus-jquery.min.js"></script>
