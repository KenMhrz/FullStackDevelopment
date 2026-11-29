<?php
	$name = "Ken";
	$age = 19;

	$image = "Kitty.jpg";
	$alt = "A black kitty.";

	$resources = [
				"title" => "Practice of lecture content",
				"image" => "/Kitty.jpg",
				"caption" => "Image of a kitty"
				];

	$resources1 = [
				[
				"image1" => "/White.jpg",
				"text" => "Picture",
				"picture_by" => "Swan shakya"
				],
				[
				"image1" => "/Orange.jpg",
				"text" => "Picture2",
				"picture_by" => "Bini shakya"
				],
				[
				"image1" => "/Spotted.jpg",
				"text" => "Picture3",
				"picture_by" => "Ken Mhrz"
				],
				];

?>

<!DOCTYPE html>
<html>
<head>
	<link rel = "stylesheet" href = "style.css">
	<title>Acessing PHP variable in HTML tag</title>
</head>
<body>
	<h1><?=$name?></h1>
	<h3>My age is : <?=$age?></h3>

	<img src = "<?=$image?>"alt="<?=$alt?>"> 
	<figcaption><?$resources["caption"]?></figcaption>

	<h1>Photo Gallery</h1>
	<div class = Gallery>
		<?php foreach($resources1 as $r1):?>
		<figure>
			<img src = "<?=$r1["image1"]?>"alt="<?=$r1["text"]?>">
			<figcaption>
				<strong><?=$r1["text"]?></strong>
				<h5><?=$r1["picture_by"]?></h5>
			</figcaption>
		</figure>

		<?php endforeach; ?>
	</div>

</body>
</html>
