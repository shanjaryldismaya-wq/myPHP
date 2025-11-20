<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bad - wave to earth</title>

<style>
body {
    text-align: center;
    background-image: url("wavetoearth.jpeg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    font-family: Arial, sans-serif;
    padding: 25px;
    color: #ffffff;
}
h1, h2 { color: #000000; }
    .verse, .chorus { margin-bottom: 25px; }
    .chorus { font-style: italic; color: #000000; }
</style>
</head>

<body>

<?php

// string variables
$title = "Bad";
$artist = "wave to earth";
$mood = "romantic";

// num variables
$verseCount = 3;
$chorusRepeat = 2;

// operator
$totalSections = $verseCount + $chorusRepeat;
$rating = 5 . ".0";

// juggling example
$duration = "3";
$duration = $duration + 2;

// nouns, verbs and adjectives
$nouns = ["day", "park", "coffee", "eyes", "sun"];
$verbs = ["laugh", "recognised", "smiled", "held", "watch"];
$adjectives = ["boring", "brown", "pretty", "together"];

// song
$verse1 = [
"How could my {$nouns[0]} be bad when I'm with you?",
"You're the only one who makes me {$verbs[0]}",
"So how can my {$nouns[0]} be bad?",
"It's a day for you",
"Lately, life's so {$adjectives[0]}",
"I've been {$verbs[4]}ing Netflix all day long",
"I thought there would be no things left to {$verbs[4]}",
"So I let myself out"
];

$verse2 = [
"When I went to the {$nouns[1]}",
"I {$verbs[1]} you at a glance",
"Face to face, we just {$verbs[2]}",
"We already know that we'll be {$adjectives[3]} (we'll be {$adjectives[3]})"
];

$chorus = [
"How could my {$nouns[0]} be bad when I'm with you?",
"You're the only one who makes me {$verbs[0]}",
"So how can my {$nouns[0]} be bad?",
"It's a day for you, oh, babe"
];

$verse3 = [
"{$nouns[2]} in the morning, you and the {$nouns[4]}",
"There's a {$adjectives[1]} hue in your {$nouns[3]}",
"How {$adjectives[2]} it is, I think I'm in love, ooh",
"When I went to the {$nouns[1]}",
"I {$verbs[1]} you at a glance",
"Face to face, we {$verbs[2]}",
"And I finally {$verbs[3]} your hands"
];
?>

<h1><?php echo $title; ?></h1>
<h2>by <?php echo $artist; ?></h2>
<p><strong>Mood:</strong> <?= $mood ?> |
<strong>Total Sections:</strong> <?= $totalSections ?> |
<strong>Rating:</strong> <?= $rating ?>/5</p>

<!-- verse 1 -->
<div class="verse">
<h3>Verse 1</h3>
<?php foreach ($verse1 as $line) echo "<p>$line</p>"; ?>
</div>

<!-- verse 2 -->
<div class="verse">
<h3>Verse 2</h3>
<?php foreach ($verse2 as $line) echo "<p>$line</p>"; ?>
</div>

<!-- repeated chorus -->
<div class="chorus">
<h3>Chorus</h3>
<?php
for ($i = 1; $i <= $chorusRepeat; $i++) {
echo "<p><em>Chorus Repeat $i:</em></p>";
foreach ($chorus as $line) echo "<p>$line</p>";
}
?>
</div>

<!-- verse 3 -->
<div class="verse">
<h3>Verse 3</h3>
<?php foreach ($verse3 as $line) echo "<p>$line</p>"; ?>
</div>

<hr>

<footer style="margin-top:40px; color:gray;">
&copy; 2025 PHP Lyric Remix Project — <?= $title ?> by <?= $artist ?>
</footer>

</body>
</html>