<?php

declare(strict_types=1);

$root = dirname(__DIR__) . "/examples/packs/CustomiesExamples_RP/textures";
$options = getopt("", ["check"]);
$check = array_key_exists("check", $options);

function pngChunk(string $type, string $data) : string{
	$payload = $type . $data;
	return pack("N", strlen($data)) . $payload . pack("N", crc32($payload));
}

/** @param list<list<array{int, int, int, int}>> $pixels */
function encodePng(array $pixels) : string{
	$height = count($pixels);
	$width = count($pixels[0]);
	$raw = "";
	foreach($pixels as $row){
		$raw .= "\0";
		foreach($row as $rgba){
			$raw .= pack("C4", $rgba[0], $rgba[1], $rgba[2], $rgba[3]);
		}
	}
	$header = pack("N2C5", $width, $height, 8, 6, 0, 0, 0);
	$compressed = gzcompress($raw, 9);
	if($compressed === false){
		throw new RuntimeException("Could not compress example texture pixels");
	}
	return "\x89PNG\r\n\x1a\n" . pngChunk("IHDR", $header) . pngChunk("IDAT", $compressed) . pngChunk("IEND", "");
}

/**
 * @param array{int, int, int, int} $color
 * @return list<list<array{int, int, int, int}>>
 */
function newCanvas(int $size, array $color = [0, 0, 0, 0]) : array{
	$row = array_fill(0, $size, $color);
	$canvas = [];
	for($y = 0; $y < $size; ++$y){
		$canvas[] = $row;
	}
	return $canvas;
}

/**
 * @param list<list<array{int, int, int, int}>> $canvas
 * @param array{int, int, int, int} $color
 */
function setPixel(array &$canvas, int $x, int $y, array $color) : void{
	$size = count($canvas);
	if($x >= 0 && $y >= 0 && $x < $size && $y < $size){
		$canvas[$y][$x] = $color;
	}
}

/**
 * @param list<list<array{int, int, int, int}>> $canvas
 * @param array{int, int, int, int} $color
 */
function fillRect(array &$canvas, int $x0, int $y0, int $x1, int $y1, array $color) : void{
	for($y = $y0; $y <= $y1; ++$y){
		for($x = $x0; $x <= $x1; ++$x){
			setPixel($canvas, $x, $y, $color);
		}
	}
}

/**
 * @param list<list<array{int, int, int, int}>> $canvas
 * @param array{int, int, int, int} $color
 */
function line(array &$canvas, int $x0, int $y0, int $x1, int $y1, array $color, int $thickness = 1) : void{
	$dx = abs($x1 - $x0);
	$dy = -abs($y1 - $y0);
	$sx = $x0 < $x1 ? 1 : -1;
	$sy = $y0 < $y1 ? 1 : -1;
	$error = $dx + $dy;
	while(true){
		$radius = intdiv($thickness - 1, 2);
		fillRect($canvas, $x0 - $radius, $y0 - $radius, $x0 + $radius, $y0 + $radius, $color);
		if($x0 === $x1 && $y0 === $y1){
			break;
		}
		$twiceError = 2 * $error;
		if($twiceError >= $dy){
			$error += $dy;
			$x0 += $sx;
		}
		if($twiceError <= $dx){
			$error += $dx;
			$y0 += $sy;
		}
	}
}

/**
 * @param list<list<array{int, int, int, int}>> $canvas
 * @param list<array{int, int}> $vertices
 * @param array{int, int, int, int} $color
 */
function fillPolygon(array &$canvas, array $vertices, array $color) : void{
	$size = count($canvas);
	for($y = 0; $y < $size; ++$y){
		for($x = 0; $x < $size; ++$x){
			$inside = false;
			for($i = 0, $j = count($vertices) - 1; $i < count($vertices); $j = $i++){
				[$xi, $yi] = $vertices[$i];
				[$xj, $yj] = $vertices[$j];
				if((($yi > $y) !== ($yj > $y)) && $x < ($xj - $xi) * ($y - $yi) / (($yj - $yi) ?: 1) + $xi){
					$inside = !$inside;
				}
			}
			if($inside){
				setPixel($canvas, $x, $y, $color);
			}
		}
	}
}

