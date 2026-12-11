<?php
$imgUrl = 'https://sites.google.com/sitesv-images-rt/ACHe0d1KyGSlKIvjhWSZ4_9Ia-vQO9dPB_AGCR2PlnqwJMoHpZ3gTjm3d8ts6U8KZPUgCE2zRxkq6X5ODGyGasHoAmB04MYo6d_elaHNaiBn9aR4ycfYu9mxEu_Yt9Z5yEr9qyhfyM40OMYVblJnoVRjSKwvO_2NvJJcm1qIwwrTrd0S4Ck8KXz9ouIMjQ=w16383';
$content = file_get_contents($imgUrl);
file_put_contents('rundown_site_img.png', $content);
echo "Image downloaded!\n";
