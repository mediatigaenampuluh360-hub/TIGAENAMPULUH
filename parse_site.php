<?php
$html = file_get_contents('C:\Users\MSI\.gemini\antigravity\brain\ec62c392-fc63-4ca6-9081-2c70c162d68e\.system_generated\steps\414\content.md');
$keyword = 'rundown';
$pos = 0;
$count = 0;
while (($pos = stripos($html, $keyword, $pos)) !== false && $count < 10) {
    echo "Found at $pos: " . preg_replace('/\s+/', ' ', substr($html, max(0, $pos - 100), 200)) . "\n\n";
    $pos += strlen($keyword);
    $count++;
}