/** @return array<string, string> */
function makeTextures() : array{
	$transparent = [0, 0, 0, 0];
	$textures = [];

	$star = newCanvas(16, $transparent);
	fillPolygon($star, [[8, 1], [10, 6], [15, 8], [10, 10], [8, 15], [6, 10], [1, 8], [6, 6]], [77, 231, 255, 255]);
	fillPolygon($star, [[8, 2], [9, 7], [14, 8], [9, 9], [8, 14]], [218, 250, 255, 255]);
	line($star, 8, 4, 8, 12, [255, 255, 255, 255]);
	$textures["items/star_shard.png"] = encodePng($star);

	$fragment = newCanvas(16, $transparent);
	fillPolygon($fragment, [[2, 11], [5, 3], [8, 6], [11, 1], [14, 7], [12, 13], [8, 15], [4, 14]], [93, 66, 191, 255]);
	fillPolygon($fragment, [[5, 4], [8, 7], [7, 13], [4, 13]], [167, 139, 250, 255]);
	fillPolygon($fragment, [[9, 6], [11, 3], [13, 8], [10, 11]], [92, 224, 244, 255]);
	line($fragment, 5, 5, 6, 10, [230, 250, 255, 255]);
	$textures["items/crystal_fragment.png"] = encodePng($fragment);

	$tart = newCanvas(16, $transparent);
	foreach([[8, 9, 7], [8, 9, 5], [8, 8, 3]] as [$cx, $cy, $radius]){
		for($y = 0; $y < 16; ++$y){
			for($x = 0; $x < 16; ++$x){
				if(($x - $cx) ** 2 + ($y - $cy) ** 2 <= $radius ** 2){
					setPixel($tart, $x, $y, match($radius){7 => [132, 73, 35, 255], 5 => [236, 174, 94, 255], default => [250, 220, 145, 255]});
				}
			}
		}
	}
	foreach([[5, 7], [8, 5], [11, 7], [7, 9], [10, 9]] as [$x, $y]){
		setPixel($tart, $x, $y, [197, 39, 81, 255]);
	}
	$textures["items/berry_tart.png"] = encodePng($tart);

	$pickaxe = newCanvas(16, $transparent);
	line($pickaxe, 4, 14, 10, 7, [95, 56, 35, 255], 3);
	line($pickaxe, 3, 5, 12, 3, [95, 194, 207, 255], 3);
	line($pickaxe, 4, 5, 10, 4, [213, 252, 255, 255]);
	setPixel($pickaxe, 3, 6, [50, 122, 145, 255]);
	$textures["items/field_pickaxe.png"] = encodePng($pickaxe);

	$ore = newCanvas(16, [33, 38, 51, 255]);
	for($y = 0; $y < 16; ++$y){
		for($x = 0; $x < 16; ++$x){
			$noise = ($x * 17 + $y * 29 + $x * $y * 3) % 11;
			if($noise < 3){
				setPixel($ore, $x, $y, [45 + $noise * 3, 52 + $noise * 3, 70 + $noise * 3, 255]);
			}
		}
	}
	fillPolygon($ore, [[2, 7], [4, 3], [6, 8], [5, 13], [3, 12]], [74, 224, 241, 255]);
	fillPolygon($ore, [[9, 4], [12, 2], [11, 8], [8, 9]], [132, 104, 239, 255]);
	fillPolygon($ore, [[10, 11], [12, 8], [14, 12], [12, 15]], [74, 224, 241, 255]);
	line($ore, 4, 5, 4, 10, [215, 255, 255, 255]);
	line($ore, 11, 3, 10, 6, [230, 221, 255, 255]);
	$textures["blocks/crystal_ore.png"] = encodePng($ore);

	$guide = newCanvas(64, $transparent);
	fillRect($guide, 0, 0, 31, 23, [231, 198, 154, 255]);
	fillRect($guide, 0, 0, 31, 7, [79, 54, 122, 255]);
	fillRect($guide, 8, 8, 23, 11, [79, 54, 122, 255]);
	fillRect($guide, 8, 12, 9, 13, [35, 40, 65, 255]);
	fillRect($guide, 14, 12, 15, 13, [35, 40, 65, 255]);
	fillRect($guide, 10, 18, 13, 18, [180, 86, 104, 255]);
	fillRect($guide, 32, 16, 55, 47, [61, 105, 170, 255]);
	fillRect($guide, 32, 40, 55, 47, [45, 56, 81, 255]);
	$textures["entity/guide.png"] = encodePng($guide);

	return $textures;
}

$failed = false;
foreach(makeTextures() as $relativePath => $png){
	$path = $root . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $relativePath);
	if($check){
		if(!is_file($path) || file_get_contents($path) !== $png){
			fwrite(STDERR, "Generated texture is stale or missing: $relativePath\n");
			$failed = true;
		}
		continue;
	}
	if(!is_dir(dirname($path)) && !mkdir(dirname($path), 0777, true) && !is_dir(dirname($path))){
		throw new RuntimeException("Could not create texture directory for $relativePath");
	}
	if(file_put_contents($path, $png) === false){
		throw new RuntimeException("Could not write generated texture $relativePath");
	}
}

if($failed){
	exit(1);
}
fwrite(STDOUT, $check ? "Example textures match their source generator.\n" : "Generated original example textures.\n");
