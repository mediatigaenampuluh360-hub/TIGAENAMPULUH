<?php
echo "<h2>PHP Upload Configurations (Active Web Server)</h2>";
echo "<b>upload_max_filesize:</b> " . ini_get('upload_max_filesize') . "<br>";
echo "<b>post_max_size:</b> " . ini_get('post_max_size') . "<br>";
echo "<b>memory_limit:</b> " . ini_get('memory_limit') . "<br>";
echo "<b>max_execution_time:</b> " . ini_get('max_execution_time') . "<br>";
echo "<b>max_input_time:</b> " . ini_get('max_input_time') . "<br>";
echo "<b>loaded_ini:</b> " . php_ini_loaded_file() . "<br>";
